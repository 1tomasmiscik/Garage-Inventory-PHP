<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class StorePartRequest extends FormRequest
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
            'serialnumber' => ['required','string','max:64','unique:parts,serialnumber'],
            'car_id' => ['required','integer','exists:cars,id'],
        ];
    }
}