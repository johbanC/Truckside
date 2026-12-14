@extends('site.layout')

@section('title', 'Truck Services: USDOT, MC, BOC-3, UCR & Registration | Truckside')
@section('active', 'truck-services')

@section('content')
<section id="top" class="topo" style="position:relative;overflow:hidden;background:radial-gradient(55% 90% at 100% 10%,#1f6b55 0%,rgba(12,43,37,0) 60%),#0c2b25;color:#ffffff;padding:88px 0 104px">
<div class="wrap" style="display:flex;flex-wrap:wrap;gap:56px;align-items:center">
<div style="flex:1 1 520px;display:flex;flex-direction:column;gap:22px">
<span class="eb" style="color:#6ae2ae">{!! st('truck-services.truckside-truck-services') !!}</span>
<h1 style="font-size:64px;line-height:1.04;letter-spacing:-.02em;font-weight:800">{!! st('truck-services.much-more-than-insurance-for') !!} <span class="grad">{!! st('truck-services.your-truck') !!}</span></h1>
<p style="margin:0;font-size:17px;line-height:1.65;color:#c9ddd7;max-width:560px">{!! st('truck-services.we-help-you-protect-your') !!}</p>
<div style="display:flex;gap:14px;flex-wrap:wrap"><a class="btn" href="#consult">{!! st('truck-services.book-a-free-consultation') !!}</a><a class="ghost" href="#services">{!! st('truck-services.explore-services') !!}</a></div>
<div style="border-left:3px solid #6ae2ae;padding-left:16px;display:flex;flex-direction:column;gap:4px"><strong style="font-size:15px">{!! st('truck-services.free-15-minute-initial-consultation') !!}</strong><span style="font-size:14px;color:#9fc0b6">{!! st('truck-services.tell-us-where-your-business') !!}</span></div>
</div>
<div style="flex:1 1 400px;position:relative;padding-bottom:36px">
<img src="/assets/site/images/truck-services-hero.jpg" alt="Smiling truck driver in front of his blue tanker truck" style="display:block;width:100%;height:400px;object-fit:cover;object-position:60% 20%;border-radius:24px;box-shadow:0 24px 48px rgba(0,0,0,.3)">
<div style="position:absolute;left:24px;right:24px;bottom:0;background:rgba(12,43,37,.92);border:1px solid #2c5a50;border-radius:16px;padding:16px 20px;display:flex;gap:14px;align-items:center">
<span style="width:40px;height:40px;border-radius:10px;background:#6ae2ae;display:flex;align-items:center;justify-content:center;flex:none"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#0c2b25" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 7h11v9H3zM14 10h4l3 3v3h-7M7 19a2 2 0 1 0 0-.01M17 19a2 2 0 1 0 0-.01"></path></svg></span>
<span style="display:flex;flex-direction:column;gap:2px"><span class="eb" style="color:#6ae2ae;font-size:11px">{!! st('truck-services.complete-support-for-truckers') !!}</span><strong style="font-size:15px">{!! st('truck-services.insurance-registration-business-supp') !!}</strong></span>
</div>
</div>
</div>
</section>

<section id="services" style="padding:104px 0;background:#f4f8f6">
<div class="wrap" style="display:flex;flex-direction:column;gap:48px">
<div style="text-align:center;display:flex;flex-direction:column;gap:16px;align-items:center">
<span class="eb">{!! st('truck-services.one-trusted-point-of-contact') !!}</span>
<h2 style="font-size:48px;line-height:1.08;letter-spacing:-.02em">{!! st('truck-services.services-to-keep-your-business') !!}</h2>
<p style="margin:0;font-size:17px;color:#3d5a53;max-width:620px;line-height:1.6">{!! st('truck-services.clear-guidance-organized-next-steps') !!}</p>
</div>
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(460px,1fr));gap:24px">

<article style="position:relative;background:#ffffff;border:1px solid #e3ece9;border-radius:20px;padding:32px;display:flex;flex-direction:column;gap:14px">

