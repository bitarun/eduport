<?php

namespace App\Services;

use App\Models\Setting;

class SettingService
{
    public function update(array $data): void
    {
        foreach ($data as $key => $value) {
            Setting::set($key, $value);
        }
    }

    public function all(): array
    {
        return Setting::query()->pluck('value', 'key')->toArray();
    }
}
