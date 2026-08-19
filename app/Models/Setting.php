<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'key', 'value',
    ];

    public static function get(string $key, string $default = '')
    {
        return Cache::rememberForever("setting_{$key}", function () use ($key, $default) {

            $setting = self::query()->where('key', $key)->first();
            return $setting->value ?? $default;
        });
    }

    public static function set(string $key, $value): void
    {
        self::query()->updateOrCreate(
            ['key' => $key],
            ['value' => is_bool($value) ? (int) $value : $value]
        );
        Cache::forget("setting_{$key}");
    }
}
