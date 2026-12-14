<?php

namespace App\Models;

use App\Support\SiteMediaSlots;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Throwable;

class SiteMedia extends Model
{
    protected $table = 'site_media';

    protected $guarded = ['id'];

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget('site_media'));
        static::deleted(fn () => Cache::forget('site_media'));
    }

    /** @return array<string, string> slot => ruta en el disco public */
    public static function overrides(): array
    {
        try {
            return Cache::rememberForever('site_media', fn () => static::query()->pluck('path', 'slot')->all());
        } catch (Throwable) {
            return [];
        }
    }

    /** URL publica del archivo del slot: el subido desde el panel o el que viene con el sitio. */
    public static function url(string $slot): string
    {
        $path = static::overrides()[$slot] ?? null;

        if ($path && Storage::disk('public')->exists($path)) {
            return '/storage/'.$path;
        }

        return SiteMediaSlots::all()[$slot][1] ?? '';
    }
}
