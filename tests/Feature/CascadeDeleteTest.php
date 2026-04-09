<?php

namespace Tests\Feature;

use App\Models\Car;
use App\Models\Part;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CascadeDeleteTest extends TestCase
{
    use RefreshDatabase;

    public function test_deleting_car_cascades_parts(): void
    {
        $car = Car::factory()->create();
        Part::factory()->count(3)->create(['car_id' => $car->id]);

        /** @var \App\Models\User $user */
        $user = User::factory()->create();
        $this->actingAs($user);

        $res = $this->withHeaders(['Accept' => 'application/json'])
            ->delete("/cars/{$car->id}");

        $res->assertStatus(200);
        $this->assertDatabaseMissing('cars', ['id' => $car->id]);
        $this->assertDatabaseCount('parts', 0);
    }
}
