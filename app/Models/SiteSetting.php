<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class SiteSetting extends Model
{
    protected $guarded = [];

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget('site_settings'));
        static::deleted(fn () => Cache::forget('site_settings'));
    }

    /** Settings as a plain array, read from the database only after they change. */
    public static function cached(): array
    {
        return Cache::rememberForever('site_settings', fn () => static::first()?->toArray() ?? []);
    }
}
