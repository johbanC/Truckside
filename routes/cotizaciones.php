<?php

use App\Http\Controllers\ApplicationPdfController;
use App\Http\Controllers\ProposalPdfController;
use App\Http\Controllers\QuoteDocumentController;
use App\Http\Controllers\QuotePdfController;
use App\Livewire\ApplyForm;
use App\Livewire\ProposalAccept;
use App\Models\Application;
use App\Models\Quote;
use Illuminate\Support\Facades\Route;

// Plataforma de cotizaciones: cotizaciones.<dominio>. El panel del personal (Filament, ver
// app/Providers/Filament/AdminPanelProvider.php) vive en la raiz de este dominio; aqui van
// los enlaces con token para el cliente y las rutas auxiliares.
Route::domain(config('domains.cotizaciones'))->group(function () {
    // Panel interno: nunca debe aparecer en buscadores.
    Route::get('/robots.txt', fn () => response("User-agent: *\nDisallow: /\n", 200, ['Content-Type' => 'text/plain']));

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

    // Segunda firma del cliente: la propuesta formal de una cotizacion (enlace con token).
    Route::get('/proposal/{token}', ProposalAccept::class)->name('proposal.show');
    Route::get('/proposal/{token}/pdf/{locale?}', [ProposalPdfController::class, 'proposal'])->whereIn('locale', ['en', 'es'])->name('proposal.pdf');
    Route::get('/proposal/{token}/binder/{locale?}', [ProposalPdfController::class, 'binder'])->whereIn('locale', ['en', 'es'])->name('proposal.binder');
    Route::get('/proposal/{token}/signed', [ProposalPdfController::class, 'signed'])->name('proposal.signed');

    // Documentos de cotizacion para el personal: propuesta, binder, copia firmada.
    Route::get('/quotes/{quote}/pdf/{kind}/{locale?}', [QuotePdfController::class, 'staff'])
        ->whereIn('kind', ['proposal', 'binder', 'signed'])
        ->whereIn('locale', ['en', 'es'])
        ->middleware('auth')
        ->name('quotes.pdf');

    // Archivos de la cotizacion (solo personal, autorizado por cotizacion, descargas auditadas).
    Route::get('/quote-documents/{document}', [QuoteDocumentController::class, 'download'])
        ->middleware('auth')
        ->name('quote-documents.download');

    // Copia que firmo el cliente, tal como estaba al firmar.
    Route::get('/applications/{token}/signed', [ApplicationPdfController::class, 'signed'])->name('applications.signed');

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

        $quote = $application ? null : Quote::with('application')->where('verification_code', $code)->first();

        return response()->view('verify', [
            'application' => $application,
            'quote' => $quote,
            'code' => $code,
        ]);
    })->name('verify');
});
