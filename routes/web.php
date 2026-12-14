<?php

use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\LeadController;
use Illuminate\Support\Facades\Route;

// Sitio publico. Se carga despues de admin y cotizaciones (ver bootstrap/app.php),
// por eso atiende el dominio principal, www y 127.0.0.1.
Route::get('/', HomeController::class)->name('web.home');

foreach (array_keys(HomeController::PAGES) as $page) {
    if ($page !== '/') {
        Route::get('/'.$page, fn () => app(HomeController::class)($page))->name('web.'.$page);
    }
}

// Formularios del sitio (cotizacion y consulta). Guardan el contacto en el panel de admin.
Route::post('/leads/{kind}', [LeadController::class, 'store'])
    ->whereIn('kind', ['quote', 'consult'])
    ->middleware('throttle:6,1')
    ->name('leads.store');
