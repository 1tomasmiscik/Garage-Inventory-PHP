<?php

namespace Tests\Feature;

use App\Models\Car;
use App\Models\Part;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FilteringTest extends TestCase
{
    use RefreshDatabase;

    public function test_cars_filter_by_is_registered_and_search(): void
    {
        Car::factory()->create(['name' => 'BMW X1', 'is_registered' => true, 'registration_number' => 'BA-111']);
        Car::factory()->create(['name' => 'Audi A3', 'is_registered' => false]);

        // filter registered=1
        $res = $this->withHeaders(['Accept' => 'application/json'])
            ->get('/cars?json=1&is_registered=1');
        $res->assertStatus(200)->assertJsonFragment(['name' => 'BMW X1']);

        // search by name fragment
        $res2 = $this->withHeaders(['Accept' => 'application/json'])
            ->get('/cars?json=1&search=Audi');
        $res2->assertStatus(200)->assertJsonFragment(['name' => 'Audi A3']);
    }

    public function test_parts_filter_by_car_id_and_by_car_name(): void
    {
        $car1 = Car::factory()->create(['name' => 'Mazda 3', 'is_registered' => true, 'registration_number' => 'KE-321']);
        $car2 = Car::factory()->create(['name' => 'Mazda 2']);
        Part::factory()->create(['name' => 'Filter', 'car_id' => $car1->id]);
        Part::factory()->create(['name' => 'Pump', 'car_id' => $car2->id]);

        // filter by car_id
        $r1 = $this->withHeaders(['Accept' => 'application/json'])
            ->get("/parts?json=1&car_id={$car1->id}");
        $r1->assertStatus(200)->assertJsonFragment(['name' => 'Filter']);

        // filter by car_name (uses whereHas LIKE)
        $r2 = $this->withHeaders(['Accept' => 'application/json'])
            ->get("/parts?json=1&car_name=Mazda 2");
        $r2->assertStatus(200)->assertJsonFragment(['name' => 'Pump']);
    }
}
