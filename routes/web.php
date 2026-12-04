<?php

use App\Http\Controllers\Web\HomeController;
use Illuminate\Support\Facades\Route;

// Sitio publico. Se carga despues de admin y cotizaciones (ver bootstrap/app.php),
// por eso atiende el dominio principal, www y 127.0.0.1.
Route::get('/', HomeController::class)->name('web.home');

// Selector de idioma (en / es). Se guarda en la sesion; el predeterminado es ingles.
Route::get('/lang/{locale}', function (string $locale) {
    abort_unless(in_array($locale, ['en', 'es'], true), 404);
    session(['web_locale' => $locale]);

    return redirect()->route('web.home');
})->name('web.locale');
