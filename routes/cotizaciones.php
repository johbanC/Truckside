<?php

use App\Http\Controllers\Cotizaciones\InicioController;
use Illuminate\Support\Facades\Route;

// Plataforma de cotizaciones (cotizaciones.<dominio>)
Route::domain(config('domains.cotizaciones'))->name('cotizaciones.')->group(function () {
    Route::get('/', InicioController::class)->name('inicio');
});
