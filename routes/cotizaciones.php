<?php

use App\Http\Controllers\ApplicationPdfController;
use App\Livewire\ApplyForm;
use App\Models\Application;
use Illuminate\Support\Facades\Route;

// Plataforma de cotizaciones: cotizaciones.<dominio>. El panel del personal (Filament, ver
// app/Providers/Filament/AdminPanelProvider.php) vive en la raiz de este dominio; aqui van
// los enlaces con token para el cliente y las rutas auxiliares.
Route::domain(config('domains.cotizaciones'))->group(function () {
    // Idioma del panel (en / es).
    Route::get('/panel/locale/{locale}', function (string $locale) {
        abort_unless(in_array($locale, ['en', 'es'], true), 404);
        if ($user = auth()->user()) {
            $user->forceFill(['locale' => $locale])->save();
        }

        return back();
    })->middleware('auth')->name('panel.locale');

    // Formulario del cliente (enlace con token, sin login).
    Route::get('/apply/{token}', ApplyForm::class)->name('apply.show');

    // PDF de marca de una solicitud, en ingles o espanol.
    Route::get('/applications/{token}/pdf/{locale?}', [ApplicationPdfController::class, 'show'])
        ->whereIn('locale', ['en', 'es'])
        ->name('applications.pdf');

    // Carta de bienvenida, se envia al cliente cuando firma.
    Route::get('/applications/{token}/welcome-letter/{locale?}', [ApplicationPdfController::class, 'welcomeLetter'])
        ->whereIn('locale', ['en', 'es'])
        ->name('applications.welcome-letter');

    // Verificacion publica del documento (destino del QR).
    Route::get('/verify/{code}', function (string $code) {
        $application = Application::where('verification_code', $code)->first();

        return response()->view('verify', [
            'application' => $application,
            'code' => $code,
        ]);
    })->name('verify');
});
