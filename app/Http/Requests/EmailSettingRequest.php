<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EmailSettingRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'smtp_host' => ['nullable', 'string', 'max:255'],
            'smtp_port' => ['nullable', 'numeric', 'min:1', 'max:65535'],
            'smtp_encryption' => ['nullable', 'string', 'max:10'],
            'smtp_username' => ['nullable', 'string', 'max:255'],
            'smtp_password' => ['nullable', 'string', 'max:255'],
            'mail_from_name' => ['nullable', 'string', 'max:255'],
            'mail_from_address' => ['nullable', 'email'],
        ];
    }

    public function attributes()
    {
        return [
            'smtp_host' => 'سرویس میزبانی SMTP',
            'smtp_port' => 'پورت SMTP',
            'smtp_encryption' => 'SMTP امن',
            'smtp_username' => 'نام کاربری SMTP',
            'smtp_password' => 'رمز SMTP',
            'mail_from_name' => 'نام فرستنده',
            'mail_from_address' => 'ایمیل فرستنده',
        ];
    }

    public function authorize(): bool
    {
        return true;
    }
}
