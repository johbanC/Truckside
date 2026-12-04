<?php

use App\Http\Controllers\Web\HomeController;
use Illuminate\Support\Facades\Route;

// Sitio público (dominio principal)
Route::domain(config('domains.web'))->group(function () {
    Route::get('/', HomeController::class)->name('web.home');
});
