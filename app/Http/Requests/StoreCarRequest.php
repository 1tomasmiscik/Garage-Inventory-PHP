<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class StoreCarRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Only authenticated users can perform this CRUD action
        return Auth::check();
    }

    public function rules(): array
    {
        return [
            'name' => ['required','string','max:150'],
            'is_registered' => ['sometimes','boolean'],
            'registration_number' => ['required_if:is_registered,1','nullable','string','max:32','unique:cars,registration_number'],
        ];
    }

    public function messages(): array
    {
        return [
            'registration_number.required_if' => 'Registration number is required when the car is registered.',
        ];
    }
}