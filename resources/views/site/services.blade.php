@extends('site.layout')

@section('title', 'Commercial Truck Insurance Services | Truckside')
@section('active', 'services')

@section('content')
<section id="top" class="topo" style="position:relative;overflow:hidden;background:radial-gradient(55% 90% at 100% 10%,#1f6b55 0%,rgba(12,43,37,0) 60%),#0c2b25;color:#ffffff;padding:96px 0 112px">
<div class="wrap" style="display:flex;flex-wrap:wrap;gap:56px;align-items:center">
<div style="flex:1 1 500px;display:flex;flex-direction:column;gap:22px">
<span class="eb" style="color:#6ae2ae">{!! st('services.commercial-truck-insurance') !!}</span>
<h1 style="font-size:64px;line-height:1.04;letter-spacing:-.02em;font-weight:800">{!! st('services.reliable-protection-for') !!} <span class="grad">{!! st('services.trucking-companies') !!}</span></h1>
<p style="margin:0;font-size:18px;line-height:1.6;color:#c9ddd7;max-width:520px">{!! st('services.choosing-the-right-insurance-for') !!}</p>
<div style="display:flex;gap:14px;flex-wrap:wrap"><a class="btn" href="#quote">{!! st('services.get-your-free-quote') !!}</a><a class="ghost" href="#quote">{!! st('services.talk-with-our-team') !!}</a></div>
</div>
<div style="flex:1 1 420px;position:relative;padding-bottom:36px">
<img src="/assets/site/images/services-hero-truck.jpg" alt="Commercial truck traveling on a desert highway" style="display:block;width:100%;height:380px;object-fit:cover;object-position:center 70%;border-radius:24px;box-shadow:0 24px 48px rgba(0,0,0,.3)">
<div style="position:absolute;right:-12px;bottom:0;background:rgba(255,255,255,.96);color:#0c2b25;border-radius:16px;box-shadow:0 20px 40px rgba(0,0,0,.3);padding:18px 22px;display:flex;gap:14px;align-items:center;max-width:280px">
<span style="font-family:'Rethink Sans',sans-serif;font-size:34px;font-weight:800;color:#1d7a5c">35+</span><span style="font-size:13px;line-height:1.4;color:#3d5a53">{!! st('services.reputable-insurance-carriers-includi') !!}</span>
</div>
</div>
</div>
</section>

<section style="padding:104px 0">
<div class="wrap" style="display:flex;flex-wrap:wrap;gap:64px">
<div style="flex:1 1 380px;display:flex;flex-direction:column;gap:16px">
<span class="eb">{!! st('services.why-it-matters') !!}</span>
<h2 style="font-size:48px;line-height:1.08;letter-spacing:-.02em">{!! st('services.protection-that-keeps-your-business') !!}</h2>
</div>
<div style="flex:1 1 480px;display:flex;flex-direction:column;gap:18px;font-size:17px;line-height:1.65;color:#3d5a53">
<p style="margin:0">{!! st('services.running-a-trucking-business-comes') !!}</p>
<p style="margin:0">{!! st('services.the-right-policy-does-more') !!}</p>
<p style="margin:0">{!! st('services.whether-you-are-an-independent') !!}</p>
</div>
</div>
</section>

<section style="padding:104px 0;background:#f4f8f6">
<div class="wrap" style="display:flex;flex-direction:column;gap:48px">
<div style="text-align:center;display:flex;flex-direction:column;gap:16px;align-items:center">
<span class="eb">{!! st('services.core-coverage') !!}</span>
<h2 style="font-size:48px;line-height:1.08;letter-spacing:-.02em;max-width:620px">{!! st('services.what-commercial-truck-insurance-typi') !!}</h2>
<p style="margin:0;font-size:17px;color:#3d5a53">{!! st('services.straightforward-guidance-on-the-prot') !!}</p>
</div>
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(420px,1fr));gap:24px">

<article style="background:#ffffff;border:1px solid #e3ece9;border-radius:20px;padding:32px;display:flex;flex-direction:column;gap:14px">
<span class="ico"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#0c2b25" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3l8 3v6c0 4.5-3.4 8.2-8 9-4.6-.8-8-4.5-8-9V6zM12 8v4M12 16h.01"></path></svg></span>
<h3 style="font-size:21px">{!! st('services.liability-insurance') !!}</h3>
<p style="margin:0;font-size:15px;line-height:1.6;color:#3d5a53">{!! st('services.covers-bodily-injury-and-property') !!}</p>
</article>

<article style="background:#ffffff;border:1px solid #e3ece9;border-radius:20px;padding:32px;display:flex;flex-direction:column;gap:14px">
<span class="ico"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#0c2b25" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 7h11v9H3zM14 10h4l3 3v3h-7M7 19a2 2 0 1 0 0-.01M17 19a2 2 0 1 0 0-.01"></path></svg></span>
<h3 style="font-size:21px">{!! st('services.physical-damage-coverage') !!}</h3>
<p style="margin:0;font-size:15px;line-height:1.6;color:#3d5a53">{!! st('services.protects-your-trucks-and-trailers') !!}</p>
</article>

