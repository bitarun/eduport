<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class SettingServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        try {

            View::composer('*', function ($view) {

                $keys = [
                    'site_name', 'site_copyright', 'site_email', 'site_url', 'site_description', 'site_phone',
                    'support_email', 'registration_status', 'site_address', 'x', 'telegram', 'instagram', 'linkedin',
                ];

                $settings = Setting::query()->whereIn('key', $keys)->get()
                    ->pluck('value', 'key')->toArray();
                $view->with('settings', $settings);
            });

            if (Schema::hasTable('settings')) {
                config([
                    'mail.from.address' => Setting::get('mail_from_address'),
                    'mail.from.name' => Setting::get('mail_from_name'),

                    'mail.mailers.smtp.host' => Setting::get('smtp_host'),
                    'mail.mailers.smtp.port' => Setting::get('smtp_port'),
                    'mail.mailers.smtp.encryption' => Setting::get('smtp_encryption'),
                    'mail.mailers.smtp.username' => Setting::get('smtp_username'),
                    'mail.mailers.smtp.password' => Setting::get('smtp_password'),


                    'gateway.zibal.merchant_id' => Setting::get('gateway_merchant_id'),
                    'gateway.zibal.callback_url' => Setting::get('gateway_callback_url'),
                    'gateway.zibal.is_ssl' => Setting::get('gateway_is_ssl'),
                ]);
            }

        } catch (\Exception $e) {
            report($e);
        }
    }
}
