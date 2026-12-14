@extends('site.layout')

@section('title', 'About Truckside | Trucking Insurance Advisors')
@section('active', 'about-us')

@section('content')
<section id="top" class="topo" style="position:relative;overflow:hidden;background:radial-gradient(60% 90% at 100% 20%,#1f6b55 0%,rgba(12,43,37,0) 60%),#0c2b25;color:#ffffff;padding:120px 24px 140px">
<div style="max-width:820px;margin:0 auto;text-align:center;display:flex;flex-direction:column;gap:22px;align-items:center">
<span class="eb" style="color:#6ae2ae">{!! st('about.about-truckside') !!}</span>
<h1 style="font-size:68px;line-height:1.05;letter-spacing:-.02em;font-weight:800">{!! st('about.insurance-built-around') !!} <span style="color:#6ae2ae">{!! st('about.you') !!}</span></h1>
<p style="margin:0;font-size:19px;line-height:1.6;color:#c9ddd7;max-width:600px">{!! st('about.clear-advice-smarter-coverage-and') !!}</p>
<div style="display:flex;gap:14px;flex-wrap:wrap;justify-content:center">
<a class="btn" href="#quote">{!! st('about.get-your-free-quote') !!}</a>
<a href="#approach" style="display:inline-flex;align-items:center;min-height:48px;padding:0 24px;border-radius:999px;border:1px solid #2c5a50;background:rgba(255,255,255,.04);color:#ffffff;font-weight:600;font-size:15px;text-decoration:none">{!! st('about.our-approach') !!}</a>
</div>
</div>
</section>

<section id="approach" style="padding:104px 0">
<div class="wrap" style="display:flex;flex-wrap:wrap;gap:64px;align-items:center">
<div style="flex:1 1 440px;display:flex;flex-direction:column;gap:20px">
<span class="eb">{!! st('about.more-than-insurance') !!}</span>
<h2 style="font-size:48px;line-height:1.08;letter-spacing:-.02em">{!! st('about.we-re-your-risk-strategy') !!}</h2>
<p style="margin:0;font-size:17px;line-height:1.65;color:#3d5a53">{!! st('about.at-truckside-insurance-group-we') !!}</p>
<p style="margin:0;font-size:15px;line-height:1.65;color:#3d5a53">{!! st('about.we-take-time-to-understand') !!}</p>
<div style="border-left:3px solid #6ae2ae;padding:4px 0 4px 18px;display:flex;flex-direction:column;gap:4px">
<strong style="font-size:17px">{!! st('about.most-people-don-t-need') !!}</strong>
<span style="font-size:15px;color:#4a6a62">{!! st('about.they-need-smarter-more-efficient') !!}</span>
</div>
</div>
<div style="flex:1 1 440px;position:relative;padding-bottom:40px">
<img src="/assets/site/images/about-strategy-partner.jpg" alt="Smiling Truckside advisor with a headset at her desk" style="display:block;width:100%;height:400px;object-fit:cover;object-position:62% 35%;border-radius:24px;box-shadow:0 24px 48px rgba(12,43,37,.15)">
<div style="position:absolute;right:-12px;bottom:0;background:#ffffff;border-radius:16px;box-shadow:0 20px 40px rgba(12,43,37,.16);padding:18px 22px;display:flex;gap:14px;align-items:center">
<span class="ck">✓</span><span style="display:flex;flex-direction:column"><strong style="font-family:'Rethink Sans',sans-serif;font-size:17px">{!! st('about.strategy-partner') !!}</strong><span style="font-size:13px;color:#4a6a62">{!! st('about.smarter-protection-clear-advice') !!}</span></span>
</div>
</div>
</div>
</section>

