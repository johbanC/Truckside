<?php

namespace App\Http\Middleware;

use App\Support\SiteText;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetSiteLocale
{
    /** Idioma del sitio publico: el elegido por el visitante (sesion) o ingles. */
    public function handle(Request $request, Closure $next): Response
    {
        app()->setLocale(SiteText::locale($request->session()->get('web_locale', 'en')));

        return $next($request);
    }
}
