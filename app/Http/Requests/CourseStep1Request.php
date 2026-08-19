<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Mews\Purifier\Facades\Purifier;

class CourseStep1Request extends FormRequest
{
    public function rules(): array
    {
        $courseId = $this->route('course')?->id ?? $this->input('course_id');

        return [
            'title' => ['required', 'string', 'min:2', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'unique:courses,slug,' . $courseId],
            'brief' => ['required', 'string', 'max:255'],

            'teacher_id' => ['required', 'exists:teachers,id'],
            'category_id' => ['required', 'exists:categories,id'],

            'level' => ['required', 'in:beginner,intermediate,advanced'],

            'is_special' => ['boolean'],
            'has_discount' => ['boolean'],

            'duration' => ['required', 'integer', 'min:1'],
            'total_videos' => ['required', 'integer', 'min:1'],

            'price' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],

            'discount' => ['nullable', 'integer', 'between:1,100', 'required_if:has_discount,1'],

            'description' => ['required', 'string'],
        ];
    }

    protected function prepareForValidation()
    {
        $this->merge([
            'slug' => Str::slug($this->input('slug')),
        ]);
        $this->merge([
            'is_special' => $this->has('is_special'),
            'has_discount' => $this->has('has_discount'),
        ]);

        $this->merge([
            'description' => Purifier::clean($this->input('description')),
        ]);
    }

    protected function failedValidation(Validator $validator): void
    {
        $response = response()->json([
            'message' => 'لطفا فیلدها را با دقت پر کنید !',
            'type' => 'danger',
            'errors' => $validator->errors(),
        ], 422);
        throw new ValidationException($validator, $response);
    }

    public function authorize(): bool
    {
        return true;
    }
}