<span style="width:48px;height:48px;border-radius:12px;background:#0c2b25;display:flex;align-items:center;justify-content:center"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#6ae2ae" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-6h6v6M9 10h.01M15 10h.01"></path></svg></span>
<h3 style="font-size:21px">{!! st('truck-services.llc-formation') !!}</h3>
<p style="margin:0;font-size:15px;line-height:1.6;color:#3d5a53">{!! st('truck-services.guidance-to-legally-establish-your') !!}</p>
<ul style="margin:0;padding:0;list-style:none;display:flex;flex-direction:column;gap:8px;flex-grow:1">
<li style="display:flex;gap:10px;align-items:center;font-size:14px;color:#3d5a53"><span style="color:#1d7a5c;font-weight:800">✓</span>{!! st('truck-services.llc-registration') !!}</li><li style="display:flex;gap:10px;align-items:center;font-size:14px;color:#3d5a53"><span style="color:#1d7a5c;font-weight:800">✓</span>{!! st('truck-services.ein-application-guidance') !!}</li><li style="display:flex;gap:10px;align-items:center;font-size:14px;color:#3d5a53"><span style="color:#1d7a5c;font-weight:800">✓</span>{!! st('truck-services.basic-business-information') !!}</li><li style="display:flex;gap:10px;align-items:center;font-size:14px;color:#3d5a53"><span style="color:#1d7a5c;font-weight:800">✓</span>{!! st('truck-services.specialized-provider-coordination') !!}</li>
</ul>
<div style="display:flex;flex-wrap:wrap;gap:8px 20px;align-items:center;justify-content:space-between;border-top:1px solid #e3ece9;padding-top:16px">
<a href="#consult" style="font-weight:700;font-size:14px;text-decoration:none;color:#0c2b25">{!! st('truck-services.i-need-to-form-my') !!}</a>
<span style="display:flex;gap:14px;flex-wrap:wrap"></span>
</div>
</article>

<article style="position:relative;background:#ffffff;border:1px solid #e3ece9;border-radius:20px;padding:32px;display:flex;flex-direction:column;gap:14px">

<span style="width:48px;height:48px;border-radius:12px;background:#0c2b25;display:flex;align-items:center;justify-content:center"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#6ae2ae" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18zM3 12h18M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18"></path></svg></span>
<h3 style="font-size:21px">{!! st('truck-services.usdot-number') !!}</h3>
<p style="margin:0;font-size:15px;line-height:1.6;color:#3d5a53">{!! st('truck-services.we-help-determine-whether-your') !!}</p>
<ul style="margin:0;padding:0;list-style:none;display:flex;flex-direction:column;gap:8px;flex-grow:1">
<li style="display:flex;gap:10px;align-items:center;font-size:14px;color:#3d5a53"><span style="color:#1d7a5c;font-weight:800">✓</span>{!! st('truck-services.new-applications') !!}</li><li style="display:flex;gap:10px;align-items:center;font-size:14px;color:#3d5a53"><span style="color:#1d7a5c;font-weight:800">✓</span>{!! st('truck-services.information-review') !!}</li><li style="display:flex;gap:10px;align-items:center;font-size:14px;color:#3d5a53"><span style="color:#1d7a5c;font-weight:800">✓</span>{!! st('truck-services.company-data-updates') !!}</li><li style="display:flex;gap:10px;align-items:center;font-size:14px;color:#3d5a53"><span style="color:#1d7a5c;font-weight:800">✓</span>{!! st('truck-services.guidance-for-new-operations') !!}</li>
</ul>
<div style="display:flex;flex-wrap:wrap;gap:8px 20px;align-items:center;justify-content:space-between;border-top:1px solid #e3ece9;padding-top:16px">
<a href="#consult" style="font-weight:700;font-size:14px;text-decoration:none;color:#0c2b25">{!! st('truck-services.i-need-my-usdot') !!}</a>
<span style="display:flex;gap:14px;flex-wrap:wrap"><a href="#services" style="font-size:12px;color:#4a6a62">{!! st('truck-services.official-fmcsa-guidance') !!}</a></span>
</div>
</article>

<article style="position:relative;background:#ffffff;border:1px solid #e3ece9;border-radius:20px;padding:32px;display:flex;flex-direction:column;gap:14px">

<span style="width:48px;height:48px;border-radius:12px;background:#0c2b25;display:flex;align-items:center;justify-content:center"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#6ae2ae" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 3v18h18M7 15l4-4 3 3 5-6"></path></svg></span>
<h3 style="font-size:21px">{!! st('truck-services.mc-number-operating-authority') !!}</h3>
<p style="margin:0;font-size:15px;line-height:1.6;color:#3d5a53">{!! st('truck-services.support-for-new-companies-that') !!}</p>
<ul style="margin:0;padding:0;list-style:none;display:flex;flex-direction:column;gap:8px;flex-grow:1">
<li style="display:flex;gap:10px;align-items:center;font-size:14px;color:#3d5a53"><span style="color:#1d7a5c;font-weight:800">✓</span>{!! st('truck-services.initial-operation-review') !!}</li><li style="display:flex;gap:10px;align-items:center;font-size:14px;color:#3d5a53"><span style="color:#1d7a5c;font-weight:800">✓</span>{!! st('truck-services.operating-authority-application') !!}</li><li style="display:flex;gap:10px;align-items:center;font-size:14px;color:#3d5a53"><span style="color:#1d7a5c;font-weight:800">✓</span>{!! st('truck-services.pending-requirement-follow-up') !!}</li><li style="display:flex;gap:10px;align-items:center;font-size:14px;color:#3d5a53"><span style="color:#1d7a5c;font-weight:800">✓</span>{!! st('truck-services.insurance-filing-coordination') !!}</li><li style="display:flex;gap:10px;align-items:center;font-size:14px;color:#3d5a53"><span style="color:#1d7a5c;font-weight:800">✓</span>{!! st('truck-services.authority-activation-guidance') !!}</li>
</ul>
<div style="display:flex;flex-wrap:wrap;gap:8px 20px;align-items:center;justify-content:space-between;border-top:1px solid #e3ece9;padding-top:16px">
<a href="#consult" style="font-weight:700;font-size:14px;text-decoration:none;color:#0c2b25">{!! st('truck-services.check-if-i-need-an') !!}</a>
<span style="display:flex;gap:14px;flex-wrap:wrap"></span>
</div>
</article>

