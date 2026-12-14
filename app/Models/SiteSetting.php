<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Throwable;

/** Fila unica con los datos editables del sitio publico. */
class SiteSetting extends Model
{
    public const FIELDS = [
        'phone', 'email', 'whatsapp', 'address',
        'facebook_url', 'instagram_url', 'tiktok_url', 'x_url',
        'promo_text', 'ghl_webhook_url',
    ];

    protected $guarded = ['id'];

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget('site_settings'));
    }

    public static function current(): self
    {
        try {
            // Se guarda el arreglo de atributos (no el modelo): la cache no deserializa clases.
            $attributes = Cache::rememberForever('site_settings', fn () => (static::query()->first() ?? static::create([]))->getAttributes());
        } catch (Throwable) {
            // Si la base falla, el sitio publico sigue mostrando los valores de config.
            return new static;
        }

        return (new static)->newFromBuilder($attributes);
    }

    /** Valor guardado o, si esta vacio, el de config/truckside.php. */
    public static function value(string $key, mixed $fallback = null): mixed
    {
        $value = static::current()->{$key};

        return filled($value) ? $value : $fallback;
    }

    /** "(754) 555-0147" -> "tel:+17545550147". */
    public static function telHref(?string $phone): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) $phone);

        if ($digits === '') {
            return null;
        }

        return 'tel:+'.(strlen($digits) === 10 ? '1'.$digits : $digits);
    }
}
