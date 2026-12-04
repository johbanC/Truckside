<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\App;

class HomeController extends Controller
{
    public function __invoke()
    {
        $locale = session('web_locale', 'en');
        App::setLocale(in_array($locale, ['en', 'es'], true) ? $locale : 'en');

        return view('web.home');
    }
}