<article style="position:relative;background:#ffffff;border:1px solid #e3ece9;border-radius:20px;padding:32px;display:flex;flex-direction:column;gap:14px">

<span style="width:48px;height:48px;border-radius:12px;background:#0c2b25;display:flex;align-items:center;justify-content:center"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#6ae2ae" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 3H6v18h12V7zM14 3v4h4M9 12h6M9 16h6"></path></svg></span>
<h3 style="font-size:21px">{!! st('truck-services.boc-3') !!}</h3>
<p style="margin:0;font-size:15px;line-height:1.6;color:#3d5a53">{!! st('truck-services.we-connect-you-with-an') !!}</p>
<ul style="margin:0;padding:0;list-style:none;display:flex;flex-direction:column;gap:8px;flex-grow:1">
<li style="display:flex;gap:10px;align-items:center;font-size:14px;color:#3d5a53"><span style="color:#1d7a5c;font-weight:800">✓</span>{!! st('truck-services.requirement-guidance') !!}</li><li style="display:flex;gap:10px;align-items:center;font-size:14px;color:#3d5a53"><span style="color:#1d7a5c;font-weight:800">✓</span>{!! st('truck-services.authorized-process-agent-connection') !!}</li><li style="display:flex;gap:10px;align-items:center;font-size:14px;color:#3d5a53"><span style="color:#1d7a5c;font-weight:800">✓</span>{!! st('truck-services.filing-follow-up') !!}</li><li style="display:flex;gap:10px;align-items:center;font-size:14px;color:#3d5a53"><span style="color:#1d7a5c;font-weight:800">✓</span>{!! st('truck-services.authority-status-verification') !!}</li>
</ul>
<div style="display:flex;flex-wrap:wrap;gap:8px 20px;align-items:center;justify-content:space-between;border-top:1px solid #e3ece9;padding-top:16px">
<a href="#consult" style="font-weight:700;font-size:14px;text-decoration:none;color:#0c2b25">{!! st('truck-services.get-boc-3-assistance') !!}</a>
<span style="display:flex;gap:14px;flex-wrap:wrap"></span>
</div>
</article>

<article style="position:relative;background:#ffffff;border:1px solid #e3ece9;border-radius:20px;padding:32px;display:flex;flex-direction:column;gap:14px">

<span style="width:48px;height:48px;border-radius:12px;background:#0c2b25;display:flex;align-items:center;justify-content:center"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#6ae2ae" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 4h16v16H4zM4 9h16M9 4v5"></path></svg></span>
<h3 style="font-size:21px">{!! st('truck-services.ucr-registration') !!}</h3>
<p style="margin:0;font-size:15px;line-height:1.6;color:#3d5a53">{!! st('truck-services.we-help-determine-whether-your-2') !!}</p>
<ul style="margin:0;padding:0;list-style:none;display:flex;flex-direction:column;gap:8px;flex-grow:1">
<li style="display:flex;gap:10px;align-items:center;font-size:14px;color:#3d5a53"><span style="color:#1d7a5c;font-weight:800">✓</span>{!! st('truck-services.initial-registration') !!}</li><li style="display:flex;gap:10px;align-items:center;font-size:14px;color:#3d5a53"><span style="color:#1d7a5c;font-weight:800">✓</span>{!! st('truck-services.annual-renewal') !!}</li><li style="display:flex;gap:10px;align-items:center;font-size:14px;color:#3d5a53"><span style="color:#1d7a5c;font-weight:800">✓</span>{!! st('truck-services.information-verification') !!}</li><li style="display:flex;gap:10px;align-items:center;font-size:14px;color:#3d5a53"><span style="color:#1d7a5c;font-weight:800">✓</span>{!! st('truck-services.guidance-by-fleet-size') !!}</li>
</ul>
<div style="display:flex;flex-wrap:wrap;gap:8px 20px;align-items:center;justify-content:space-between;border-top:1px solid #e3ece9;padding-top:16px">
<a href="#consult" style="font-weight:700;font-size:14px;text-decoration:none;color:#0c2b25">{!! st('truck-services.register-or-renew-ucr') !!}</a>
<span style="display:flex;gap:14px;flex-wrap:wrap"><a href="#services" style="font-size:12px;color:#4a6a62">{!! st('truck-services.official-ucr-website') !!}</a></span>
</div>
</article>