<section class="asphalt" style="background:#0c2b25;color:#ffffff;padding:104px 0">
<div class="wrap" style="display:flex;flex-direction:column;gap:48px">
<div style="display:flex;flex-wrap:wrap;gap:48px;justify-content:space-between;align-items:flex-end">
<div style="flex:1 1 440px;display:flex;flex-direction:column;gap:16px">
<span class="eb" style="color:#6ae2ae">{!! st('about.speed-clarity-results') !!}</span>
<h2 style="font-size:48px;line-height:1.08;letter-spacing:-.02em">{!! st('about.traditional-agencies-move-slowly-we') !!}</h2>
</div>
<p style="flex:1 1 400px;margin:0;font-size:17px;line-height:1.65;color:#c9ddd7">{!! st('about.our-process-combines-powerful-carrie') !!}</p>
</div>
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(380px,1fr));gap:16px">
<div style="display:flex;gap:14px;align-items:center;background:rgba(22,63,55,.85);border:1px solid #1f4a41;border-radius:16px;padding:20px 22px;font-weight:600;font-size:15px"><span class="ck">✓</span>{!! st('about.access-to-top-rated-insurance') !!}</div>
<div style="display:flex;gap:14px;align-items:center;background:rgba(22,63,55,.85);border:1px solid #1f4a41;border-radius:16px;padding:20px 22px;font-weight:600;font-size:15px"><span class="ck">✓</span>{!! st('about.multi-quote-comparison') !!}</div>
<div style="display:flex;gap:14px;align-items:center;background:rgba(22,63,55,.85);border:1px solid #1f4a41;border-radius:16px;padding:20px 22px;font-weight:600;font-size:15px"><span class="ck">✓</span>{!! st('about.licensed-advisors-with-deep-industry') !!}</div>
<div style="display:flex;gap:14px;align-items:center;background:rgba(22,63,55,.85);border:1px solid #1f4a41;border-radius:16px;padding:20px 22px;font-weight:600;font-size:15px"><span class="ck">✓</span>{!! st('about.a-fully-digital-experience-with') !!}</div>
</div>
<img src="/assets/site/images/about-virtual-meeting.jpg" alt="Truckside advisor on a video call with a trucker" style="display:block;width:100%;height:440px;object-fit:cover;object-position:center 45%;border-radius:24px;box-shadow:0 24px 48px rgba(0,0,0,.3)">
</div>
</section>

<section style="padding:104px 0">
<div class="wrap" style="display:flex;flex-direction:column;gap:48px">
<div style="text-align:center;display:flex;flex-direction:column;gap:16px;align-items:center">
<span class="eb">{!! st('about.specialized-where-it-matters') !!}</span>
<h2 style="font-size:48px;line-height:1.08;letter-spacing:-.02em;max-width:520px">{!! st('about.protection-for-every-part-of') !!}</h2>
<p style="margin:0;font-size:17px;color:#3d5a53;line-height:1.6">{!! st('about.from-your-first-rig-to') !!}</p>
</div>
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(420px,1fr));gap:24px">

<article style="background:#f4f8f6;border:1px solid #e3ece9;border-radius:20px;padding:32px;display:flex;flex-direction:column;gap:12px">
<span style="width:44px;height:44px;border-radius:12px;background:#e3f8ee;display:flex;align-items:center;justify-content:center"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#1d7a5c" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 7h11v9H3zM14 10h4l3 3v3h-7M7 19a2 2 0 1 0 0-.01M17 19a2 2 0 1 0 0-.01"></path></svg></span>
<h3 style="font-size:21px">{!! st('about.commercial-auto-trucking') !!}</h3>
<p style="margin:0;font-size:15px;line-height:1.6;color:#3d5a53">{!! st('about.protection-for-owner-operators-fleet') !!}</p>
</article>

<article style="background:#f4f8f6;border:1px solid #e3ece9;border-radius:20px;padding:32px;display:flex;flex-direction:column;gap:12px">
<span style="width:44px;height:44px;border-radius:12px;background:#e3f8ee;display:flex;align-items:center;justify-content:center"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#1d7a5c" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 11a3 3 0 1 0 0-6M8 11a3 3 0 1 0 0-6 3 3 0 0 0 0 6zM2 20c0-3 3-5 6-5s6 2 6 5M16 15c3 0 6 2 6 5"></path></svg></span>
<h3 style="font-size:21px">{!! st('about.business-insurance') !!}</h3>
<p style="margin:0;font-size:15px;line-height:1.6;color:#3d5a53">{!! st('about.coverage-structured-around-the-risks') !!}</p>
</article>

