<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;

class CourseStep2Request extends FormRequest
{
    public function rules(): array
    {
        return [
            'thumbnail' => ['nullable', 'file', 'mimes:jpg,jpeg,png'],
            'video_link' => ['nullable', 'required_without:demo', 'url', 'max:100'],
            'demo' => ['nullable', 'required_without:video_link', 'file', 'mimes:mp4,mov,mkv,avi', 'max:512000'],
        ];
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
