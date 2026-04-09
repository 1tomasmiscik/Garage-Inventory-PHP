<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotFoundTest extends TestCase
{
    use RefreshDatabase;

    public function test_show_nonexistent_car_returns_404(): void
    {
        $this->withHeaders(['Accept' => 'application/json'])
            ->get('/cars/999999?json=1')
            ->assertStatus(404);
    }

    public function test_show_nonexistent_part_returns_404(): void
    {
        $this->withHeaders(['Accept' => 'application/json'])
            ->get('/parts/999999?json=1')
            ->assertStatus(404);
    }
}
