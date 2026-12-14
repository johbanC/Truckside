<?php

namespace App\Providers;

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
            $phone = (string) config('truckside.agency_phone');
            $tel = (string) config('truckside.agency_phone_tel');
            $email = (string) config('truckside.agency_email');

            $view->with([
                'phone' => $phone,
                'email' => $email,
                'phoneText' => $phone ?: $email,
                // Sin telefono, los botones de llamada abren un correo.
                'telHref' => $tel ? 'tel:'.$tel : 'mailto:'.$email,
                'whatsapp' => preg_replace('/\D/', '', (string) config('truckside.agency_whatsapp')),
            ]);
        });
    }
}
