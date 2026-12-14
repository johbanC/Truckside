<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title')</title>
<meta name="description" content="@yield('description', 'Liability, cargo and physical damage for owner-operators and small fleets. One call, a real agent, a quote you understand.')">
<link rel="icon" type="image/png" href="/favicon.png">
<link rel="stylesheet" href="/assets/site/css/styles.css">
</head>
<body>
@php
    $nav = ['index' => ['/', 'Home'], 'about-us' => ['/about-us', 'About Us'], 'services' => ['/services', 'Services'], 'help-support' => ['/help-support', 'Help & Support']];
    $active = trim($__env->yieldContent('active'));
@endphp
<div style="width:100%">

<div style="background:#0c2b25;border-bottom:1px solid #1f4a41">
<div class="wrap" style="display:flex;align-items:center;justify-content:center;gap:16px;padding-top:8px;padding-bottom:8px;position:relative;flex-wrap:wrap">
<span style="color:#ffffff;font-size:14px;font-weight:600">@if($promoText){{ $promoText }}@else Get your <span style="color:#6ae2ae">free insurance quote</span> today @endif</span>
<a class="btn" href="/get-quote" style="min-height:32px;padding:0 16px;font-size:13px">Free Quote</a>
</div>
</div>

<header style="background:#0c2b25">
<div class="wrap" style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:16px;padding-top:16px;padding-bottom:16px">
<a href="/" style="display:flex"><img src="/assets/site/images/truckside-logo.png" alt="Truckside commercial truck insurance agency" style="height:44px;width:auto;display:block"></a>
<nav aria-label="Main" style="display:flex;flex-wrap:wrap;gap:28px;font-weight:500;font-size:14px">
@foreach($nav as $key => [$href, $label])
<a href="{{ $href }}" @if($active === $key) aria-current="page" @endif style="text-decoration:none;color:{{ $active === $key ? '#6ae2ae' : '#ffffff' }};{{ $active === $key ? 'font-weight:700' : '' }}">{{ $label }}</a>
@endforeach
</nav>
<a href="{{ $telHref }}" style="font-size:14px;text-decoration:none;color:#ffffff;font-weight:600">{{ $phone ? 'Sales: '.$phone : 'Email us' }}</a>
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