<article style="background:#ffffff;border:1px solid #e3ece9;border-radius:20px;padding:32px;display:flex;flex-direction:column;gap:14px">
<span class="ico"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#0c2b25" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 8l-9-5-9 5v8l9 5 9-5zM3 8l9 5 9-5M12 13v8"></path></svg></span>
<h3 style="font-size:21px">{!! st('services.cargo-insurance') !!}</h3>
<p style="margin:0;font-size:15px;line-height:1.6;color:#3d5a53">{!! st('services.covers-the-goods-you-transport') !!}</p>
</article>

<article style="background:#ffffff;border:1px solid #e3ece9;border-radius:20px;padding:32px;display:flex;flex-direction:column;gap:14px">
<span class="ico"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#0c2b25" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 3H6v18h12V7zM14 3v4h4M9 12h6M9 16h6"></path></svg></span>
<h3 style="font-size:21px">{!! st('services.certificate-of-insurance') !!}</h3>
<p style="margin:0;font-size:15px;line-height:1.6;color:#3d5a53">{!! st('services.fast-coi-support-for-the') !!}</p>
</article>

</div>
<div style="display:flex;flex-wrap:wrap;gap:12px 20px;align-items:center;justify-content:center;background:#0c2b25;border-radius:20px;padding:24px 28px">
<span style="color:#ffffff;font-weight:700;font-size:16px;font-family:'Rethink Sans',sans-serif">{!! st('services.additional-coverage-options') !!}</span>
<span style="border:1px solid #2c5a50;border-radius:999px;padding:8px 16px;color:#c9ddd7;font-size:13px;font-weight:600">{!! st('services.non-trucking-liability') !!}</span>
<span style="border:1px solid #2c5a50;border-radius:999px;padding:8px 16px;color:#c9ddd7;font-size:13px;font-weight:600">{!! st('services.trailer-interchange') !!}</span>
<span style="border:1px solid #2c5a50;border-radius:999px;padding:8px 16px;color:#c9ddd7;font-size:13px;font-weight:600">{!! st('services.uninsured-motorist') !!}</span>
</div>
</div>
</section>

<section class="asphalt" style="background:#0c2b25;color:#ffffff;padding:104px 0">
<div class="wrap" style="display:flex;flex-wrap:wrap;gap:64px;align-items:center">
<div style="flex:1 1 440px;position:relative;padding-bottom:28px">
<img src="/assets/site/images/services-carrier-access.jpg" alt="Trucker standing proudly in front of his car-hauler truck" style="display:block;width:100%;height:420px;object-fit:cover;object-position:55% center;border-radius:24px;box-shadow:0 24px 48px rgba(0,0,0,.3)">
<span style="position:absolute;left:24px;bottom:0;background:#0c2b25;border:1px solid #2c5a50;border-radius:12px;padding:12px 18px;font-size:14px;font-weight:600;color:#6ae2ae">{!! st('services.built-for-real-trucking-operations') !!}</span>
</div>
<div style="flex:1 1 440px;display:flex;flex-direction:column;gap:20px">
<span class="eb" style="color:#6ae2ae">{!! st('services.from-one-truck-to-entire') !!}</span>
<h2 style="font-size:48px;line-height:1.08;letter-spacing:-.02em">{!! st('services.carrier-access-and-expertise-that') !!}</h2>
<p style="margin:0;font-size:17px;line-height:1.65;color:#c9ddd7">{!! st('services.truckside-works-with-more-than') !!}</p>
<p style="margin:0;font-size:17px;line-height:1.65;color:#c9ddd7">{!! st('services.whether-you-operate-one-truck') !!}</p>
<a class="btn" href="#quote" style="align-self:flex-start">{!! st('services.get-your-free-quote') !!}</a>
</div>
</div>
</section>

<section style="padding:104px 0">
<div class="wrap" style="display:flex;flex-direction:column;gap:48px">
<div style="text-align:center;display:flex;flex-direction:column;gap:16px;align-items:center">
<span class="eb">{!! st('services.how-we-support-you') !!}</span>
<h2 style="font-size:48px;line-height:1.08;letter-spacing:-.02em;max-width:640px">{!! st('services.more-than-insurance-a-trusted') !!}</h2>
<p style="margin:0;font-size:17px;color:#3d5a53">{!! st('services.practical-support-before-during-and') !!}</p>
</div>
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:20px">

<article style="background:#f4f8f6;border:1px solid #e3ece9;border-radius:20px;padding:28px;display:flex;flex-direction:column;gap:12px">
<span class="ico"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#0c2b25" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 3H6v18h12V7zM14 3v4h4M9 13l2 2 4-4"></path></svg></span>
<h3 style="font-size:18px">{!! st('services.for-coi-brokers') !!}</h3>
<p style="margin:0;font-size:14px;line-height:1.6;color:#3d5a53">{!! st('services.fast-and-accurate-certificate-issuan') !!}</p>
</article>

