<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TeacherStoreRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'first_name' => ['nullable', 'string', 'min:2', 'max:255'],
            'last_name' => ['required', 'string', 'min:2', 'max:255'],
            'email' => ['required', 'email', 'unique:teachers,email'],
            'mobile' => ['required', 'min:7', 'max:15', 'unique:teachers,mobile',
                'regex:/^(\+98|0098|0)?9(0[1-4]|10|1[1-9]|2[0-2]|3[3-9]|9[0-6])\d{7}$/'],
            'degree' => ['nullable', 'string', 'min:3', 'max:255'],
            'description' => ['nullable', 'min:20', 'max:1500'],
        ];
    }

    public function authorize(): bool
    {
        return true;
    }
}
