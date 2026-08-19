<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TeacherUpdateRequest extends FormRequest
{
    public function rules(): array
    {
        $teacher = $this->route('teacher');
        return [
            'first_name' => ['nullable', 'string', 'min:2', 'max:255'],
            'last_name' => ['required', 'string', 'min:2', 'max:255'],
            'email' => ['required', 'email', Rule::unique('teachers', 'email')->ignore($teacher->id)],
            'mobile' => ['required', 'min:7', 'max:15', Rule::unique('teachers', 'mobile')->ignore($teacher->id),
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
