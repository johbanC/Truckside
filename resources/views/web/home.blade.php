<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('web.title') }}</title>
    <meta name="description" content="{{ __('web.description') }}">
    <link rel="icon" href="/favicon.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Rethink+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <style>
        :root { --mint:#6AE2AE; --green:#0C2B25; --asphalt:#0E1821; --dash:#18463C; --tint:#E6F9F0; --gauge:#4A5D58; }
        * { box-sizing: border-box; }
        body { margin:0; font-family:'Inter',system-ui,sans-serif; background:var(--asphalt); color:#fff; line-height:1.55; }
        .wrap { max-width:960px; margin:0 auto; padding:0 20px; }
        header { padding:20px 0; }
        .bar { display:flex; align-items:center; justify-content:space-between; }
        .lang { border:1px solid var(--mint); color:var(--mint); border-radius:999px; padding:6px 14px; font-size:14px; font-weight:600; text-decoration:none; }
        header img { height:44px; width:auto; display:block; }
        .hero { padding:56px 0 72px; background:linear-gradient(135deg,var(--green),var(--asphalt) 70%); }
        h1 { font-family:'Rethink Sans',sans-serif; font-weight:800; font-size:clamp(40px,8vw,72px); line-height:1; margin:0 0 20px; }
        h1 span { color:var(--mint); }
        .lead { font-size:18px; max-width:560px; color:#d8e6e1; margin:0 0 28px; }
        .btn { display:inline-block; font-family:'Rethink Sans',sans-serif; font-weight:700; font-size:18px; border-radius:8px; padding:14px 26px; text-decoration:none; }
        .btn-primary { background:var(--mint); color:var(--green); }
        .btn-ghost { border:2px solid var(--mint); color:var(--mint); margin-left:10px; }
        .cards { display:grid; gap:16px; grid-template-columns:repeat(auto-fit,minmax(240px,1fr)); padding:56px 0; }
        .card { background:var(--green); border-radius:12px; padding:24px; }
        .card h3 { font-family:'Rethink Sans',sans-serif; font-weight:700; margin:0 0 8px; color:var(--mint); }
        .card p { margin:0; color:#d8e6e1; }
        .es { text-align:center; padding:0 0 56px; color:var(--mint); font-family:'Rethink Sans',sans-serif; font-weight:700; font-size:20px; }
        footer { border-top:1px solid rgba(255,255,255,.1); padding:24px 0; font-size:13px; color:#8fa39d; text-align:center; }
    </style>
</head>
<body>
    <header><div class="wrap bar"><img src="{{ asset('images/brand/logo-white.png') }}" alt="Truckside Insurance Agency"><a class="lang" href="{{ route('web.locale', app()->getLocale() === 'es' ? 'en' : 'es') }}">{{ __('web.switch_to') }}</a></div></header>

    <section class="hero">
        <div class="wrap">
            <h1>{{ __('web.hero_1') }}<br><span>{{ __('web.hero_2') }}</span></h1>
            <p class="lead">{{ __('web.lead') }}</p>
            @if(config('truckside.agency_phone_tel'))
            <a class="btn btn-primary" href="tel:{{ config('truckside.agency_phone_tel') }}">{{ __('web.cta_call') }}</a>
            @else
            <a class="btn btn-primary" href="mailto:{{ config('truckside.agency_email') }}">{{ __('web.cta_quote') }}</a>
            @endif
        </div>
    </section>

    <section class="wrap cards">
        <div class="card"><h3>{{ __('web.card1_title') }}</h3><p>{{ __('web.card1_text') }}</p></div>
        <div class="card"><h3>{{ __('web.card2_title') }}</h3><p>{{ __('web.card2_text') }}</p></div>
        <div class="card"><h3>{{ __('web.card3_title') }}</h3><p>{{ __('web.card3_text') }}</p></div>
    </section>

    <p class="es">{{ __('web.bilingual') }}</p>

    <footer><div class="wrap">{{ config('truckside.agency_name') }} · {{ config('truckside.agency_contact') }}</div></footer>
</body>
</html>
