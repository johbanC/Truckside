<?php

use App\Http\Controllers\Admin\DashboardController;
use Illuminate\Support\Facades\Route;

// Panel de administración (admin.<dominio>)
Route::domain(config('domains.admin'))->name('admin.')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');
});