<article style="position:relative;background:#ffffff;border:1px solid #e3ece9;border-radius:20px;padding:32px;display:flex;flex-direction:column;gap:14px">

<span style="width:48px;height:48px;border-radius:12px;background:#0c2b25;display:flex;align-items:center;justify-content:center"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#6ae2ae" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12a9 9 0 1 1-3-6.7M21 4v5h-5"></path></svg></span>
<h3 style="font-size:21px">{!! st('truck-services.motus-fmcsa-updates') !!}</h3>
<p style="margin:0;font-size:15px;line-height:1.6;color:#3d5a53">{!! st('truck-services.help-organizing-and-updating-your') !!}</p>
<ul style="margin:0;padding:0;list-style:none;display:flex;flex-direction:column;gap:8px;flex-grow:1">
<li style="display:flex;gap:10px;align-items:center;font-size:14px;color:#3d5a53"><span style="color:#1d7a5c;font-weight:800">✓</span>{!! st('truck-services.account-setup') !!}</li><li style="display:flex;gap:10px;align-items:center;font-size:14px;color:#3d5a53"><span style="color:#1d7a5c;font-weight:800">✓</span>{!! st('truck-services.claim-an-existing-usdot') !!}</li><li style="display:flex;gap:10px;align-items:center;font-size:14px;color:#3d5a53"><span style="color:#1d7a5c;font-weight:800">✓</span>{!! st('truck-services.business-information-updates') !!}</li><li style="display:flex;gap:10px;align-items:center;font-size:14px;color:#3d5a53"><span style="color:#1d7a5c;font-weight:800">✓</span>{!! st('truck-services.vehicle-and-driver-review') !!}</li><li style="display:flex;gap:10px;align-items:center;font-size:14px;color:#3d5a53"><span style="color:#1d7a5c;font-weight:800">✓</span>{!! st('truck-services.biennial-updates') !!}</li><li style="display:flex;gap:10px;align-items:center;font-size:14px;color:#3d5a53"><span style="color:#1d7a5c;font-weight:800">✓</span>{!! st('truck-services.reactivation-and-registration-change') !!}</li>
</ul>
<div style="display:flex;flex-wrap:wrap;gap:8px 20px;align-items:center;justify-content:space-between;border-top:1px solid #e3ece9;padding-top:16px">
<a href="#consult" style="font-weight:700;font-size:14px;text-decoration:none;color:#0c2b25">{!! st('truck-services.i-need-help-with-motus') !!}</a>
<span style="display:flex;gap:14px;flex-wrap:wrap"><a href="#services" style="font-size:12px;color:#4a6a62">{!! st('truck-services.fmcsa-motus-information') !!}</a><a href="#services" style="font-size:12px;color:#4a6a62">{!! st('truck-services.current-fmcsa-notice') !!}</a></span>
</div>
</article>

<article style="position:relative;background:#ffffff;border:1px solid #e3ece9;border-radius:20px;padding:32px;display:flex;flex-direction:column;gap:14px">

