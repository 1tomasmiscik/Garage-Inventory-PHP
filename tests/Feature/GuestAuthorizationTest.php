<?php

namespace Tests\Feature;

use App\Models\Car;
use App\Models\Part;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GuestAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_update_or_delete_car(): void
    {
        $car = Car::factory()->create();

        $this->withHeaders(['Accept' => 'application/json'])
            ->put("/cars/{$car->id}", ['name' => 'X', 'is_registered' => true, 'registration_number' => 'ZZ-999'])
            ->assertStatus(401);

        $this->withHeaders(['Accept' => 'application/json'])
            ->delete("/cars/{$car->id}")
            ->assertStatus(401);
    }

    public function test_guest_cannot_update_or_delete_part(): void
    {
        $part = Part::factory()->create();

        $this->withHeaders(['Accept' => 'application/json'])
            ->put("/parts/{$part->id}", ['name' => 'X', 'serialnumber' => 'SN-XYZ', 'car_id' => $part->car_id])
            ->assertStatus(401);

        $this->withHeaders(['Accept' => 'application/json'])
            ->delete("/parts/{$part->id}")
            ->assertStatus(401);
    }
}
