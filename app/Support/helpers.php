<?php

use App\Support\SiteText;

if (! function_exists('st')) {
    /** Texto editable del sitio (HTML). Uso en Blade: {!! st('home.hero') !!} */
    function st(string $key): string
    {
        return SiteText::get($key);
    }
}

if (! function_exists('st_plain')) {
    /** Texto editable sin etiquetas (JavaScript, atributos). */
    function st_plain(string $key): string
    {
        return SiteText::plain($key);
    }
}
