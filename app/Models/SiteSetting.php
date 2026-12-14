<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\QueryException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class SiteSetting extends Model
{
    protected $fillable = [
        'key',
        'value',
    ];

    /**
     * Retrieve a setting value with a fallback default.
     */
    public static function value(string $key, ?string $default = null): ?string
    {
        return static::map()->get($key, $default);
    }

    /**
     * Persist a setting value and refresh the cached map.
     */
    public static function put(string $key, ?string $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);

        Cache::forget(static::cacheKey());
    }

    /**
     * Cached map of all settings keyed by their setting key.
     * Stored as a plain array so it survives `allowed_classes = false`.
     * Falls back to an empty map if the table is unavailable.
     *
     * @return Collection<string, string|null>
     */
    public static function map(): Collection
    {
        $map = Cache::rememberForever(static::cacheKey(), function () {
            try {
                return static::query()->pluck('value', 'key')->all();
            } catch (QueryException) {
                return [];
            }
        });

        return collect($map);
    }

    /**
     * Flush the cached settings map.
     */
    public static function flushCache(): void
    {
        Cache::forget(static::cacheKey());
    }

    protected static function cacheKey(): string
    {
        return 'site.settings';
    }
}
