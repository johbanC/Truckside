<?php

namespace App\Http\Controllers\Cotizaciones;

use App\Http\Controllers\Controller;

class InicioController extends Controller
{
    public function __invoke()
    {
        return view('cotizaciones.inicio');
    }
}
