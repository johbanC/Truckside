@php
    $phone = config('truckside.agency_phone');
    $tel = config('truckside.agency_phone_tel');
    $email = config('truckside.agency_email');
    $quoteUrl = $tel ? 'tel:'.$tel : 'mailto:'.$email.'?subject='.rawurlencode(__('web.cta_quote'));
    $other = app()->getLocale() === 'es' ? 'en' : 'es';
    $icons = [
        'owner' => '<rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/>',
        'fleet' => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
        'cargo' => '<path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/>',
        'damage' => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>',
        'liability' => '<rect x="2" y="7" width="20" height="14" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/>',
        'workers' => '<polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/>',
    ];
    $svg = fn ($k) => '<svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'.$icons[$k].'</svg>';
@endphp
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
        :root { --mint:#6AE2AE; --mint-d:#3FBF8B; --green:#0C2B25; --asphalt:#0E1821; --dash:#18463C; --tint:#E6F9F0; --gauge:#4A5D58; --ink:#10201c; }
        * { box-sizing:border-box; }
        html { scroll-behavior:smooth; }
        body { margin:0; font-family:'Inter',system-ui,sans-serif; background:var(--asphalt); color:#fff; line-height:1.6; }
        h1,h2,h3 { font-family:'Rethink Sans',sans-serif; line-height:1.1; margin:0; }
        a { color:inherit; }
        .wrap { max-width:1120px; margin:0 auto; padding:0 20px; }
        .kicker { font-size:12px; font-weight:600; letter-spacing:.16em; text-transform:uppercase; color:var(--mint); margin:0 0 12px; }
        .on-light .kicker { color:var(--dash); }
        .btn { display:inline-block; font-family:'Rethink Sans',sans-serif; font-weight:700; font-size:16px; border-radius:10px; padding:14px 26px; text-decoration:none; background:var(--mint); color:var(--green); transition:transform .15s, background .15s; border:0; cursor:pointer; }
        .btn:hover { background:#86ebc0; transform:translateY(-1px); }
        .btn-sm { padding:8px 16px; font-size:14px; border-radius:8px; }
        .btn-dark { background:var(--green); color:var(--mint); }
        .btn-dark:hover { background:var(--dash); }

        .promo { background:var(--green); font-size:14px; padding:8px 0; text-align:center; border-bottom:1px solid rgba(255,255,255,.08); }
        .promo .wrap { display:flex; gap:12px; justify-content:center; align-items:center; flex-wrap:wrap; }
        .promo span { color:#d8e6e1; }

        header.nav { position:sticky; top:0; z-index:20; background:rgba(14,24,33,.92); backdrop-filter:blur(8px); border-bottom:1px solid rgba(255,255,255,.08); }
        header.nav .wrap { display:flex; align-items:center; justify-content:space-between; gap:16px; height:72px; }
        header.nav img { height:40px; width:auto; display:block; }
        nav { display:flex; gap:28px; font-size:15px; font-weight:500; }
        nav a { text-decoration:none; color:#d8e6e1; }
        nav a:hover { color:var(--mint); }
        .nav-right { display:flex; align-items:center; gap:14px; }
        .nav-right .tel { font-size:14px; color:#d8e6e1; text-decoration:none; }
        .lang { border:1px solid var(--mint); color:var(--mint); border-radius:999px; padding:6px 14px; font-size:13px; font-weight:600; text-decoration:none; }
        .lang:hover { background:var(--mint); color:var(--green); }

        .hero { position:relative; overflow:hidden; padding:96px 0 110px; background:radial-gradient(900px 500px at 85% 10%, rgba(106,226,174,.18), transparent 60%), linear-gradient(135deg,var(--green),var(--asphalt) 70%); }
        .hero::after { content:""; position:absolute; right:-60px; bottom:-80px; width:520px; height:520px; background:url('{{ asset('images/brand/shield.png') }}') no-repeat center/contain; opacity:.07; pointer-events:none; }
        .hero h1 { font-weight:800; font-size:clamp(48px,9vw,96px); letter-spacing:-.02em; }
        .hero h1 span { color:var(--mint); display:block; }
        .hero .lead { font-size:19px; max-width:600px; color:#d8e6e1; margin:24px 0 32px; }

        .trust { background:var(--green); padding:0; }
        .trust .grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(230px,1fr)); gap:0; }
        .trust .item { padding:28px 24px; border-left:1px solid rgba(255,255,255,.08); }
        .trust .item:first-child { border-left:0; }
        .trust h3 { font-size:18px; color:var(--mint); margin-bottom:6px; }
        .trust p { margin:0; font-size:14px; color:#c3d4ce; }

        section.block { padding:88px 0; }
        .on-light { background:var(--tint); color:var(--ink); }
        .on-green { background:var(--green); }
        .head { max-width:680px; margin-bottom:44px; }
        .head.center { margin-left:auto; margin-right:auto; text-align:center; }
        .head h2 { font-size:clamp(30px,5vw,46px); font-weight:800; }
        .head p { color:#c3d4ce; margin:16px 0 0; font-size:17px; }
        .on-light .head p { color:var(--gauge); }

        .cards { display:grid; grid-template-columns:repeat(auto-fit,minmax(300px,1fr)); gap:20px; }
        .svc { background:#fff; border-radius:16px; padding:28px; border:1px solid rgba(12,43,37,.08); box-shadow:0 6px 24px rgba(12,43,37,.06); transition:transform .2s, box-shadow .2s; }
        .svc:hover { transform:translateY(-4px); box-shadow:0 14px 34px rgba(12,43,37,.12); }
        .ico { width:56px; height:56px; border-radius:14px; background:var(--green); color:var(--mint); display:grid; place-items:center; margin-bottom:18px; }
        .svc h3 { font-size:21px; margin-bottom:8px; color:var(--green); }
        .svc p { margin:0; color:var(--gauge); font-size:15px; }

        .tabs { background:var(--asphalt); border:1px solid rgba(255,255,255,.1); border-radius:20px; overflow:hidden; }
        .tablist { display:flex; flex-wrap:wrap; gap:6px; padding:14px; background:rgba(255,255,255,.04); border-bottom:1px solid rgba(255,255,255,.08); }
        .tablist button { font:600 14px 'Inter',sans-serif; color:#c3d4ce; background:transparent; border:1px solid transparent; border-radius:999px; padding:9px 16px; cursor:pointer; }
        .tablist button[aria-selected="true"] { background:var(--mint); color:var(--green); }
        .tablist button:hover:not([aria-selected="true"]) { border-color:var(--mint); color:var(--mint); }
        .panel { display:none; padding:40px; grid-template-columns:1.2fr 1fr; gap:36px; align-items:center; }
        .panel.active { display:grid; }
        .panel h3 { font-size:30px; color:var(--mint); margin-bottom:12px; }
        .panel p { margin:0 0 22px; color:#d8e6e1; font-size:17px; }
        .panel h4 { margin:0 0 12px; font-size:13px; letter-spacing:.14em; text-transform:uppercase; color:#8fa39d; }
        .panel ul { list-style:none; margin:0; padding:0; display:grid; gap:10px; }
        .panel li { background:var(--green); border-radius:10px; padding:12px 16px 12px 44px; position:relative; font-size:15px; }
        .panel li::before { content:""; position:absolute; left:16px; top:50%; width:14px; height:8px; margin-top:-6px; border-left:2.5px solid var(--mint); border-bottom:2.5px solid var(--mint); transform:rotate(-45deg); }

        .steps { display:grid; grid-template-columns:repeat(auto-fit,minmax(260px,1fr)); gap:20px; counter-reset:s; }
        .step { background:var(--green); border-radius:16px; padding:30px; position:relative; }
        .step::before { counter-increment:s; content:counter(s); font:800 44px 'Rethink Sans',sans-serif; color:var(--mint); display:block; margin-bottom:10px; }
        .step h3 { font-size:21px; margin-bottom:8px; }
        .step p { margin:0; color:#c3d4ce; font-size:15px; }

        .faq { max-width:780px; margin:0 auto; }
        details { background:#fff; border-radius:12px; margin-bottom:12px; border:1px solid rgba(12,43,37,.1); }
        summary { cursor:pointer; list-style:none; padding:20px 56px 20px 22px; font:700 18px 'Rethink Sans',sans-serif; color:var(--green); position:relative; }
        summary::-webkit-details-marker { display:none; }
        summary::after { content:"+"; position:absolute; right:22px; top:50%; transform:translateY(-50%); font-size:26px; color:var(--mint-d); }
        details[open] summary::after { content:"−"; }
        details p { margin:0; padding:0 22px 22px; color:var(--gauge); }

        .final { text-align:center; padding:96px 0; background:radial-gradient(700px 360px at 50% 0%, rgba(106,226,174,.2), transparent 70%), linear-gradient(135deg,var(--green),var(--asphalt)); }
        .final h2 { font-size:clamp(34px,6vw,58px); font-weight:800; }
        .final p { max-width:560px; margin:18px auto 30px; color:#d8e6e1; font-size:18px; }

        footer { background:#0a121a; padding:44px 0 28px; font-size:14px; color:#8fa39d; }
        footer .cols { display:flex; flex-wrap:wrap; gap:32px; justify-content:space-between; align-items:flex-start; }
        footer img { height:44px; width:auto; }
        footer .tag { color:var(--mint); font-family:'Rethink Sans',sans-serif; font-weight:700; margin-top:10px; }
        footer a { text-decoration:none; color:#c3d4ce; }
        footer a:hover { color:var(--mint); }
        footer .links { display:grid; gap:8px; }
        footer .copy { border-top:1px solid rgba(255,255,255,.08); margin-top:32px; padding-top:20px; text-align:center; font-size:13px; }

        @media (max-width: 860px) {
            nav { display:none; }
            .nav-right .tel { display:none; }
            .panel.active { grid-template-columns:1fr; padding:26px; }
            .hero { padding:64px 0 80px; }
            section.block { padding:64px 0; }
            .trust .item { border-left:0; border-top:1px solid rgba(255,255,255,.08); }
            .trust .item:first-child { border-top:0; }
        }
    </style>
</head>
<body>
    <div class="promo"><div class="wrap">
        <span>{{ __('web.promo') }}</span>
        <a class="btn btn-sm" href="{{ $quoteUrl }}">{{ __('web.cta_quote_short') }}</a>
    </div></div>

    <header class="nav"><div class="wrap">
        <a href="{{ route('web.home') }}"><img src="{{ asset('images/brand/logo-white.png') }}" alt="Truckside Insurance Agency"></a>
        <nav>
            <a href="#top">{{ __('web.nav_home') }}</a>
            <a href="#services">{{ __('web.nav_services') }}</a>
            <a href="#how">{{ __('web.nav_how') }}</a>
            <a href="#faq">{{ __('web.nav_faq') }}</a>
        </nav>
        <div class="nav-right">
            @if($phone)<a class="tel" href="tel:{{ $tel }}">{{ $phone }}</a>@endif
            <a class="lang" href="{{ route('web.locale', $other) }}">{{ __('web.switch_to') }}</a>
        </div>
    </div></header>

    <section class="hero" id="top"><div class="wrap">
        <p class="kicker">{{ __('web.kicker') }}</p>
        <h1>{{ __('web.hero_1') }}<span>{{ __('web.hero_2') }}</span></h1>
        <p class="lead">{{ __('web.lead') }}</p>
        <a class="btn" href="{{ $quoteUrl }}">{{ __('web.cta_quote') }}</a>
    </div></section>

    <section class="trust"><div class="wrap grid">
        @foreach(__('web.trust') as $item)
            <div class="item"><h3>{{ $item['t'] }}</h3><p>{{ $item['d'] }}</p></div>
        @endforeach
    </div></section>

    <section class="block on-light" id="services"><div class="wrap">
        <div class="head center">
            <p class="kicker">{{ __('web.why_kicker') }}</p>
            <h2>{{ __('web.why_title') }}</h2>
            <p>{{ __('web.why_text') }}</p>
        </div>
        <div class="cards">
            @foreach(__('web.services') as $key => $s)
                <article class="svc">
                    <div class="ico">{!! $svg($key) !!}</div>
                    <h3>{{ $s[0] }}</h3>
                    <p>{{ $s[1] }}</p>
                </article>
            @endforeach
        </div>
    </div></section>

    <section class="block" id="coverage"><div class="wrap">
        <div class="head">
            <p class="kicker">{{ __('web.tabs_kicker') }}</p>
            <h2>{{ __('web.tabs_title') }}</h2>
            <p>{{ __('web.services_text') }}</p>
        </div>
        <div class="tabs">
            <div class="tablist" role="tablist">
                @foreach(__('web.services') as $key => $s)
                    <button type="button" role="tab" data-tab="{{ $key }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}">{{ $s[0] }}</button>
                @endforeach
            </div>
            @foreach(__('web.tabs') as $key => $t)
                <div class="panel {{ $loop->first ? 'active' : '' }}" role="tabpanel" data-panel="{{ $key }}">
                    <div>
                        <h3>{{ __('web.services')[$key][0] }}</h3>
                        <p>{{ $t[0] }}</p>
                        <a class="btn" href="{{ $quoteUrl }}">{{ __('web.tabs_quote') }}</a>
                    </div>
                    <div>
                        <h4>{{ __('web.tabs_included') }}</h4>
                        <ul>@foreach($t[1] as $li)<li>{{ $li }}</li>@endforeach</ul>
                    </div>
                </div>
            @endforeach
        </div>
    </div></section>

    <section class="block on-green" id="how"><div class="wrap">
        <div class="head center">
            <p class="kicker">{{ __('web.how_kicker') }}</p>
            <h2>{{ __('web.how_title') }}</h2>
        </div>
        <div class="steps">
            @foreach(__('web.how') as $s)
                <div class="step"><h3>{{ $s[0] }}</h3><p>{{ $s[1] }}</p></div>
            @endforeach
        </div>
    </div></section>

    <section class="block on-light" id="faq"><div class="wrap">
        <div class="head center">
            <p class="kicker">{{ __('web.faq_kicker') }}</p>
            <h2>{{ __('web.faq_title') }}</h2>
        </div>
        <div class="faq">
            @foreach(__('web.faq') as $q)
                <details @if($loop->first) open @endif><summary>{{ $q[0] }}</summary><p>{{ $q[1] }}</p></details>
            @endforeach
        </div>
    </div></section>

    <section class="final"><div class="wrap">
        <h2>{{ __('web.final_title') }}</h2>
        <p>{{ __('web.final_text') }}</p>
        <a class="btn" href="{{ $quoteUrl }}">{{ __('web.cta_quote') }}</a>
    </div></section>

    <footer><div class="wrap">
        <div class="cols">
            <div>
                <img src="{{ asset('images/brand/logo-white.png') }}" alt="Truckside Insurance Agency">
                <div class="tag">{{ __('web.footer_tag') }}</div>
            </div>
            <div class="links">
                <a href="#services">{{ __('web.nav_services') }}</a>
                <a href="#how">{{ __('web.nav_how') }}</a>
                <a href="#faq">{{ __('web.nav_faq') }}</a>
            </div>
            <div class="links">
                <a href="mailto:{{ $email }}">{{ $email }}</a>
                @if($phone)<a href="tel:{{ $tel }}">{{ $phone }}</a>@endif
                @if(config('truckside.agency_address'))<span>{{ config('truckside.agency_address') }}</span>@endif
            </div>
        </div>
        <div class="copy">© {{ date('Y') }} {{ config('truckside.agency_name') }}. {{ __('web.rights') }}</div>
    </div></footer>

    <script>
        document.querySelectorAll('[data-tab]').forEach(function (b) {
            b.addEventListener('click', function () {
                document.querySelectorAll('[data-tab]').forEach(function (x) { x.setAttribute('aria-selected', x === b ? 'true' : 'false'); });
                document.querySelectorAll('[data-panel]').forEach(function (p) { p.classList.toggle('active', p.dataset.panel === b.dataset.tab); });
            });
        });
    </script>
</body>
</html>
