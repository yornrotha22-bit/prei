<?php

namespace App\Models;

use Database\Factories\SettingFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    /** @use HasFactory<SettingFactory> */
    use HasFactory;

    public const CACHE_KEY = 'settings.all';

    protected $fillable = ['key', 'value', 'group'];

    protected function casts(): array
    {
        return ['value' => 'array'];
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        return static::allCached()[$key] ?? $default;
    }

    /**
     * Read a setting and resolve translatable values for the current locale.
     */
    public static function localized(string $key, ?string $default = null): ?string
    {
        $value = static::get($key);

        if (is_array($value)) {
            $value = $value[app()->getLocale()] ?? $value['km'] ?? $value['en'] ?? null;
        }

        return filled($value) ? (string) $value : $default;
    }

    /**
     * @return array<string, mixed>
     */
    public static function allCached(): array
    {
        return Cache::rememberForever(self::CACHE_KEY, fn (): array => static::query()
            ->get()
            ->mapWithKeys(fn (self $setting): array => [$setting->key => $setting->value])
            ->all());
    }

    public static function set(string $key, mixed $value, string $group = 'general'): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value, 'group' => $group]);

        Cache::forget(self::CACHE_KEY);
    }

    public static function flushCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    protected static function booted(): void
    {
        static::saved(fn (): mixed => Cache::forget(self::CACHE_KEY));
        static::deleted(fn (): mixed => Cache::forget(self::CACHE_KEY));
    }
}
