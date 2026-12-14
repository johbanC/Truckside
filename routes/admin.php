<?php

use Illuminate\Support\Facades\Route;

// admin.<dominio>: administrador del sitio web. Las rutas del panel las registra Filament
// (app/Providers/Filament/CmsPanelProvider.php). Aqui va solo lo auxiliar.
Route::domain(config('domains.admin'))->group(function () {
    // Panel interno: nunca debe aparecer en buscadores.
    Route::get('/robots.txt', fn () => response("User-agent: *\nDisallow: /\n", 200, ['Content-Type' => 'text/plain']));

    // Idioma del panel (en / es).
    Route::get('/panel/locale/{locale}', function (string $locale) {
        abort_unless(in_array($locale, ['en', 'es'], true), 404);
        if ($user = auth()->user()) {
            $user->forceFill(['locale' => $locale])->save();
        }

        return back();
    })->middleware('auth')->name('cms.locale');
});