<span style="width:48px;height:48px;border-radius:12px;background:#0c2b25;display:flex;align-items:center;justify-content:center"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#6ae2ae" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 8h18v8H3zM7 12h.01M17 12h.01M10 12h4"></path></svg></span>
<h3 style="font-size:21px">{!! st('truck-services.vehicle-registration-plates') !!}</h3>
<p style="margin:0;font-size:15px;line-height:1.6;color:#3d5a53">{!! st('truck-services.we-coordinate-support-for-commercial') !!}</p>
<ul style="margin:0;padding:0;list-style:none;display:flex;flex-direction:column;gap:8px;flex-grow:1">
<li style="display:flex;gap:10px;align-items:center;font-size:14px;color:#3d5a53"><span style="color:#1d7a5c;font-weight:800">✓</span>{!! st('truck-services.commercial-vehicle-registration') !!}</li><li style="display:flex;gap:10px;align-items:center;font-size:14px;color:#3d5a53"><span style="color:#1d7a5c;font-weight:800">✓</span>{!! st('truck-services.plates-and-tags') !!}</li><li style="display:flex;gap:10px;align-items:center;font-size:14px;color:#3d5a53"><span style="color:#1d7a5c;font-weight:800">✓</span>{!! st('truck-services.title-transfers') !!}</li><li style="display:flex;gap:10px;align-items:center;font-size:14px;color:#3d5a53"><span style="color:#1d7a5c;font-weight:800">✓</span>{!! st('truck-services.document-review') !!}</li><li style="display:flex;gap:10px;align-items:center;font-size:14px;color:#3d5a53"><span style="color:#1d7a5c;font-weight:800">✓</span>{!! st('truck-services.required-policy-coordination') !!}</li><li style="display:flex;gap:10px;align-items:center;font-size:14px;color:#3d5a53"><span style="color:#1d7a5c;font-weight:800">✓</span>{!! st('truck-services.connection-with-qualified-local-prov') !!}</li>
</ul>
<div style="display:flex;flex-wrap:wrap;gap:8px 20px;align-items:center;justify-content:space-between;border-top:1px solid #e3ece9;padding-top:16px">
<a href="#consult" style="font-weight:700;font-size:14px;text-decoration:none;color:#0c2b25">{!! st('truck-services.register-my-vehicle') !!}</a>
<span style="display:flex;gap:14px;flex-wrap:wrap"></span>
</div>
</article>

<article style="position:relative;background:#ffffff;border:1px solid #e3ece9;border-radius:20px;padding:32px;display:flex;flex-direction:column;gap:14px">
<span style="position:absolute;top:24px;right:24px;background:#e3f8ee;color:#1d7a5c;border-radius:999px;padding:5px 12px;font-size:11px;font-weight:700;letter-spacing:.08em">{!! st('truck-services.coming-soon') !!}</span>
<span style="width:48px;height:48px;border-radius:12px;background:#0c2b25;display:flex;align-items:center;justify-content:center"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#6ae2ae" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 7a3 3 0 1 0 6 0 3 3 0 0 0-6 0zM17 10v4H4M4 14v4h4"></path></svg></span>
<h3 style="font-size:21px">{!! st('truck-services.trailer-hitches-towing-equipment') !!}</h3>
<p style="margin:0;font-size:15px;line-height:1.6;color:#3d5a53">{!! st('truck-services.connections-for-pickup-and-truck') !!}</p>
<ul style="margin:0;padding:0;list-style:none;display:flex;flex-direction:column;gap:8px;flex-grow:1">
<li style="display:flex;gap:10px;align-items:center;font-size:14px;color:#3d5a53"><span style="color:#1d7a5c;font-weight:800">✓</span>{!! st('truck-services.trailer-hitches') !!}</li><li style="display:flex;gap:10px;align-items:center;font-size:14px;color:#3d5a53"><span style="color:#1d7a5c;font-weight:800">✓</span>{!! st('truck-services.ball-mounts-and-accessories') !!}</li><li style="display:flex;gap:10px;align-items:center;font-size:14px;color:#3d5a53"><span style="color:#1d7a5c;font-weight:800">✓</span>{!! st('truck-services.equipment-installation') !!}</li><li style="display:flex;gap:10px;align-items:center;font-size:14px;color:#3d5a53"><span style="color:#1d7a5c;font-weight:800">✓</span>{!! st('truck-services.trailer-rentals-when-available') !!}</li><li style="display:flex;gap:10px;align-items:center;font-size:14px;color:#3d5a53"><span style="color:#1d7a5c;font-weight:800">✓</span>{!! st('truck-services.verified-local-providers') !!}</li>
</ul>
<div style="display:flex;flex-wrap:wrap;gap:8px 20px;align-items:center;justify-content:space-between;border-top:1px solid #e3ece9;padding-top:16px">
<a href="#consult" style="font-weight:700;font-size:14px;text-decoration:none;color:#0c2b25">{!! st('truck-services.request-a-provider') !!}</a>
<span style="display:flex;gap:14px;flex-wrap:wrap"></span>
</div>
</article>

</div>
</div>
</section>

<section class="asphalt" style="background:#0c2b25;color:#ffffff;padding:104px 0">
<div class="wrap" style="display:flex;flex-wrap:wrap;gap:56px;align-items:center">
<div style="flex:1 1 380px;display:flex;flex-direction:column;gap:18px">
<span class="eb" style="color:#6ae2ae">{!! st('truck-services.built-for-new-ventures') !!}</span>
<h2 style="font-size:48px;line-height:1.08;letter-spacing:-.02em">{!! st('truck-services.starting-a-trucking-company') !!}</h2>
<p style="margin:0;font-size:17px;line-height:1.65;color:#c9ddd7">{!! st('truck-services.the-order-matters-we-help') !!}</p>
<a class="btn" href="#consult" style="align-self:flex-start">{!! st('truck-services.i-am-starting-a-new') !!}</a>
</div>
<ol style="flex:1 1 560px;margin:0;padding:0;list-style:none;display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px">

