<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Only allow mass-assignment of these fields.
     * SECURITY: never add 'is_admin' or sensitive fields here.
     */
    protected $fillable = [
        'name',
        'username',
        'password',
    ];

    /**
     * Hide sensitive attributes from JSON serialization.
     */
    protected $hidden = [
        'password',
        'remember_token',
        'email', // hide email from API responses if present
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    /**
     * Use username for authentication instead of email.
     */
    public function getAuthIdentifierName(): string
    {
        return 'username';
    }
}
