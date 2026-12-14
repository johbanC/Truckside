<?php

namespace App\Providers\Filament;

use App\Http\Middleware\SetPanelLocale;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\MenuItem;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

/** Administrador del sitio web publico: admin.<dominio>. */
class CmsPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('cms')
            ->domain(config('domains.admin'))
            ->path('')
            ->login()
            ->passwordReset()
            ->brandName('Truckside · Website')
            ->brandLogo(asset('images/brand/logo-dark.png'))
            ->darkModeBrandLogo(asset('images/brand/logo-white.png'))
            ->brandLogoHeight('2.2rem')
            ->font('Inter')
            ->favicon(asset('images/brand/shield.png'))
            ->colors(['primary' => Color::hex('#6AE2AE')])
            ->discoverResources(in: app_path('Filament/Cms/Resources'), for: 'App\\Filament\\Cms\\Resources')
            ->discoverPages(in: app_path('Filament/Cms/Pages'), for: 'App\\Filament\\Cms\\Pages')
            ->pages([Pages\Dashboard::class])
            ->widgets([])
            ->userMenuItems([
                MenuItem::make()
                    ->label(fn () => __('cms.go_quotes'))
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->url(fn () => 'https://'.config('domains.cotizaciones'), shouldOpenInNewTab: true),
                MenuItem::make()->label('English')->icon('heroicon-o-language')
                    ->url(fn () => route('cms.locale', 'en'))
                    ->visible(fn () => app()->getLocale() !== 'en'),
                MenuItem::make()->label('Español')->icon('heroicon-o-language')
                    ->url(fn () => route('cms.locale', 'es'))
                    ->visible(fn () => app()->getLocale() !== 'es'),
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
                SetPanelLocale::class,
            ])
            ->authMiddleware([Authenticate::class]);
    }
}