<li style="display:flex;gap:14px;align-items:center;background:rgba(22,63,55,.85);border:1px solid #1f4a41;border-radius:14px;padding:16px 18px;font-size:15px;font-weight:600;min-height:72px;box-sizing:border-box"><span style="width:30px;height:30px;border-radius:999px;background:#6ae2ae;color:#0c2b25;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:14px;flex:none">1</span>{!! st('truck-services.form-the-company') !!}</li>

<li style="display:flex;gap:14px;align-items:center;background:rgba(22,63,55,.85);border:1px solid #1f4a41;border-radius:14px;padding:16px 18px;font-size:15px;font-weight:600;min-height:72px;box-sizing:border-box"><span style="width:30px;height:30px;border-radius:999px;background:#6ae2ae;color:#0c2b25;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:14px;flex:none">2</span>{!! st('truck-services.obtain-the-ein') !!}</li>

<li style="display:flex;gap:14px;align-items:center;background:rgba(22,63,55,.85);border:1px solid #1f4a41;border-radius:14px;padding:16px 18px;font-size:15px;font-weight:600;min-height:72px;box-sizing:border-box"><span style="width:30px;height:30px;border-radius:999px;background:#6ae2ae;color:#0c2b25;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:14px;flex:none">3</span>{!! st('truck-services.apply-for-usdot-and-when') !!}</li>

<li style="display:flex;gap:14px;align-items:center;background:rgba(22,63,55,.85);border:1px solid #1f4a41;border-radius:14px;padding:16px 18px;font-size:15px;font-weight:600;min-height:72px;box-sizing:border-box"><span style="width:30px;height:30px;border-radius:999px;background:#6ae2ae;color:#0c2b25;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:14px;flex:none">4</span>{!! st('truck-services.complete-boc-3-and-ucr') !!}</li>

<li style="display:flex;gap:14px;align-items:center;background:rgba(22,63,55,.85);border:1px solid #1f4a41;border-radius:14px;padding:16px 18px;font-size:15px;font-weight:600;min-height:72px;box-sizing:border-box"><span style="width:30px;height:30px;border-radius:999px;background:#6ae2ae;color:#0c2b25;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:14px;flex:none">5</span>{!! st('truck-services.secure-commercial-insurance') !!}</li>

<li style="display:flex;gap:14px;align-items:center;background:rgba(22,63,55,.85);border:1px solid #1f4a41;border-radius:14px;padding:16px 18px;font-size:15px;font-weight:600;min-height:72px;box-sizing:border-box"><span style="width:30px;height:30px;border-radius:999px;background:#6ae2ae;color:#0c2b25;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:14px;flex:none">6</span>{!! st('truck-services.register-vehicles-and-obtain-plates') !!}</li>

<li style="display:flex;gap:14px;align-items:center;background:rgba(22,63,55,.85);border:1px solid #1f4a41;border-radius:14px;padding:16px 18px;font-size:15px;font-weight:600;min-height:72px;box-sizing:border-box"><span style="width:30px;height:30px;border-radius:999px;background:#6ae2ae;color:#0c2b25;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:14px;flex:none">7</span>{!! st('truck-services.keep-information-current-in-motus') !!}</li>

<li style="display:flex;gap:14px;align-items:center;background:rgba(22,63,55,.85);border:1px solid #1f4a41;border-radius:14px;padding:16px 18px;font-size:15px;font-weight:600;min-height:72px;box-sizing:border-box"><span style="width:30px;height:30px;border-radius:999px;background:#6ae2ae;color:#0c2b25;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:14px;flex:none">8</span>{!! st('truck-services.begin-operating-with-greater-confide') !!}</li>

</ol>
</div>
</section>

