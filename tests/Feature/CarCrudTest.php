<?php

namespace Tests\Feature;

use App\Models\Car;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CarCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_create_car()
    {
        $response = $this->withHeaders(['Accept' => 'application/json'])
            ->post('/cars', [
                'name' => 'TestCar',
                'is_registered' => true,
                'registration_number' => 'ABC-123',
            ]);
        $response->assertStatus(401);
    }

    public function test_authenticated_user_can_create_car()
    {
        /** @var \App\Models\User $user */
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->withHeaders(['Accept' => 'application/json'])
            ->post('/cars', [
                'name' => 'TestCar',
                'is_registered' => true,
                'registration_number' => 'ABC-123',
            ]);
        $response->assertStatus(201)
            ->assertJsonFragment(['name' => 'TestCar']);
        $this->assertDatabaseHas('cars', ['name' => 'TestCar', 'registration_number' => 'ABC-123']);
    }

    public function test_authenticated_user_can_update_car()
    {
        /** @var \App\Models\User $user */
        $user = User::factory()->create();
        $car = Car::factory()->create(['is_registered' => false]);
        $this->actingAs($user);

        $response = $this->withHeaders(['Accept' => 'application/json'])
            ->put("/cars/{$car->id}", [
                'name' => 'UpdatedCar',
                'is_registered' => true,
                'registration_number' => 'XYZ-999',
            ]);
        $response->assertStatus(200)
            ->assertJsonFragment(['name' => 'UpdatedCar']);
        $this->assertDatabaseHas('cars', ['name' => 'UpdatedCar', 'registration_number' => 'XYZ-999']);
    }

    public function test_authenticated_user_can_delete_car()
    {
        /** @var \App\Models\User $user */
        $user = User::factory()->create();
        $car = Car::factory()->create();
        $this->actingAs($user);

        $response = $this->withHeaders(['Accept' => 'application/json'])
            ->delete("/cars/{$car->id}");
        $response->assertStatus(200);
        $this->assertDatabaseMissing('cars', ['id' => $car->id]);
    }

    public function test_can_list_cars()
    {
        Car::factory()->count(2)->create();
        $response = $this->withHeaders(['Accept' => 'application/json'])
            ->get('/cars?json=1');
        $response->assertStatus(200)
            ->assertJsonStructure(['data', 'meta']);
    }

    public function test_can_show_car()
    {
        $car = Car::factory()->create();
        $response = $this->withHeaders(['Accept' => 'application/json'])
            ->get("/cars/{$car->id}?json=1");
        $response->assertStatus(200)
            ->assertJsonFragment(['id' => $car->id]);
    }
}
