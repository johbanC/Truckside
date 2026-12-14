<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;

class HomeController extends Controller
{
    /** Paginas del sitio publico: ruta => vista (resources/views/site). */
    public const PAGES = [
        '/' => 'home',
        'about-us' => 'about',
        'services' => 'services',
        'truck-services' => 'truck-services',
        'help-support' => 'help',
        'get-quote' => 'get-quote',
        'privacy-policy' => 'privacy',
        'terms-and-conditions' => 'terms',
    ];

    public function __invoke(string $page = '/')
    {
        abort_unless(isset(self::PAGES[$page]), 404);

        return view('site.'.self::PAGES[$page]);
    }
}
