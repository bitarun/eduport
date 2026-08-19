<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            'site_name' => 'Eduport',
            'site_copyright' => '© ' . date('Y') . ' ' . 'Eduport',
            'site_email' => fake()->unique()->safeEmail(),
            'site_url' => 'www.eduport.com',
            'site_description' => fake()->realText(200),
            'site_phone' => '09121426567',
            'support_email' => fake()->safeEmail(),
            'registration_status' => fake()->boolean() ? 1 : 0,
            'site_address' => 'تهران، خیابان اباذر',
        ];

        foreach ($settings as $key => $value) {
            Setting::set($key, $value);
        }
    }
}
