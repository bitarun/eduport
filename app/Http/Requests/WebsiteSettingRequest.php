<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class WebsiteSettingRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'site_name' => ['required', 'string', 'max:255'],
            'site_copyright' => ['nullable', 'string', 'max:255'],
            'site_url' => ['required', 'url'],
            'site_description' => ['nullable'],
            'site_phone' => ['required', 'string', 'max:20'],
            'support_email' => ['required', 'email'],
            'registration_status' => ['required', 'boolean'],
            'site_address' => ['nullable', 'string'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'registration_status' => $this->has('registration_status'),
        ]);
    }

    public function authorize(): bool
    {
        return true;
    }
}
