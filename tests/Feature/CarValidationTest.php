<?php

namespace Tests\Feature;

use App\Http\Requests\StoreCarRequest;
use App\Http\Requests\UpdateCarRequest;
use App\Models\Car;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class CarValidationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_number_required_when_is_registered_true(): void
    {
        $rules = (new StoreCarRequest())->rules();

        $validator = Validator::make([
            'name' => 'Car A',
            'is_registered' => '1', // trigger required_if
            // missing registration_number
        ], $rules);

        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('registration_number', $validator->errors()->toArray());
    }

    public function test_registration_number_optional_when_is_registered_false(): void
    {
        /** @var \App\Models\User $user */
        $user = User::factory()->create();
        $this->actingAs($user);

        $res = $this->postJson('/cars', [
            'name' => 'Car B',
            'is_registered' => '0',
        ]);

        $res->assertStatus(201);
        $this->assertDatabaseHas('cars', ['name' => 'Car B', 'registration_number' => null]);
    }

    public function test_registration_number_unique_on_create(): void
    {
        Car::factory()->create(['registration_number' => 'ABC-123', 'is_registered' => true]);

        $rules = (new StoreCarRequest())->rules();

        $validator = Validator::make([
            'name' => 'Car C',
            'is_registered' => '1',
            'registration_number' => 'ABC-123',
        ], $rules);

        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('registration_number', $validator->errors()->toArray());
    }

    public function test_registration_number_unique_on_update_ignores_current_record(): void
    {
        /** @var \App\Models\User $user */
        $user = User::factory()->create();
        $car = Car::factory()->create(['registration_number' => 'XYZ-999', 'is_registered' => true]);
        $this->actingAs($user);

        // update car keeping the same registration_number
        $res = $this->putJson("/cars/{$car->id}", [
            'name' => 'Car Updated',
            'is_registered' => '1',
            'registration_number' => 'XYZ-999',
        ]);

        $res->assertStatus(200);
    }
}
