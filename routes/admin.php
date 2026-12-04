<?php

use Illuminate\Support\Facades\Route;

// admin.<dominio> queda reservado para el administrador de contenido (CMS) del sitio web.
// Todavia no existe: por ahora muestra un aviso. La plataforma de cotizaciones (panel del
// personal) esta en cotizaciones.<dominio>.
Route::domain(config('domains.admin'))->group(function () {
    Route::get('/', fn () => response()->view('web.admin-placeholder'))->name('admin.placeholder');
});
