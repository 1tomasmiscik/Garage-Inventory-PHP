<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Routing\Controller as BaseController;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
use App\Http\Resources\UserResource;

class RegisterController extends BaseController
{
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:50', 'unique:users,username', 'alpha_dash'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'password' => $validated['password'],
        ]);

        Auth::login($user);
        // After registration, regenerate session and CSRF cookie
        $request->session()->regenerate();
        $request->session()->regenerateToken();

        return response()->json([
            'message' => 'Registration successful.',
            'user' => (new UserResource($user))->resolve(),
        ], 201);
    }
}
