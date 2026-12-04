<?php

use Illuminate\Support\Facades\Route;

// Panel de administracion: admin.<dominio>. Las rutas del panel las registra Filament
// (ver app/Providers/Filament/AdminPanelProvider.php). Aqui va solo lo auxiliar.
Route::domain(config('domains.admin'))->group(function () {
    // Idioma del panel (en / es).
    Route::get('/panel/locale/{locale}', function (string $locale) {
        abort_unless(in_array($locale, ['en', 'es'], true), 404);
        if ($user = auth()->user()) {
            $user->forceFill(['locale' => $locale])->save();
        }

        return back();
    })->middleware('auth')->name('panel.locale');
});
