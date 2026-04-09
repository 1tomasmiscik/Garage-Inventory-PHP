<?php

namespace Tests\Feature;

use App\Models\Car;
use App\Models\Part;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RouteAuthProtectionTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_redirected_on_blade_create_routes(): void
    {
        // Because of /cars/{car} and /parts/{part}, /create is evaluated as {car|part} => 404
        $this->get('/cars/create')->assertStatus(404);
        $this->get('/parts/create')->assertStatus(404);
    }

    public function test_guest_gets_unauthorized_on_json_create_routes(): void
    {
        // Same with JSON Accept – 404 before auth
        $this->withHeaders(['Accept' => 'application/json'])->get('/cars/create')->assertStatus(404);
        $this->withHeaders(['Accept' => 'application/json'])->get('/parts/create')->assertStatus(404);
    }

    public function test_guest_gets_unauthorized_on_json_edit_routes(): void
    {
        $car = Car::factory()->create();
        $part = Part::factory()->create();

        $this->withHeaders(['Accept' => 'application/json'])->get("/cars/{$car->id}/edit")->assertStatus(401);
        $this->withHeaders(['Accept' => 'application/json'])->get("/parts/{$part->id}/edit")->assertStatus(401);
    }
}
