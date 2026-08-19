<?php

namespace App\Http\Requests;

use App\Models\Review;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class ReviewStoreRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'min:5'],
        ];
    }

    public function authorize(): bool
    {
        return Gate::allows('create', [Review::class, $this->route('course')]);
    }

    protected function failedAuthorization()
    {
        abort(403, 'ثبت دیدگاه تنها در صورتی مجاز است که دوره را خریداری کرده‌باشید!');
    }
}
