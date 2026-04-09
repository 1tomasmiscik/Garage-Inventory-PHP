<?php

namespace Tests\Feature;

use App\Models\Car;
use App\Models\Part;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PartsEmbeddingTest extends TestCase
{
    use RefreshDatabase;

    public function test_parts_index_contains_embedded_car_data(): void
    {
        $car = Car::factory()->create(['name' => 'EmbedCar', 'registration_number' => 'EMB-123', 'is_registered' => true]);
        $part = Part::factory()->create(['car_id' => $car->id, 'name' => 'EmbeddedPart']);

        $res = $this->withHeaders(['Accept' => 'application/json'])
            ->get('/parts?json=1&per_page=100');

        $res->assertStatus(200);
        $payload = $res->json('data');
        $this->assertIsArray($payload);

        // find our part by id
        $target = collect($payload)->firstWhere('id', $part->id);
        $this->assertNotNull($target, 'Expected part to be present in index payload.');
        $this->assertIsArray($target['car'] ?? null, 'Expected embedded car field.');
        $this->assertSame($car->id, $target['car']['id']);
        $this->assertSame('EmbedCar', $target['car']['name']);
        $this->assertSame('EMB-123', $target['car']['registration_number']);
    }
}