<article style="background:#f4f8f6;border:1px solid #e3ece9;border-radius:20px;padding:32px;display:flex;flex-direction:column;gap:12px">
<span style="width:44px;height:44px;border-radius:12px;background:#e3f8ee;display:flex;align-items:center;justify-content:center"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#1d7a5c" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 11l9-7 9 7M5 10v10h14V10M10 20v-6h4v6"></path></svg></span>
<h3 style="font-size:21px">{!! st('about.personal-auto-home') !!}</h3>
<p style="margin:0;font-size:15px;line-height:1.6;color:#3d5a53">{!! st('about.thoughtful-protection-for-your-vehic') !!}</p>
</article>

<article style="background:#f4f8f6;border:1px solid #e3ece9;border-radius:20px;padding:32px;display:flex;flex-direction:column;gap:12px">
<span style="width:44px;height:44px;border-radius:12px;background:#e3f8ee;display:flex;align-items:center;justify-content:center"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#1d7a5c" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20s-7-4.5-7-10a4 4 0 0 1 7-2.6A4 4 0 0 1 19 10c0 5.5-7 10-7 10z"></path></svg></span>
<h3 style="font-size:21px">{!! st('about.life-health') !!}</h3>
<p style="margin:0;font-size:15px;line-height:1.6;color:#3d5a53">{!! st('about.flexible-options-that-support-every') !!}</p>
</article>

</div>
</div>
</section>

<section class="carbon" style="background:#0c2b25;color:#ffffff;padding:104px 0">
<div class="wrap" style="display:flex;flex-wrap:wrap;gap:64px;align-items:center">
<div style="flex:1 1 440px;position:relative;padding-bottom:40px">
<img src="/assets/site/images/about-personal-advice.webp" alt="A Truckside advisor providing personalized insurance guidance" style="display:block;width:100%;height:420px;object-fit:cover;object-position:center 35%;border-radius:24px;box-shadow:0 24px 48px rgba(0,0,0,.3)">
<div style="position:absolute;right:-12px;bottom:0;background:rgba(255,255,255,.96);color:#0c2b25;border-radius:16px;box-shadow:0 20px 40px rgba(0,0,0,.3);padding:18px 22px;display:flex;gap:14px;align-items:center">
<span class="ck">✓</span><span style="display:flex;flex-direction:column"><strong style="font-family:'Rethink Sans',sans-serif;font-size:17px">{!! st('about.florida-texas') !!}</strong><span style="font-size:13px;color:#4a6a62">{!! st('about.licensed-service-personal-attention') !!}</span></span>
</div>
</div>
<div style="flex:1 1 440px;display:flex;flex-direction:column;gap:20px">
<span class="eb" style="color:#6ae2ae">{!! st('about.high-touch-service') !!}</span>
<h2 style="font-size:48px;line-height:1.08;letter-spacing:-.02em">{!! st('about.you-re-never-just-a') !!}</h2>
<p style="margin:0;font-size:17px;line-height:1.65;color:#c9ddd7">{!! st('about.our-advisors-serve-clients-in') !!}</p>
<div style="display:flex;flex-direction:column;gap:14px">
<span style="display:flex;gap:12px;align-items:center;font-size:15px"><span class="ck">✓</span>{!! st('about.real-advisors-who-understand-your') !!}</span>
<span style="display:flex;gap:12px;align-items:center;font-size:15px"><span class="ck">✓</span>{!! st('about.fast-responses-often-the-same') !!}</span>
<span style="display:flex;gap:12px;align-items:center;font-size:15px"><span class="ck">✓</span>{!! st('about.ongoing-support-not-just-renewal') !!}</span>
<span style="display:flex;gap:12px;align-items:center;font-size:15px"><span class="ck">✓</span>{!! st('about.claims-and-coi-guidance-when') !!}</span>
</div>
</div>
</div>
</section>

