@php
    $active = trim($__env->yieldContent('active'));
    $canonical = rtrim(config('app.url'), '/').'/'.ltrim(request()->path() === '/' ? '' : request()->path(), '/');
@endphp
<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ st_plain('seo.'.$active.'-title') }}</title>
<meta name="description" content="{{ st_plain('seo.'.$active.'-description') }}">
<link rel="canonical" href="{{ $canonical }}">
<meta property="og:type" content="website">
<meta property="og:site_name" content="{{ st_plain('seo.site-name') }}">
<meta property="og:title" content="{{ st_plain('seo.'.$active.'-title') }}">
<meta property="og:description" content="{{ st_plain('seo.'.$active.'-description') }}">
<meta property="og:url" content="{{ $canonical }}">
<meta property="og:image" content="{{ url(site_media('og-image')) }}">
<meta property="og:locale" content="{{ app()->getLocale() === 'es' ? 'es_US' : 'en_US' }}">
<meta name="twitter:card" content="summary_large_image">
<link rel="icon" type="image/png" href="/favicon.png">
<link rel="stylesheet" href="/assets/site/css/styles.css">
</head>
<body>
@php
    $nav = ['index' => ['/', st_plain('layout.nav-home')], 'about-us' => ['/about-us', st_plain('layout.nav-about')], 'services' => ['/services', st_plain('layout.nav-services')], 'help-support' => ['/help-support', st_plain('layout.nav-help')]];
@endphp
<div style="width:100%">

<div style="background:#0c2b25;border-bottom:1px solid #1f4a41">
<div class="wrap" style="display:flex;align-items:center;justify-content:center;gap:16px;padding-top:8px;padding-bottom:8px;position:relative;flex-wrap:wrap">
<span style="color:#ffffff;font-size:14px;font-weight:600">@if($promoText){{ $promoText }}@else{!! st('layout.promo-pre') !!}<span style="color:#6ae2ae">{!! st('layout.promo-mid') !!}</span>{!! st('layout.promo-post') !!}@endif</span>
<a class="btn" href="/get-quote" style="min-height:32px;padding:0 16px;font-size:13px">{!! st('layout.free-quote') !!}</a>
<a href="{{ route('web.locale', app()->getLocale() === 'es' ? 'en' : 'es') }}" hreflang="{{ app()->getLocale() === 'es' ? 'en' : 'es' }}" style="position:absolute;right:24px;min-height:32px;padding:0 6px 0 12px;border-radius:999px;border:1px solid #2c5a50;color:#ffffff;font:600 12px Inter,sans-serif;display:flex;align-items:center;gap:8px;text-decoration:none">{{ st_plain('layout.switch') }} <span style="background:#6ae2ae;color:#0c2b25;border-radius:999px;padding:3px 8px">{{ strtoupper(app()->getLocale() === 'es' ? 'en' : 'es') }}</span></a>
</div>
</div>

<header style="background:#0c2b25">
<div class="wrap" style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:16px;padding-top:16px;padding-bottom:16px">
<a href="/" style="display:flex"><img src="{{ site_media('truckside-logo') }}" alt="Truckside commercial truck insurance agency" style="height:44px;width:auto;display:block"></a>
<nav aria-label="Main" style="display:flex;flex-wrap:wrap;gap:28px;font-weight:500;font-size:14px">
@foreach($nav as $key => [$href, $label])
<a href="{{ $href }}" @if($active === $key) aria-current="page" @endif style="text-decoration:none;color:{{ $active === $key ? '#6ae2ae' : '#ffffff' }};{{ $active === $key ? 'font-weight:700' : '' }}">{{ $label }}</a>
@endforeach
</nav>
<a href="{{ $telHref }}" style="font-size:14px;text-decoration:none;color:#ffffff;font-weight:600">{{ $phone ? st_plain('layout.sales').' '.$phone : st_plain('layout.email-us') }}</a>
</div>
</header>

@if(session('lead_ok'))
<div role="status" style="background:#6ae2ae;color:#0c2b25;font-weight:600;text-align:center;padding:14px 20px">{{ session('lead_ok') }}</div>
@endif
@if($errors->any())
<div role="alert" style="background:#fde8e8;color:#7a1d1d;font-weight:600;text-align:center;padding:14px 20px">@foreach($errors->all() as $e){{ $e }} @endforeach</div>
@endif

@yield('content')

@include('site._footer')

</div>
@stack('scripts')
<script src="/assets/site/js/main.js" defer></script>
</body>
</html>
