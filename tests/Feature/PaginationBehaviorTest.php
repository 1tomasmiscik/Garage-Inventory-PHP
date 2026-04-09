<?php

namespace Tests\Feature;

use App\Models\Car;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaginationBehaviorTest extends TestCase
{
    use RefreshDatabase;

    public function test_per_page_respected_within_bounds(): void
    {
        Car::factory()->count(25)->create();

        $res = $this->withHeaders(['Accept' => 'application/json'])
            ->get('/cars?json=1&per_page=5');

        $res->assertStatus(200);
        $data = $res->json();
        $this->assertCount(5, $data['data']);
        $this->assertSame(5, $data['meta']['per_page']);
    }

    public function test_per_page_capped_to_10_when_out_of_range(): void
    {
        Car::factory()->count(25)->create();

        $res = $this->withHeaders(['Accept' => 'application/json'])
            ->get('/cars?json=1&per_page=999');

        $res->assertStatus(200);
        $data = $res->json();
        $this->assertCount(10, $data['data']);
        $this->assertSame(10, $data['meta']['per_page']);
    }
}
