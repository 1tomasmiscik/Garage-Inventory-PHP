<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class UpdateCarRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Only authenticated users can perform this CRUD action
        return Auth::check();
    }

    public function rules(): array
    {
        $carId = $this->route('car'); // resource route model binding -> Car or id
        $carId = is_object($carId) ? $carId->id : $carId;

        return [
            'name' => ['required','string','max:150'],
            'is_registered' => ['sometimes','boolean'],
            'registration_number' => [
                'required_if:is_registered,1',
                'nullable','string','max:32',
                Rule::unique('cars','registration_number')->ignore($carId),
            ],
        ];
    }
}