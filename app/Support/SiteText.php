<?php

namespace App\Support;

use App\Models\PageText;
use Illuminate\Support\Facades\Cache;
use Throwable;

/**
 * Textos editables del sitio publico.
 *
 * Orden de busqueda para cada clave: texto guardado desde admin.<dominio> -> lang/{idioma}/site.php
 * -> lang/en/site.php (ingles). Los idiomas son 'en' y 'es'.
 */
class SiteText
{
    public const LOCALES = ['en', 'es'];

    /** Etiquetas permitidas dentro de un texto (el resto se elimina al guardar). */
    public const ALLOWED_TAGS = '<span><strong><em><b><br>';

    /** @var array<string, array<string, string>> */
    private static array $files = [];

    public static function get(string $key, ?string $locale = null): string
    {
        $locale = static::locale($locale);

        return static::overrides($locale)[$key]
            ?? static::file($locale)[$key]
            ?? static::file('en')[$key]
            ?? $key;
    }

    /** Version sin etiquetas, para JavaScript y atributos. */
    public static function plain(string $key, ?string $locale = null): string
    {
        return trim(html_entity_decode(strip_tags(static::get($key, $locale)), ENT_QUOTES | ENT_HTML5));
    }

    public static function locale(?string $locale = null): string
    {
        $locale ??= app()->getLocale();

        return in_array($locale, static::LOCALES, true) ? $locale : 'en';
    }

    /** @return array<string, string> clave => texto original del idioma (sin ediciones del admin) */
    public static function file(string $locale): array
    {
        return static::$files[$locale] ??= (is_file($path = lang_path($locale.'/site.php')) ? require $path : []);
    }

    /** @return array<string, string> */
    public static function overrides(string $locale): array
    {
        try {
            return Cache::rememberForever('page_texts.'.$locale, fn () => PageText::where('locale', $locale)->pluck('value', 'key')->all());
        } catch (Throwable) {
            return [];
        }
    }

    public static function forget(): void
    {
        foreach (static::LOCALES as $locale) {
            Cache::forget('page_texts.'.$locale);
        }
    }

    /** Elimina etiquetas y atributos no permitidos de un texto editado. */
    public static function sanitize(string $value): string
    {
        $value = strip_tags($value, static::ALLOWED_TAGS);

        return preg_replace(['/\son\w+\s*=\s*("[^"]*"|\'[^\']*\')/i', '/javascript:/i'], '', trim($value));
    }

    /** Grupos (paginas) con sus claves, a partir del archivo en ingles. @return array<string, array<int, string>> */
    public static function groups(): array
    {
        $groups = [];
        foreach (array_keys(static::file('en')) as $key) {
            $groups[strstr($key, '.', true)][] = $key;
        }

        return $groups;
    }
}
