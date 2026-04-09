<?php

namespace Tests\Unit;

use App\Models\Car;
use App\Models\Part;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PartModelScopesTest extends TestCase
{
    use RefreshDatabase;

    public function test_search_matches_name_or_serial(): void
    {
        $car = Car::factory()->create();
        Part::factory()->create(['name' => 'Oil Filter', 'serialnumber' => 'SN-1111', 'car_id' => $car->id]);
        Part::factory()->create(['name' => 'Fuel Pump', 'serialnumber' => 'SN-2222', 'car_id' => $car->id]);

        $byName = Part::query()->search('Filter')->pluck('name')->all();
        $this->assertSame(['Oil Filter'], $byName);

        $bySerial = Part::query()->search('SN-2222')->pluck('name')->all();
        $this->assertSame(['Fuel Pump'], $bySerial);
    }

    public function test_for_car_filters_by_integer_id(): void
    {
        $car1 = Car::factory()->create();
        $car2 = Car::factory()->create();
        Part::factory()->create(['name' => 'A', 'car_id' => $car1->id]);
        Part::factory()->create(['name' => 'B', 'car_id' => $car2->id]);

        $onlyCar1 = Part::query()->forCar($car1->id)->pluck('name')->all();
        $this->assertSame(['A'], $onlyCar1);
    }

    public function test_for_car_name_filters_by_parent_car_name(): void
    {
        $car1 = Car::factory()->create(['name' => 'Mazda 3']);
        $car2 = Car::factory()->create(['name' => 'Mazda 2']);
        Part::factory()->create(['name' => 'Filter', 'car_id' => $car1->id]);
        Part::factory()->create(['name' => 'Pump', 'car_id' => $car2->id]);

        $byName = Part::query()->forCarName('Mazda 2')->pluck('name')->all();
        $this->assertSame(['Pump'], $byName);
    }
}
