<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SocialSettingRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'instagram' => ['nullable','url','max:255'],
            'telegram'  => ['nullable','url','max:255'],
            'linkedin'  => ['nullable','url','max:255'],
            'x'         => ['nullable','url','max:255'],
        ];
    }

    public function authorize(): bool
    {
        return true;
    }
}
