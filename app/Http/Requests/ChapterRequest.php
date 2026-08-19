<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface;

class ChapterRequest extends FormRequest
{
    public function rules(): array
    {
        $chapterId = $this->route('chapter')?->id;

        return [
            'course_id' => ['required', 'integer', 'exists:courses,id'],

            'title' => ['required', 'min:5', 'string', 'max:255'],

            'description' => ['nullable', 'min:10', 'string'],

            'order' => ['required', 'integer', 'min:1',
                Rule::unique('chapters')
                    ->where(fn($q) => $q->where('course_id', $this->course_id))
                    ->ignore($chapterId),
            ],

            'is_published' => ['boolean'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_published' => $this->boolean('is_published'),
        ]);
    }

    public function attributes()
    {
        return ['order' => 'شماره فصل'];
    }

    public function authorize(): bool
    {
        return true;
    }
}