<section style="padding:104px 0">
<div class="wrap" style="display:flex;flex-wrap:wrap;gap:56px;align-items:flex-start">
<div style="flex:1 1 560px;display:flex;flex-direction:column;gap:20px">
<span class="eb">{!! st('truck-services.the-truckside-difference') !!}</span>
<h2 style="font-size:48px;line-height:1.08;letter-spacing:-.02em">{!! st('truck-services.if-your-policy-is-with') !!}</h2>
<p style="margin:0;font-size:17px;line-height:1.65;color:#3d5a53">{!! st('truck-services.our-work-does-not-end') !!}</p>
<div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px">
<span style="display:flex;gap:12px;align-items:center;background:#f4f8f6;border:1px solid #e3ece9;border-radius:12px;padding:14px 16px;font-size:14px;font-weight:600"><span style="color:#1d7a5c;font-weight:800">✓</span>{!! st('truck-services.priority-attention') !!}</span><span style="display:flex;gap:12px;align-items:center;background:#f4f8f6;border:1px solid #e3ece9;border-radius:12px;padding:14px 16px;font-size:14px;font-weight:600"><span style="color:#1d7a5c;font-weight:800">✓</span>{!! st('truck-services.initial-document-review') !!}</span><span style="display:flex;gap:12px;align-items:center;background:#f4f8f6;border:1px solid #e3ece9;border-radius:12px;padding:14px 16px;font-size:14px;font-weight:600"><span style="color:#1d7a5c;font-weight:800">✓</span>{!! st('truck-services.insurance-and-vehicle-registration-c') !!}</span><span style="display:flex;gap:12px;align-items:center;background:#f4f8f6;border:1px solid #e3ece9;border-radius:12px;padding:14px 16px;font-size:14px;font-weight:600"><span style="color:#1d7a5c;font-weight:800">✓</span>{!! st('truck-services.important-renewal-reminders') !!}</span><span style="display:flex;gap:12px;align-items:center;background:#f4f8f6;border:1px solid #e3ece9;border-radius:12px;padding:14px 16px;font-size:14px;font-weight:600"><span style="color:#1d7a5c;font-weight:800">✓</span>{!! st('truck-services.specialized-provider-referrals') !!}</span><span style="display:flex;gap:12px;align-items:center;background:#f4f8f6;border:1px solid #e3ece9;border-radius:12px;padding:14px 16px;font-size:14px;font-weight:600"><span style="color:#1d7a5c;font-weight:800">✓</span>{!! st('truck-services.bilingual-assistance') !!}</span>
</div>
</div>
<div style="flex:1 1 340px;background:#f4f8f6;border:1px solid #e3ece9;border-radius:20px;padding:32px;display:flex;flex-direction:column;gap:14px">
<span style="width:48px;height:48px;border-radius:12px;background:#6ae2ae;display:flex;align-items:center;justify-content:center"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#0c2b25" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3l8 3v6c0 4.5-3.4 8.2-8 9-4.6-.8-8-4.5-8-9V6zM9 12l2 2 4-4"></path></svg></span>
<h3 style="font-size:22px">{!! st('truck-services.transparency-from-the-start') !!}</h3>
<p style="margin:0;font-size:15px;line-height:1.6;color:#3d5a53">{!! st('truck-services.some-services-may-involve-government') !!}</p>
</div>
</div>
</section>

