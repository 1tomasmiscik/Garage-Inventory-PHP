<?php

namespace Tests\Unit;

use App\Http\Resources\PartResource;
use App\Http\Resources\UserResource;
use App\Models\Car;
use App\Models\Part;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ResourcesTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_resource_structure(): void
    {
        /** @var \App\Models\User $user */
        $user = User::factory()->create(['password' => 'password']);
        $arr = (new UserResource($user))->toArray(request());
        $this->assertArrayHasKey('id', $arr);
        $this->assertArrayHasKey('name', $arr);
        $this->assertArrayHasKey('username', $arr);
        $this->assertArrayNotHasKey('email', $arr); // hidden
    }

    public function test_part_resource_embeds_car_when_loaded(): void
    {
        $car = Car::factory()->create(['name' => 'RsrcCar', 'registration_number' => 'RSR-123', 'is_registered' => true]);
        $part = Part::factory()->create(['name' => 'RsrcPart', 'car_id' => $car->id])->load('car');

        $arr = (new PartResource($part))->toArray(request());
        $this->assertSame('RsrcPart', $arr['name']);
        $this->assertIsArray($arr['car']);
        $this->assertSame($car->id, $arr['car']['id']);
        $this->assertSame('RsrcCar', $arr['car']['name']);
        $this->assertSame('RSR-123', $arr['car']['registration_number']);
    }
}
