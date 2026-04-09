<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OpenApiAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_openapi_requires_auth_for_json(): void
    {
        $this->withHeaders(['Accept' => 'application/json'])
            ->get('/openapi.json')
            ->assertStatus(401);
    }

    public function test_openapi_json_and_docs_accessible_when_authenticated(): void
    {
        /** @var \App\Models\User $user */
        $user = User::factory()->create();
        $this->actingAs($user);

        $this->withHeaders(['Accept' => 'application/json'])
            ->get('/openapi.json')
            ->assertStatus(200)
            ->assertJsonFragment(['openapi' => '3.0.3']);

        // /docs returns HTML; just ensure 200 and contains SwaggerUIBundle
        $this->get('/docs')->assertStatus(200)->assertSee('SwaggerUIBundle');
    }
}