<section id="consult" style="padding:104px 0;background:#f4f8f6">
<div class="wrap" style="display:flex;flex-wrap:wrap;gap:56px;align-items:flex-start">
<div style="flex:1 1 360px;display:flex;flex-direction:column;gap:18px">
<span class="eb">{!! st('truck-services.free-consultation') !!}</span>
<h2 style="font-size:48px;line-height:1.08;letter-spacing:-.02em">{!! st('truck-services.not-sure-where-to-start') !!}</h2>
<p style="margin:0;font-size:17px;line-height:1.65;color:#3d5a53">{!! st('truck-services.request-a-free-15-minute') !!}</p>
<div class="carbon-card" style="background:#0c2b25;color:#ffffff;border-radius:20px;padding:28px;display:flex;flex-direction:column;gap:8px">
<span class="grad" style="font-family:'Rethink Sans',sans-serif;font-size:40px;font-weight:800">{!! st('truck-services.15-min') !!}</span>
<span style="font-size:15px;color:#c9ddd7;line-height:1.5">{!! st('truck-services.tell-us-where-your-business') !!}</span>
</div>
</div>
<form method="POST" action="/leads/consult" style="flex:1 1 600px;background:#ffffff;border:1px solid #e3ece9;border-radius:24px;padding:36px;display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:18px 20px;box-shadow:0 24px 48px rgba(12,43,37,.08)">
@csrf
<input type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true" style="position:absolute;left:-9999px">
<input type="hidden" name="type" value="Truck services consultation">
<label class="fld">{!! st('truck-services.full-name') !!}<input name="full_name" required class="inp" type="text"></label>
<label class="fld">{!! st('truck-services.phone') !!}<input name="phone" required class="inp" type="tel"></label>
<label class="fld">{!! st('truck-services.email') !!}<input name="email" class="inp" type="email"></label>
<label class="fld">{!! st('truck-services.state') !!}<input name="state" class="inp" type="text"></label>
<label class="fld">{!! st('truck-services.do-you-already-have-a') !!}<select name="has_company" class="inp"><option value="">—</option><option>{!! st('truck-services.yes') !!}</option><option>{!! st('truck-services.no') !!}</option><option>{!! st('truck-services.not-sure') !!}</option></select></label>
<label class="fld">{!! st('truck-services.do-you-have-a-usdot') !!}<select name="has_usdot" class="inp"><option value="">—</option><option>{!! st('truck-services.yes') !!}</option><option>{!! st('truck-services.no') !!}</option><option>{!! st('truck-services.not-sure') !!}</option></select></label>
<label class="fld">{!! st('truck-services.do-you-have-an-mc') !!}<select name="has_mc" class="inp"><option value="">—</option><option>{!! st('truck-services.yes') !!}</option><option>{!! st('truck-services.no') !!}</option><option>{!! st('truck-services.not-sure') !!}</option></select></label>
<label class="fld">{!! st('truck-services.number-of-vehicles') !!}<input name="vehicles" class="inp" type="number"></label>
<label class="fld">{!! st('truck-services.vehicle-type') !!}<input name="vehicle_type" class="inp" type="text"></label>
<label class="fld">{!! st('truck-services.service-needed') !!}<select name="service" class="inp"><option value="">—</option><option>{!! st('truck-services.commercial-truck-insurance') !!}</option><option>{!! st('truck-services.llc-formation') !!}</option><option>{!! st('truck-services.usdot-number') !!}</option><option>{!! st('truck-services.mc-number') !!}</option><option>{!! st('truck-services.boc-3') !!}</option><option>UCR</option><option>{!! st('truck-services.motus-update') !!}</option><option>{!! st('truck-services.vehicle-registration-or-plates') !!}</option><option>{!! st('truck-services.trailer-or-hitch-services') !!}</option><option>{!! st('truck-services.i-am-not-sure') !!}</option></select></label>
<label class="fld" style="grid-column:1 / -1">{!! st('truck-services.best-date-and-time-to') !!}<input name="contact_at" class="inp" type="datetime-local" style="max-width:320px"></label>
<label style="grid-column:1 / -1;display:flex;gap:10px;align-items:flex-start;font-size:13px;color:#3d5a53;line-height:1.5"><input type="checkbox" name="consent" value="1" required style="width:18px;height:18px;margin-top:1px;accent-color:#1d7a5c">{!! st('truck-services.i-authorize-truckside-to-contact') !!}</label>
<div style="grid-column:1 / -1;display:flex;flex-direction:column;gap:10px;align-items:flex-start">
<button type="submit" class="btn">{!! st('truck-services.book-my-15-minutes') !!}</button>
<span style="font-size:12px;color:#4a6a62">{!! st('truck-services.submitting-this-request-does-not') !!} <a href="/privacy-policy" style="color:#1d7a5c">{!! st('truck-services.privacy-policy') !!}</a></span>
</div>
</form>
</div>
</section>

<section class="metal" style="background:#0c2b25;padding:104px 24px">
<div style="position:relative;max-width:760px;margin:0 auto;text-align:center;display:flex;flex-direction:column;gap:18px;align-items:center">
<h2 style="font-size:48px;line-height:1.1;letter-spacing:-.02em;color:#ffffff">{!! st('truck-services.your-business-moves-freight-trucksid') !!}</h2>
<p style="margin:0;font-size:18px;line-height:1.6;color:#c9ddd7">{!! st('truck-services.commercial-insurance-registration-su') !!}</p>
<div style="display:flex;gap:14px;flex-wrap:wrap;justify-content:center"><a class="btn" href="#consult">{!! st('truck-services.talk-to-an-advisor') !!}</a><a class="ghost" href="/get-quote">{!! st('truck-services.request-an-insurance-quote') !!}</a></div>
</div>
</section>

<section style="background:#0c2b25;border-top:1px solid #1f4a41;padding:24px 0">
<p class="wrap" style="margin:0 auto;font-size:12px;line-height:1.6;color:#9fc0b6">{!! st('truck-services.truckside-is-an-insurance-agency') !!}</p>
</section>
@endsection

@push('scripts')
@if($whatsapp)<a href="https://wa.me/{{ $whatsapp }}" style="position:fixed;right:24px;bottom:24px;display:flex;align-items:center;gap:8px;background:#25d366;color:#ffffff;border-radius:999px;padding:12px 18px;font-weight:700;font-size:14px;text-decoration:none;box-shadow:0 8px 24px rgba(0,0,0,.25)"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" aria-hidden="true"><path d="M3 21l1.6-4.6A8.5 8.5 0 1 1 8 19.6z"></path></svg>WhatsApp</a>@endif
@endpush
