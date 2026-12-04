<?php

// Dominio base (sin subdominio). Local: localhost -> admin.localhost, cotizaciones.localhost
// Producción: trucksideinsurance.com (ajustar en .env)
$base = env('APP_BASE_DOMAIN', 'localhost');

return [
    'base' => $base,
    'web' => $base,
    'admin' => env('ADMIN_DOMAIN', 'admin.'.$base),
    'cotizaciones' => env('COTIZACIONES_DOMAIN', 'cotizaciones.'.$base),
];
