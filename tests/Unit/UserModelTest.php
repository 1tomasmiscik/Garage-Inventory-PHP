<?php

namespace Tests\Unit;

use App\Models\User;
use Tests\TestCase;

class UserModelTest extends TestCase
{
    public function test_auth_identifier_name_is_username(): void
    {
        $user = new User();
        $this->assertSame('username', $user->getAuthIdentifierName());
    }
}
