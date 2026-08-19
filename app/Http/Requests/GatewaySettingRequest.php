<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GatewaySettingRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'gateway_name' => ['required', 'string', 'max:255'],
            'gateway_merchant_id' => ['required', 'string', 'max:255'],
            'gateway_callback_url' => ['required', 'url'],
            'gateway_is_ssl' => ['required', 'boolean'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'gateway_is_ssl' => $this->has('gateway_is_ssl'),
        ]);
    }

    public function attributes(): array
    {
        return [
            'gateway_name' => 'نام درگاه پرداخت',
            'gateway_merchant_id' => 'مرچنت ID',
            'gateway_callback_url' => 'آدرس بازگشت (Callback URL)',
            'gateway_is_ssl' => 'وضعیت SSL',
        ];
    }

    public function authorize(): bool
    {
        return true;
    }
}
