<?php

use App\Http\Controllers\Web\HomeController;
use Illuminate\Support\Facades\Route;

// Sitio publico. Se carga despues de admin y cotizaciones (ver bootstrap/app.php),
// por eso atiende el dominio principal, www y 127.0.0.1.
Route::get('/', HomeController::class)->name('web.home');