<section style="padding:104px 0">
<div class="wrap" style="display:flex;flex-wrap:wrap;gap:64px;align-items:flex-start">
<div style="flex:1 1 380px;display:flex;flex-direction:column;gap:18px">
<span class="eb">{!! st('about.the-truckside-standard') !!}</span>
<h2 style="font-size:48px;line-height:1.08;letter-spacing:-.02em">{!! st('about.what-you-can-expect-from') !!}</h2>
<p style="margin:0;font-size:17px;line-height:1.65;color:#3d5a53">{!! st('about.we-measure-success-by-how') !!}</p>
</div>
<ol style="flex:1 1 480px;list-style:none;margin:0;padding:0;display:flex;flex-direction:column">

<li style="display:flex;gap:20px;align-items:center;padding:22px 0;border-bottom:1px solid #e3ece9;font-size:16px;font-weight:600"><span style="font-family:'Rethink Sans',sans-serif;color:#1d7a5c;font-weight:800;font-size:15px;width:28px">01</span>{!! st('about.transparent-easy-to-understand-recom') !!}</li>

<li style="display:flex;gap:20px;align-items:center;padding:22px 0;border-bottom:1px solid #e3ece9;font-size:16px;font-weight:600"><span style="font-family:'Rethink Sans',sans-serif;color:#1d7a5c;font-weight:800;font-size:15px;width:28px">02</span>{!! st('about.coverage-structured-for-your-actual') !!}</li>

<li style="display:flex;gap:20px;align-items:center;padding:22px 0;border-bottom:1px solid #e3ece9;font-size:16px;font-weight:600"><span style="font-family:'Rethink Sans',sans-serif;color:#1d7a5c;font-weight:800;font-size:15px;width:28px">03</span>{!! st('about.fast-quotes-and-certificates-of') !!}</li>

<li style="display:flex;gap:20px;align-items:center;padding:22px 0;border-bottom:1px solid #e3ece9;font-size:16px;font-weight:600"><span style="font-family:'Rethink Sans',sans-serif;color:#1d7a5c;font-weight:800;font-size:15px;width:28px">04</span>{!! st('about.advice-tailored-to-your-budget') !!}</li>

<li style="display:flex;gap:20px;align-items:center;padding:22px 0;border-bottom:1px solid #e3ece9;font-size:16px;font-weight:600"><span style="font-family:'Rethink Sans',sans-serif;color:#1d7a5c;font-weight:800;font-size:15px;width:28px">05</span>{!! st('about.a-responsive-team-built-for') !!}</li>

</ol>
</div>
</section>

<section id="quote" class="metal" style="background:#0c2b25;padding:104px 24px">
<div style="position:relative;max-width:720px;margin:0 auto;text-align:center;display:flex;flex-direction:column;gap:18px;align-items:center">
<h2 style="font-size:48px;letter-spacing:-.02em;color:#ffffff">{!! st('about.ready-to-get-covered-the') !!}</h2>
<p style="margin:0;font-size:18px;line-height:1.6;color:#c9ddd7">{!! st('about.let-s-simplify-your-insurance') !!}</p>
<a class="btn" href="#quote">{!! st('about.get-your-free-quote') !!}</a>
</div>
</section>
@endsection

@push('scripts')
@if($whatsapp)<a href="https://wa.me/{{ $whatsapp }}" style="position:fixed;right:24px;bottom:24px;display:flex;align-items:center;gap:8px;background:#25d366;color:#ffffff;border-radius:999px;padding:12px 18px;font-weight:700;font-size:14px;text-decoration:none;box-shadow:0 8px 24px rgba(0,0,0,.25)"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" aria-hidden="true"><path d="M3 21l1.6-4.6A8.5 8.5 0 1 1 8 19.6z"></path></svg>WhatsApp</a>@endif
@endpush
