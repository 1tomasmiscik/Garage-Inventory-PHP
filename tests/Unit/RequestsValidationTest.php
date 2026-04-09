<?php

namespace Tests\Unit;

use App\Http\Requests\StoreCarRequest;
use App\Http\Requests\StorePartRequest;
use App\Models\Car;
use App\Models\Part;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class RequestsValidationTest extends TestCase
{
    use RefreshDatabase;

    public function test_store_car_required_if_and_unique(): void
    {
        Car::factory()->create(['registration_number' => 'DUP-001', 'is_registered' => true]);

        $rules = (new StoreCarRequest())->rules();

        // required_if when is_registered = 1
        $v1 = Validator::make(['name' => 'C1', 'is_registered' => '1'], $rules);
        $this->assertTrue($v1->fails());
        $this->assertArrayHasKey('registration_number', $v1->errors()->toArray());

        // unique registration_number
        $v2 = Validator::make(['name' => 'C2', 'is_registered' => '1', 'registration_number' => 'DUP-001'], $rules);
        $this->assertTrue($v2->fails());
        $this->assertArrayHasKey('registration_number', $v2->errors()->toArray());

        // valid when not registered and no registration_number
        $v3 = Validator::make(['name' => 'C3', 'is_registered' => '0'], $rules);
        $this->assertFalse($v3->fails());
    }

    public function test_store_part_rules_required_and_unique_and_exists(): void
    {
        $car = Car::factory()->create();

        $rules = (new StorePartRequest())->rules();

        // missing required fields
        $v1 = Validator::make([], $rules);
        $this->assertTrue($v1->fails());
        $this->assertArrayHasKey('name', $v1->errors()->toArray());
        $this->assertArrayHasKey('serialnumber', $v1->errors()->toArray());
        $this->assertArrayHasKey('car_id', $v1->errors()->toArray());

        // valid data
        $v2 = Validator::make(['name' => 'P1', 'serialnumber' => 'SN-001', 'car_id' => $car->id], $rules);
        $this->assertFalse($v2->fails());

        // unique serialnumber
        Part::factory()->create(['serialnumber' => 'SN-001', 'car_id' => $car->id]);
        $v3 = Validator::make(['name' => 'P2', 'serialnumber' => 'SN-001', 'car_id' => $car->id], $rules);
        $this->assertTrue($v3->fails());
        $this->assertArrayHasKey('serialnumber', $v3->errors()->toArray());
    }
}
