<?php

namespace App\Models;

use App\Support\SiteText;
use Illuminate\Database\Eloquent\Model;

/** Texto del sitio editado desde el panel (sobrescribe lang/{idioma}/site.php). */
class PageText extends Model
{
    protected $guarded = ['id'];

    protected static function booted(): void
    {
        static::saved(fn () => SiteText::forget());
        static::deleted(fn () => SiteText::forget());
    }
}
