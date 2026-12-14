<?php

use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\LeadController;
use App\Http\Middleware\SetSiteLocale;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;

// Sitio publico. Se carga despues de admin y cotizaciones (ver bootstrap/app.php),
// por eso atiende el dominio principal, www y 127.0.0.1.
Route::middleware(SetSiteLocale::class)->group(function () {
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
});

// Selector de idioma (en / es): se guarda en la sesion y se vuelve a la pagina anterior.
Route::get('/lang/{locale}', function (string $locale) {
    abort_unless(in_array($locale, ['en', 'es'], true), 404);
    session(['web_locale' => $locale]);

    return back(fallback: '/');
})->name('web.locale');

// Buscadores: el sitio publico se indexa; admin. y cotizaciones. no (ver routes/admin.php y cotizaciones.php).
Route::get('/robots.txt', function () {
    return response("User-agent: *\nAllow: /\nDisallow: /leads/\nDisallow: /lang/\n\nSitemap: ".URL::to('/sitemap.xml')."\n", 200, ['Content-Type' => 'text/plain']);
});

Route::get('/sitemap.xml', function () {
    $urls = collect(array_keys(HomeController::PAGES))
        ->map(fn ($page) => '  <url><loc>'.e(URL::to($page === '/' ? '/' : '/'.$page)).'</loc></url>')
        ->implode("\n");

    return response("<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n".$urls."\n</urlset>\n", 200, ['Content-Type' => 'application/xml']);
});
