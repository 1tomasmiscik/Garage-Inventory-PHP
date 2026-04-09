<?php

namespace Tests\Feature;

use App\Http\Requests\StorePartRequest;
use App\Models\Car;
use App\Models\Part;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class PartValidationTest extends TestCase
{
    use RefreshDatabase;

    public function test_serialnumber_must_be_unique_on_create(): void
    {
        $car = Car::factory()->create();
        Part::factory()->create(['serialnumber' => 'SN-001', 'car_id' => $car->id]);

        $rules = (new StorePartRequest())->rules();

        $validator = Validator::make([
            'name' => 'P1',
            'serialnumber' => 'SN-001',
            'car_id' => $car->id,
        ], $rules);

        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('serialnumber', $validator->errors()->toArray());
    }

    public function test_serialnumber_unique_on_update_ignores_current_record(): void
    {
        $car = Car::factory()->create();
        $part = Part::factory()->create(['serialnumber' => 'SN-ABC', 'car_id' => $car->id]);

        /** @var \App\Models\User $user */
        $user = User::factory()->create();
        $this->actingAs($user);

        $res = $this->putJson("/parts/{$part->id}", [
            'name' => 'P1-upd',
            'serialnumber' => 'SN-ABC', // keep same
            'car_id' => $car->id,
        ]);

        $res->assertStatus(200);
    }
}
