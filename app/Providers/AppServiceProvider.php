<?php

namespace App\Providers;

use App\Models\SiteSetting;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Datos de contacto compartidos por todas las paginas del sitio publico.
        View::composer('site.*', function ($view) {
            $phone = (string) SiteSetting::value('phone', config('truckside.agency_phone'));
            $email = (string) SiteSetting::value('email', config('truckside.agency_email'));
            $tel = SiteSetting::telHref($phone) ?: (config('truckside.agency_phone_tel') ? 'tel:'.config('truckside.agency_phone_tel') : null);

            $view->with([
                'phone' => $phone,
                'email' => $email,
                'phoneText' => $phone ?: $email,
                // Sin telefono, los botones de llamada abren un correo.
                'telHref' => $phone && $tel ? $tel : 'mailto:'.$email,
                'whatsapp' => preg_replace('/\D/', '', (string) SiteSetting::value('whatsapp', config('truckside.agency_whatsapp'))),
                'address' => (string) SiteSetting::value('address', config('truckside.agency_address')),
                'promoText' => SiteSetting::value('promo_text'),
                'social' => [
                    'Facebook' => ['f', SiteSetting::value('facebook_url')],
                    'Instagram' => ['ig', SiteSetting::value('instagram_url')],
                    'TikTok' => ['tt', SiteSetting::value('tiktok_url')],
                    'X' => ['X', SiteSetting::value('x_url')],
                ],
            ]);
        });
    }
}
