<?php

namespace Tests\Feature;

use App\Models\Car;
use App\Models\Part;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PartCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_create_part()
    {
        $car = Car::factory()->create();
        $response = $this->withHeaders(['Accept' => 'application/json'])
            ->post('/parts', [
                'name' => 'TestPart',
                'serialnumber' => 'SN-001',
                'car_id' => $car->id,
            ]);
        $response->assertStatus(401);
    }

    public function test_authenticated_user_can_create_part()
    {
        /** @var \App\Models\User $user */
        $user = User::factory()->create();
        $car = Car::factory()->create();
        $this->actingAs($user);

        $response = $this->withHeaders(['Accept' => 'application/json'])
            ->post('/parts', [
                'name' => 'TestPart',
                'serialnumber' => 'SN-001',
                'car_id' => $car->id,
            ]);
        $response->assertStatus(201)
            ->assertJsonFragment(['name' => 'TestPart']);
        $this->assertDatabaseHas('parts', ['name' => 'TestPart', 'serialnumber' => 'SN-001']);
    }

    public function test_authenticated_user_can_update_part()
    {
        /** @var \App\Models\User $user */
        $user = User::factory()->create();
        $car = Car::factory()->create();
        $part = Part::factory()->create(['car_id' => $car->id]);
        $this->actingAs($user);

        $response = $this->withHeaders(['Accept' => 'application/json'])
            ->put("/parts/{$part->id}", [
                'name' => 'UpdatedPart',
                'serialnumber' => 'SN-999',
                'car_id' => $car->id,
            ]);
        $response->assertStatus(200)
            ->assertJsonFragment(['name' => 'UpdatedPart']);
        $this->assertDatabaseHas('parts', ['name' => 'UpdatedPart', 'serialnumber' => 'SN-999']);
    }

    public function test_authenticated_user_can_delete_part()
    {
        /** @var \App\Models\User $user */
        $user = User::factory()->create();
        $car = Car::factory()->create();
        $part = Part::factory()->create(['car_id' => $car->id]);
        $this->actingAs($user);

        $response = $this->withHeaders(['Accept' => 'application/json'])
            ->delete("/parts/{$part->id}");
        $response->assertStatus(200);
        $this->assertDatabaseMissing('parts', ['id' => $part->id]);
    }

    public function test_can_list_parts()
    {
        $car = Car::factory()->create();
        Part::factory()->count(2)->create(['car_id' => $car->id]);
        $response = $this->withHeaders(['Accept' => 'application/json'])
            ->get('/parts?json=1');
        $response->assertStatus(200)
            ->assertJsonStructure(['data', 'meta']);
    }

    public function test_can_show_part()
    {
        $car = Car::factory()->create();
        $part = Part::factory()->create(['car_id' => $car->id]);
        $response = $this->withHeaders(['Accept' => 'application/json'])
            ->get("/parts/{$part->id}?json=1");
        $response->assertStatus(200)
            ->assertJsonFragment(['id' => $part->id]);
    }
}
