<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_endpoint_returns_null_when_unauthenticated(): void
    {
        $res = $this->withHeaders(['Accept' => 'application/json'])->get('/user');
        $res->assertStatus(200);
        // Accept both JSON null ("null") and empty object "{}"
        $decoded = json_decode($res->getContent(), true);
        $this->assertTrue($decoded === null || $decoded === [], 'Expected null or empty object for unauthenticated /user.');
    }

    public function test_login_returns_user_and_user_endpoint_then_returns_user(): void
    {
        /** @var \App\Models\User $user */
        $user = User::factory()->create(['password' => 'password']);

        $res = $this->postJson('/login', [
            'username' => $user->username,
            'password' => 'password',
        ]);

        $res->assertStatus(200)->assertJsonStructure(['message', 'user' => ['id', 'name', 'username']]);

        $res2 = $this->withHeaders(['Accept' => 'application/json'])->get('/user');
        $res2->assertStatus(200)->assertJsonFragment(['username' => $user->username]);
    }

    public function test_logout_invalidates_session(): void
    {
        /** @var \App\Models\User $user */
        $user = User::factory()->create();
        $this->actingAs($user);

        $this->withHeaders(['Accept' => 'application/json'])->post('/logout')->assertStatus(200);

        // After logout, /user returns null or empty object
        $res = $this->withHeaders(['Accept' => 'application/json'])->get('/user');
        $res->assertStatus(200);
        $decoded = json_decode($res->getContent(), true);
        $this->assertTrue($decoded === null || $decoded === [], 'Expected null or empty object for unauthenticated /user after logout.');
    }
}