<article style="background:#f4f8f6;border:1px solid #e3ece9;border-radius:20px;padding:28px;display:flex;flex-direction:column;gap:12px">
<span class="ico"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#0c2b25" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3l8 3v6c0 4.5-3.4 8.2-8 9-4.6-.8-8-4.5-8-9V6zM9 12l2 2 4-4"></path></svg></span>
<h3 style="font-size:18px">{!! st('services.for-coi-clients') !!}</h3>
<p style="margin:0;font-size:14px;line-height:1.6;color:#3d5a53">{!! st('services.professional-coverage-documentation-') !!}</p>
</article>

<article style="background:#f4f8f6;border:1px solid #e3ece9;border-radius:20px;padding:28px;display:flex;flex-direction:column;gap:12px">
<span class="ico"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#0c2b25" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18zM8 12l3 3 5-6"></path></svg></span>
<h3 style="font-size:18px">{!! st('services.claims-assistance') !!}</h3>
<p style="margin:0;font-size:14px;line-height:1.6;color:#3d5a53">{!! st('services.guidance-throughout-the-claims-proce') !!}</p>
</article>

<article style="background:#f4f8f6;border:1px solid #e3ece9;border-radius:20px;padding:28px;display:flex;flex-direction:column;gap:12px">
<span class="ico"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#0c2b25" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3v18M17 7H9.5a3 3 0 0 0 0 6h5a3 3 0 0 1 0 6H6"></path></svg></span>
<h3 style="font-size:18px">{!! st('services.flexible-down-payments') !!}</h3>
<p style="margin:0;font-size:14px;line-height:1.6;color:#3d5a53">{!! st('services.affordable-initial-payment-options-d') !!}</p>
</article>

</div>
</div>
</section>

<section style="padding:24px 0 104px">
<div class="wrap" style="display:flex;flex-wrap:wrap;gap:64px;align-items:center">
<div style="flex:1 1 460px;display:flex;flex-direction:column;gap:18px">
<span class="eb">{!! st('services.our-commitment-to-you') !!}</span>
<h2 style="font-size:48px;line-height:1.08;letter-spacing:-.02em">{!! st('services.advice-you-can-understand-protection') !!}</h2>
<p style="margin:0;font-size:17px;line-height:1.65;color:#3d5a53">{!! st('services.we-do-not-just-sell') !!}</p>
<p style="margin:0;font-size:17px;line-height:1.65;color:#3d5a53">{!! st('services.from-a-single-truck-to') !!}</p>
</div>
<figure class="carbon" style="flex:1 1 400px;margin:0;background:#0c2b25;color:#ffffff;border-radius:24px;padding:48px 40px;display:flex;flex-direction:column;gap:24px;overflow:hidden;box-shadow:0 24px 48px rgba(12,43,37,.2)">
<span aria-hidden="true" style="font-family:'Rethink Sans',sans-serif;font-size:72px;line-height:.6;color:#6ae2ae">“</span>
<blockquote style="margin:0;font-family:'Rethink Sans',sans-serif;font-size:30px;line-height:1.25;font-weight:700">{!! st('services.clear-explanations-honest-advice-pro') !!}</blockquote>
<span style="width:56px;height:4px;border-radius:2px;background:#6ae2ae"></span>
</figure>
</div>
</section>

<section id="quote" class="metal" style="background:#0c2b25;padding:104px 24px">
<div style="position:relative;max-width:760px;margin:0 auto;text-align:center;display:flex;flex-direction:column;gap:18px;align-items:center">
<h2 style="font-size:48px;line-height:1.1;letter-spacing:-.02em;color:#ffffff">{!! st('services.ready-to-protect-your-trucking') !!}</h2>
<p style="margin:0;font-size:18px;line-height:1.6;color:#c9ddd7">{!! st('services.get-a-free-no-obligation') !!}</p>
<div style="display:flex;gap:14px;flex-wrap:wrap;justify-content:center"><a class="btn" href="#quote">{!! st('services.get-your-free-quote') !!}</a><a class="ghost" href="#quote">{!! st('services.talk-with-our-team') !!}</a></div>
<p style="margin:0;font-size:14px;color:#9fc0b6">{!! st('services.prefer-to-speak-with-an') !!}</p>
</div>
</section>
@endsection

@push('scripts')
@if($whatsapp)<a href="https://wa.me/{{ $whatsapp }}" style="position:fixed;right:24px;bottom:24px;display:flex;align-items:center;gap:8px;background:#25d366;color:#ffffff;border-radius:999px;padding:12px 18px;font-weight:700;font-size:14px;text-decoration:none;box-shadow:0 8px 24px rgba(0,0,0,.25)"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" aria-hidden="true"><path d="M3 21l1.6-4.6A8.5 8.5 0 1 1 8 19.6z"></path></svg>WhatsApp</a>@endif
@endpush
