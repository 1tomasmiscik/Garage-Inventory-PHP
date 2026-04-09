<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class UpdatePartRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Only authenticated users can perform this CRUD action
        return Auth::check();
    }

    public function rules(): array
    {
        $partId = $this->route('part');
        $partId = is_object($partId) ? $partId->id : $partId;

        return [
            'name' => ['required','string','max:150'],
            'serialnumber' => [
                'required','string','max:64',
                Rule::unique('parts','serialnumber')->ignore($partId),
            ],
            'car_id' => ['required','integer','exists:cars,id'],
        ];
    }
}