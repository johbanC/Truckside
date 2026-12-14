@extends('site.layout')

@section('title', 'Commercial Truck Insurance for Owner-Operators & Fleets | Truckside')
@section('active', 'index')

@section('content')
<section id="top" style="position:relative;overflow:hidden;background:#0c2b25;color:#ffffff;min-height:720px;display:flex;align-items:center">
<video autoplay muted loop playsinline src="/assets/site/videos/hero-home.mp4" aria-hidden="true" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover"></video>
<div aria-hidden="true" style="position:absolute;inset:0;background:linear-gradient(90deg,rgba(12,43,37,.9) 0%,rgba(12,43,37,.55) 55%,rgba(12,43,37,.25) 100%)"></div>
<div class="wrap" style="position:relative;width:100%;display:flex;flex-direction:column;gap:22px;padding-top:80px;padding-bottom:96px">
<a href="#quote" style="align-self:flex-start;display:inline-flex;align-items:center;gap:10px;border:1px solid #2c5a50;background:rgba(12,43,37,.6);border-radius:999px;padding:8px 8px 8px 16px;color:#ffffff;text-decoration:none;font-size:14px"><span style="width:8px;height:8px;border-radius:999px;background:#6ae2ae"></span>{!! st('home.how-much-can-i-save') !!} <span style="width:28px;height:28px;border-radius:999px;border:1px solid #2c5a50;display:inline-flex;align-items:center;justify-content:center">→</span></a>
<span style="font-size:13px;font-weight:700;letter-spacing:.14em;color:#6ae2ae">{!! st('home.smart-insurance-made-simple') !!}</span>
<h1 style="font-weight:800;line-height:1.04;letter-spacing:-.02em"><span class="sr">{!! st('home.truckside-trucks') !!}</span><span id="hero-word" data-words="{{ implode(',', [st_plain('home.hero-word-trucks'), st_plain('home.hero-word-fleets'), st_plain('home.tab-cargo'), st_plain('home.hero-word-operators'), st_plain('home.hero-word-routes')]) }}" aria-hidden="true" class="grad" style="display:block;font-size:120px;min-height:1.1em">{!! st('home.hero-word-trucks') !!}</span></h1>
<h2 style="font-size:40px;font-weight:700;letter-spacing:-.01em">{!! st('home.smarter-coverage-better-protection') !!}</h2>
<p style="margin:0;font-size:19px;line-height:1.55;color:#c9ddd7;max-width:560px">{!! st('home.compare-trusted-insurance-carriers-r') !!}</p>
<a class="btn" href="#quote" style="align-self:flex-start">{!! st('home.get-your-free-quote') !!}</a>
</div>
<span style="position:absolute;right:24px;bottom:24px;font-size:12px;letter-spacing:.14em;color:#ffffff">{!! st('home.freight-operations') !!}</span>
</section>

<section style="background:#ffffff;padding:56px 0 24px">
<div class="wrap" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(340px,1fr));gap:32px">
<article style="position:relative;min-height:400px;border-radius:24px;overflow:hidden;background:#163f37;box-shadow:0 24px 48px rgba(12,43,37,.18);display:flex">
<img src="/assets/site/images/home-testimonial-driver.jpg" alt="" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:center;transform:scaleX(-1)">
<div style="position:relative;flex:1;display:flex;flex-direction:column;justify-content:space-between;gap:28px;padding:40px;background:linear-gradient(90deg,rgba(12,43,37,.92),rgba(12,43,37,.55) 60%,rgba(12,43,37,0));color:#ffffff">
<p style="margin:0;max-width:300px;font-family:'Rethink Sans',sans-serif;font-size:24px;line-height:1.3;font-weight:700">{!! st('home.truckside-helped-me-compare-multiple') !!}</p>
<div style="display:flex;gap:12px;align-items:center"><span style="width:44px;height:44px;border-radius:999px;background:#1f4a41;color:#6ae2ae;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:14px">TC</span><span style="font-size:14px;line-height:1.35">{!! st('home.truckside-client') !!}<br><span style="color:#c9ddd7">{!! st('home.verified-customer') !!}</span></span></div>
</div>
</article>
<article style="position:relative;min-height:400px;border-radius:24px;overflow:hidden;background:#163f37;box-shadow:0 24px 48px rgba(12,43,37,.18);display:flex">
<img src="/assets/site/images/home-trust-trucker.jpg" alt="" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:right 20%">
<div style="position:relative;flex:1;display:flex;flex-direction:column;justify-content:space-between;gap:28px;padding:40px;background:linear-gradient(90deg,rgba(12,43,37,.92),rgba(12,43,37,.55) 60%,rgba(12,43,37,0));color:#ffffff">
<p style="margin:0;max-width:300px;font-family:'Rethink Sans',sans-serif;font-size:24px;line-height:1.3;font-weight:700"><span style="color:#6ae2ae">{!! st('home.thousands') !!}</span> {!! st('home.of-families-and-businesses-trust') !!}</p>
<a class="btn" href="#quote" style="align-self:flex-start">{!! st('home.get-your-free-quote-2') !!}</a>
</div>
</article>
</div>
</section>

<section id="services" style="padding:80px 0 96px">
<div class="wrap" style="display:flex;flex-direction:column;gap:48px">
<div id="about" style="text-align:center;display:flex;flex-direction:column;gap:16px;align-items:center">
<span class="pill">{!! st('home.why-truckers-choose-truckside') !!}</span>
<h2 style="font-size:48px;letter-spacing:-.02em">{!! st('home.trucking-insurance-made-simple') !!}</h2>
<p style="margin:0;font-size:17px;line-height:1.6;color:#3d5a53;max-width:640px">{!! st('home.choosing-trucking-insurance-shouldn-') !!}</p>
<a class="btn btn-out" href="/about-us">{!! st('home.learn-about-truckside') !!}</a>
</div>
<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(320px,1fr));gap:24px">

<article style="position:relative;height:300px;border-radius:20px;overflow:hidden;background:#163f37;color:#ffffff;display:flex;flex-direction:column;justify-content:space-between;padding:24px;box-sizing:border-box">
<img src="/assets/site/images/coverage-owner-operator.jpg" alt="Truck driver with a clipboard beside his semi truck" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:70% 30%"><div aria-hidden="true" style="position:absolute;inset:0;background:linear-gradient(180deg,rgba(12,43,37,.15) 0%,rgba(12,43,37,.45) 40%,rgba(12,43,37,.95) 100%)"></div>
<span style="position:relative;width:40px;height:40px;border-radius:10px;background:rgba(12,43,37,.55);border:1px solid rgba(106,226,174,.35);display:flex;align-items:center;justify-content:center"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#6ae2ae" stroke-width="2" aria-hidden="true"><path d="M12 3l8 3v6c0 4.5-3.4 8.2-8 9-4.6-.8-8-4.5-8-9V6z"/></svg></span>
<div style="position:relative;display:flex;flex-direction:column;gap:6px"><h3 style="font-size:19px;color:#6ae2ae">{!! st('home.tab-owner-operator-insurance') !!}</h3><p style="margin:0;font-size:14px;line-height:1.5;color:#e2efeb">{!! st('home.coverage-built-for-independent-truck') !!}</p></div>
</article>

<article style="position:relative;height:300px;border-radius:20px;overflow:hidden;background:#163f37;color:#ffffff;display:flex;flex-direction:column;justify-content:space-between;padding:24px;box-sizing:border-box">
<img src="/assets/site/images/coverage-fleet.jpg" alt="Smiling truck driver in the cab of a blue truck" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:68% 35%"><div aria-hidden="true" style="position:absolute;inset:0;background:linear-gradient(180deg,rgba(12,43,37,.15) 0%,rgba(12,43,37,.45) 40%,rgba(12,43,37,.95) 100%)"></div>
<span style="position:relative;width:40px;height:40px;border-radius:10px;background:rgba(12,43,37,.55);border:1px solid rgba(106,226,174,.35);display:flex;align-items:center;justify-content:center"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#6ae2ae" stroke-width="2" aria-hidden="true"><path d="M12 3l8 3v6c0 4.5-3.4 8.2-8 9-4.6-.8-8-4.5-8-9V6z"/></svg></span>
<div style="position:relative;display:flex;flex-direction:column;gap:6px"><h3 style="font-size:19px;color:#6ae2ae">{!! st('home.tab-fleet-insurance') !!}</h3><p style="margin:0;font-size:14px;line-height:1.5;color:#e2efeb">{!! st('home.protect-two-trucks-or-two') !!}</p></div>
</article>

<article style="position:relative;height:300px;border-radius:20px;overflow:hidden;background:#163f37;color:#ffffff;display:flex;flex-direction:column;justify-content:space-between;padding:24px;box-sizing:border-box">
<img src="/assets/site/images/coverage-cargo.jpg" alt="White semi truck crossing a bridge at sunset" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:65% center"><div aria-hidden="true" style="position:absolute;inset:0;background:linear-gradient(180deg,rgba(12,43,37,.15) 0%,rgba(12,43,37,.45) 40%,rgba(12,43,37,.95) 100%)"></div>
<span style="position:relative;width:40px;height:40px;border-radius:10px;background:rgba(12,43,37,.55);border:1px solid rgba(106,226,174,.35);display:flex;align-items:center;justify-content:center"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#6ae2ae" stroke-width="2" aria-hidden="true"><path d="M12 3l8 3v6c0 4.5-3.4 8.2-8 9-4.6-.8-8-4.5-8-9V6z"/></svg></span>
<div style="position:relative;display:flex;flex-direction:column;gap:6px"><h3 style="font-size:19px;color:#6ae2ae">{!! st('home.tab-cargo-insurance') !!}</h3><p style="margin:0;font-size:14px;line-height:1.5;color:#e2efeb">{!! st('home.protect-what-you-haul-from') !!}</p></div>
</article>

<article style="position:relative;height:300px;border-radius:20px;overflow:hidden;background:#163f37;color:#ffffff;display:flex;flex-direction:column;justify-content:space-between;padding:24px;box-sizing:border-box">
<img src="/assets/site/images/coverage-physical-damage.jpg" alt="Semi truck headlights glowing at night" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:30% 40%"><div aria-hidden="true" style="position:absolute;inset:0;background:linear-gradient(180deg,rgba(12,43,37,.15) 0%,rgba(12,43,37,.45) 40%,rgba(12,43,37,.95) 100%)"></div>
<span style="position:relative;width:40px;height:40px;border-radius:10px;background:rgba(12,43,37,.55);border:1px solid rgba(106,226,174,.35);display:flex;align-items:center;justify-content:center"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#6ae2ae" stroke-width="2" aria-hidden="true"><path d="M12 3l8 3v6c0 4.5-3.4 8.2-8 9-4.6-.8-8-4.5-8-9V6z"/></svg></span>
<div style="position:relative;display:flex;flex-direction:column;gap:6px"><h3 style="font-size:19px;color:#6ae2ae">{!! st('home.tab-physical-damage-coverage') !!}</h3><p style="margin:0;font-size:14px;line-height:1.5;color:#e2efeb">{!! st('home.repair-or-replace-your-truck') !!}</p></div>
</article>

<article style="position:relative;height:300px;border-radius:20px;overflow:hidden;background:#163f37;color:#ffffff;display:flex;flex-direction:column;justify-content:space-between;padding:24px;box-sizing:border-box">
<img src="/assets/site/images/coverage-general-liability.jpg" alt="Truck driver sitting in his cab doorway" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:70% 30%"><div aria-hidden="true" style="position:absolute;inset:0;background:linear-gradient(180deg,rgba(12,43,37,.15) 0%,rgba(12,43,37,.45) 40%,rgba(12,43,37,.95) 100%)"></div>
<span style="position:relative;width:40px;height:40px;border-radius:10px;background:rgba(12,43,37,.55);border:1px solid rgba(106,226,174,.35);display:flex;align-items:center;justify-content:center"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#6ae2ae" stroke-width="2" aria-hidden="true"><path d="M12 3l8 3v6c0 4.5-3.4 8.2-8 9-4.6-.8-8-4.5-8-9V6z"/></svg></span>
<div style="position:relative;display:flex;flex-direction:column;gap:6px"><h3 style="font-size:19px;color:#6ae2ae">{!! st('home.tab-general-liability') !!}</h3><p style="margin:0;font-size:14px;line-height:1.5;color:#e2efeb">{!! st('home.protect-your-trucking-business-from') !!}</p></div>
</article>

<article style="position:relative;height:300px;border-radius:20px;overflow:hidden;background:#163f37;color:#ffffff;display:flex;flex-direction:column;justify-content:space-between;padding:24px;box-sizing:border-box">
<img src="/assets/site/images/coverage-workers-comp.jpg" alt="Smiling truck driver with arms crossed in front of his trucks" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:52% 25%"><div aria-hidden="true" style="position:absolute;inset:0;background:linear-gradient(180deg,rgba(12,43,37,.15) 0%,rgba(12,43,37,.45) 40%,rgba(12,43,37,.95) 100%)"></div>
<span style="position:relative;width:40px;height:40px;border-radius:10px;background:rgba(12,43,37,.55);border:1px solid rgba(106,226,174,.35);display:flex;align-items:center;justify-content:center"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#6ae2ae" stroke-width="2" aria-hidden="true"><path d="M12 3l8 3v6c0 4.5-3.4 8.2-8 9-4.6-.8-8-4.5-8-9V6z"/></svg></span>
<div style="position:relative;display:flex;flex-direction:column;gap:6px"><h3 style="font-size:19px;color:#6ae2ae">{!! st('home.tab-workers-comp') !!}</h3><p style="margin:0;font-size:14px;line-height:1.5;color:#e2efeb">{!! st('home.coverage-for-your-drivers-and') !!}</p></div>
</article>

</div>
</div>
</section>

<section class="carbon" style="background:#0c2b25;color:#ffffff;padding:96px 0 72px">
<div class="wrap" style="display:flex;flex-direction:column;gap:48px">
<div style="text-align:center;display:flex;flex-direction:column;gap:18px;align-items:center">
<h2 style="font-size:46px;line-height:1.1;letter-spacing:-.02em;max-width:640px">{!! st('home.one-agency-every-trucking-coverage') !!}</h2>
<p style="margin:0;font-size:17px;line-height:1.6;color:#c9ddd7;max-width:620px">{!! st('home.whether-you-re-an-owner') !!}</p>
<a class="btn" href="#quote">{!! st('home.get-your-free-quote') !!}</a>
</div>
<div style="display:flex;flex-wrap:wrap;gap:24px;background:rgba(18,47,41,.82);border:1px solid #1f4a41;border-radius:24px;padding:20px">
<div role="tablist" aria-label="Coverage types" style="flex:0 1 220px;display:flex;flex-direction:column;gap:4px">

<button type="button" class="js-tab" data-i="0" role="tab" aria-selected="true" style="text-align:left;min-height:44px;padding:0 16px;border-radius:12px;border:0;font:500 14px Inter,sans-serif;cursor:pointer;background:#1f4a41;color:#ffffff;font-weight:700">{!! st('home.tab-owner-operator') !!}</button>

<button type="button" class="js-tab" data-i="1" role="tab" aria-selected="false" style="text-align:left;min-height:44px;padding:0 16px;border-radius:12px;border:0;font:500 14px Inter,sans-serif;cursor:pointer;background:transparent;color:#c9ddd7">{!! st('home.tab-fleet') !!}</button>

<button type="button" class="js-tab" data-i="2" role="tab" aria-selected="false" style="text-align:left;min-height:44px;padding:0 16px;border-radius:12px;border:0;font:500 14px Inter,sans-serif;cursor:pointer;background:transparent;color:#c9ddd7">{!! st('home.tab-cargo') !!}</button>

<button type="button" class="js-tab" data-i="3" role="tab" aria-selected="false" style="text-align:left;min-height:44px;padding:0 16px;border-radius:12px;border:0;font:500 14px Inter,sans-serif;cursor:pointer;background:transparent;color:#c9ddd7">{!! st('home.tab-physical-damage') !!}</button>

<button type="button" class="js-tab" data-i="4" role="tab" aria-selected="false" style="text-align:left;min-height:44px;padding:0 16px;border-radius:12px;border:0;font:500 14px Inter,sans-serif;cursor:pointer;background:transparent;color:#c9ddd7">{!! st('home.tab-general-liability') !!}</button>

<button type="button" class="js-tab" data-i="5" role="tab" aria-selected="false" style="text-align:left;min-height:44px;padding:0 16px;border-radius:12px;border:0;font:500 14px Inter,sans-serif;cursor:pointer;background:transparent;color:#c9ddd7">{!! st('home.tab-workers-comp') !!}</button>

</div>
<div style="flex:1 1 300px;display:flex;flex-direction:column;gap:16px;padding:20px">
<h3 id="tab-title" style="font-size:28px">{!! st('home.tab-owner-operator-insurance') !!}</h3>
<p style="margin:0;font-size:16px;line-height:1.6;color:#c9ddd7;max-width:360px" id="tab-desc">{!! st('home.tab-drive-with-confidence-with-affordable') !!}</p>
<a class="btn" href="#quote" style="align-self:flex-start">{!! st('home.request-free-quote') !!}</a>
</div>
<div style="flex:0 1 300px;background:#163f37;border:1px solid #1f4a41;border-radius:16px;padding:24px;display:flex;flex-direction:column;gap:14px;align-self:flex-start">
<span style="font-size:14px;font-weight:700;color:#6ae2ae">{!! st('home.included-coverages') !!}</span>
<div id="tab-feats" style="display:contents"><span style="display:flex;gap:10px;align-items:center;font-size:14px"><span style="width:20px;height:20px;border-radius:999px;background:#6ae2ae;color:#0c2b25;display:inline-flex;align-items:center;justify-content:center;font-size:12px;font-weight:700">✓</span>{!! st('home.tab-liability-coverage') !!}</span><span style="display:flex;gap:10px;align-items:center;font-size:14px"><span style="width:20px;height:20px;border-radius:999px;background:#6ae2ae;color:#0c2b25;display:inline-flex;align-items:center;justify-content:center;font-size:12px;font-weight:700">✓</span>{!! st('home.tab-physical-damage') !!}</span><span style="display:flex;gap:10px;align-items:center;font-size:14px"><span style="width:20px;height:20px;border-radius:999px;background:#6ae2ae;color:#0c2b25;display:inline-flex;align-items:center;justify-content:center;font-size:12px;font-weight:700">✓</span>{!! st('home.tab-multiple-carriers') !!}</span><span style="display:flex;gap:10px;align-items:center;font-size:14px"><span style="width:20px;height:20px;border-radius:999px;background:#6ae2ae;color:#0c2b25;display:inline-flex;align-items:center;justify-content:center;font-size:12px;font-weight:700">✓</span>{!! st('home.tab-personalized-quotes') !!}</span></div>
</div>
</div>
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:24px;text-align:center">
<div><div class="grad" style="font-family:'Rethink Sans',sans-serif;font-size:52px;font-weight:800">5,000+</div><div style="color:#c9ddd7;font-size:14px">{!! st('home.clients-protected') !!}</div></div>
<div><div class="grad" style="font-family:'Rethink Sans',sans-serif;font-size:52px;font-weight:800">{!! st('home.fl-tx') !!}</div><div style="color:#c9ddd7;font-size:14px">{!! st('home.licensed-states') !!}</div></div>
<div><div class="grad" style="font-family:'Rethink Sans',sans-serif;font-size:52px;font-weight:800">{!! st('home.multiple') !!}</div><div style="color:#c9ddd7;font-size:14px">{!! st('home.top-rated-insurance-carriers') !!}</div></div>
<div><div class="grad" style="font-family: 'Rethink Sans',sans-serif; font-size: 52px; font-weight: 800; width: 321px">{!! st('home.personalized') !!}</div><div style="color:#c9ddd7;font-size:14px">{!! st('home.insurance-guidance') !!}</div></div>
</div>
</div>
</section>

<section style="padding:96px 0;background:#f6faf8">
<div class="wrap" style="display:flex;flex-direction:column;gap:40px">
<div style="text-align:center;display:flex;flex-direction:column;gap:14px;align-items:center">
<span class="pill">{!! st('home.trusted-by-our-clients') !!}</span>
<h2 style="font-size:44px;letter-spacing:-.02em">{!! st('home.protection-starts-with-confidence') !!}</h2>
<p style="margin:0;font-size:17px;color:#3d5a53">{!! st('home.see-why-families-and-businesses') !!}</p>
</div>
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:24px">

<figure style="margin:0;background:#ffffff;border-radius:20px;padding:28px;display:flex;flex-direction:column;gap:18px;border:1px solid #e3ece9">
<span aria-label="5 out of 5 stars" role="img" style="color:#1d7a5c;letter-spacing:2px">★★★★★</span>
<blockquote style="margin:0;font-size:16px;line-height:1.55">{!! st('home.they-compared-multiple-companies-and') !!}</blockquote>
<figcaption style="display:flex;gap:12px;align-items:center"><span style="width:40px;height:40px;border-radius:999px;background:#e3f8ee;color:#1d7a5c;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:13px">MG</span><span style="font-size:14px">{!! st('home.maria-g') !!}<br><span style="color:#4a6a62;font-size:13px">{!! st('home.auto-home-client') !!}</span></span></figcaption>
</figure>

<figure style="margin:0;background:#ffffff;border-radius:20px;padding:28px;display:flex;flex-direction:column;gap:18px;border:1px solid #e3ece9">
<span aria-label="5 out of 5 stars" role="img" style="color:#1d7a5c;letter-spacing:2px">★★★★★</span>
<blockquote style="margin:0;font-size:16px;line-height:1.55">{!! st('home.the-team-made-the-entire') !!}</blockquote>
<figcaption style="display:flex;gap:12px;align-items:center"><span style="width:40px;height:40px;border-radius:999px;background:#e3f8ee;color:#1d7a5c;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:13px">JT</span><span style="font-size:14px">{!! st('home.james-t') !!}<br><span style="color:#4a6a62;font-size:13px">{!! st('home.small-business-owner') !!}</span></span></figcaption>
</figure>

<figure style="margin:0;background:#ffffff;border-radius:20px;padding:28px;display:flex;flex-direction:column;gap:18px;border:1px solid #e3ece9">
<span aria-label="5 out of 5 stars" role="img" style="color:#1d7a5c;letter-spacing:2px">★★★★★</span>
<blockquote style="margin:0;font-size:16px;line-height:1.55">{!! st('home.fast-professional-and-always-availab') !!}</blockquote>
<figcaption style="display:flex;gap:12px;align-items:center"><span style="width:40px;height:40px;border-radius:999px;background:#e3f8ee;color:#1d7a5c;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:13px">DR</span><span style="font-size:14px">{!! st('home.david-r') !!}<br><span style="color:#4a6a62;font-size:13px">{!! st('home.commercial-client') !!}</span></span></figcaption>
</figure>

</div>
</div>
</section>

<section style="padding:96px 0">
<div class="wrap" style="display:flex;flex-direction:column;gap:44px">
<div style="text-align:center;display:flex;flex-direction:column;gap:14px;align-items:center">
<span class="pill">{!! st('home.explore-our-coverage') !!}</span>
<h2 style="font-size:44px;letter-spacing:-.02em;max-width:520px;line-height:1.1">{!! st('home.find-the-coverage-that-fits') !!}</h2>
<p style="margin:0;font-size:17px;color:#3d5a53;max-width:600px;line-height:1.6">{!! st('home.whether-you-re-protecting-your') !!}</p>
</div>
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:24px;align-items:stretch">

<article style="position:relative;border-radius:20px;padding:28px;display:flex;flex-direction:column;gap:14px;background:#ffffff;border:1px solid #e3ece9">

<h3 style="font-size:22px">{!! st('home.auto-insurance') !!}</h3>
<p style="margin:0;font-size:14px;color:#3d5a53">{!! st('home.coverage-that-fits-your-needs') !!}</p>
<div style="display:flex;flex-direction:column;gap:10px;flex-grow:1"><span style="font-size:14px">{!! st('home.liability-coverage') !!}</span><span style="font-size:14px">{!! st('home.full-coverage') !!}</span><span style="font-size:14px">{!! st('home.multiple-carriers') !!}</span><span style="font-size:14px">{!! st('home.personalized-quotes') !!}</span></div>
<a class="btn btn-out" href="#quote">{!! st('home.get-quote') !!}</a>
</article>

<article style="position:relative;border-radius:20px;padding:28px;display:flex;flex-direction:column;gap:14px;background:#ffffff;border:2px solid #6ae2ae;box-shadow:0 16px 40px rgba(12,43,37,.12)">
<span style="position:absolute;top:-13px;left:50%;transform:translateX(-50%);background:#6ae2ae;color:#0c2b25;border-radius:999px;padding:5px 12px;font-size:11px;font-weight:700;letter-spacing:.08em">{!! st('home.recommended') !!}</span>
<h3 style="font-size:22px">{!! st('home.commercial-insurance') !!}</h3>
<p style="margin:0;font-size:14px;color:#3d5a53">{!! st('home.protection-for-businesses-of-every') !!}</p>
<div style="display:flex;flex-direction:column;gap:10px;flex-grow:1"><span style="font-size:14px">{!! st('home.general-liability') !!}</span><span style="font-size:14px">{!! st('home.business-owners-policy') !!}</span><span style="font-size:14px">{!! st('home.workers-compensation') !!}</span><span style="font-size:14px">{!! st('home.commercial-auto') !!}</span></div>
<a class="btn" href="#quote">{!! st('home.get-quote') !!}</a>
</article>

<article style="position:relative;border-radius:20px;padding:28px;display:flex;flex-direction:column;gap:14px;background:#ffffff;border:1px solid #e3ece9">

<h3 style="font-size:22px">{!! st('home.life-health-insurance') !!}</h3>
<p style="margin:0;font-size:14px;color:#3d5a53">{!! st('home.security-for-you-and-your') !!}</p>
<div style="display:flex;flex-direction:column;gap:10px;flex-grow:1"><span style="font-size:14px">{!! st('home.individual-plans') !!}</span><span style="font-size:14px">{!! st('home.family-coverage') !!}</span><span style="font-size:14px">{!! st('home.long-term-protection') !!}</span><span style="font-size:14px">{!! st('home.flexible-options') !!}</span></div>
<a class="btn btn-out" href="#quote">{!! st('home.get-quote') !!}</a>
</article>

</div>
</div>
</section>

<section id="faq" style="padding:0 0 96px">
<div class="wrap" style="max-width:860px;display:flex;flex-direction:column;gap:16px">
<div style="text-align:center;display:flex;flex-direction:column;gap:14px;align-items:center;margin-bottom:16px">
<span class="pill">{!! st('home.questions-answers') !!}</span>
<h2 style="font-size:42px;letter-spacing:-.02em">{!! st('home.frequently-asked-questions') !!}</h2>
</div>
<details open style="border-bottom:1px solid #e3ece9;padding:18px 4px">
<summary style="display:flex;justify-content:space-between;align-items:center;font-weight:600;font-size:16px;cursor:pointer;min-height:32px">{!! st('home.how-do-i-get-a') !!} <span aria-hidden="true" style="width:28px;height:28px;border-radius:999px;border:1px solid #cfe0db;display:inline-flex;align-items:center;justify-content:center">−</span></summary>
<p style="margin:10px 0 0;color:#3d5a53;font-size:14px;line-height:1.6">{!! st('home.request-a-free-quote-online') !!}</p>
</details>

<details style="border-bottom:1px solid #e3ece9;padding:18px 4px">
<summary style="display:flex;justify-content:space-between;align-items:center;font-weight:600;font-size:16px;cursor:pointer;min-height:32px">{!! st('home.can-you-compare-multiple-insurance') !!} <span aria-hidden="true" style="width:28px;height:28px;border-radius:999px;border:1px solid #cfe0db;display:inline-flex;align-items:center;justify-content:center">+</span></summary>
</details>

<details style="border-bottom:1px solid #e3ece9;padding:18px 4px">
<summary style="display:flex;justify-content:space-between;align-items:center;font-weight:600;font-size:16px;cursor:pointer;min-height:32px">{!! st('home.can-i-bundle-my-policies') !!} <span aria-hidden="true" style="width:28px;height:28px;border-radius:999px;border:1px solid #cfe0db;display:inline-flex;align-items:center;justify-content:center">+</span></summary>
</details>

<details style="border-bottom:1px solid #e3ece9;padding:18px 4px">
<summary style="display:flex;justify-content:space-between;align-items:center;font-weight:600;font-size:16px;cursor:pointer;min-height:32px">{!! st('home.do-you-work-with-businesses') !!} <span aria-hidden="true" style="width:28px;height:28px;border-radius:999px;border:1px solid #cfe0db;display:inline-flex;align-items:center;justify-content:center">+</span></summary>
</details>

<details style="border-bottom:1px solid #e3ece9;padding:18px 4px">
<summary style="display:flex;justify-content:space-between;align-items:center;font-weight:600;font-size:16px;cursor:pointer;min-height:32px">{!! st('home.can-i-get-assistance-in') !!} <span aria-hidden="true" style="width:28px;height:28px;border-radius:999px;border:1px solid #cfe0db;display:inline-flex;align-items:center;justify-content:center">+</span></summary>
</details>

</div>
</section>

<section id="quote" style="position:relative;overflow:hidden;background:#0c2b25;color:#ffffff;padding:120px 24px">
<video autoplay muted loop playsinline src="/assets/site/videos/cta-home.mp4" aria-hidden="true" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover"></video>
<div aria-hidden="true" style="position:absolute;inset:0;background:rgba(12,43,37,.72)"></div>
<div style="position:relative;max-width:720px;margin:0 auto;text-align:center;display:flex;flex-direction:column;gap:18px;align-items:center">
<h2 style="font-size:52px;letter-spacing:-.02em">{!! st('home.protection-starts-here') !!}</h2>
<p style="margin:0;font-size:18px;line-height:1.6;color:#c9ddd7">{!! st('home.whether-you-re-looking-for') !!}</p>
<a class="btn" href="#quote">{!! st('home.get-your-free-quote') !!}</a>
</div>
</section>
@endsection

@push('scripts')
@if($whatsapp)<a href="https://wa.me/{{ $whatsapp }}" style="position:fixed;right:24px;bottom:24px;display:flex;align-items:center;gap:8px;background:#25d366;color:#ffffff;border-radius:999px;padding:12px 18px;font-weight:700;font-size:14px;text-decoration:none;box-shadow:0 8px 24px rgba(0,0,0,.25)"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" aria-hidden="true"><path d="M3 21l1.6-4.6A8.5 8.5 0 1 1 8 19.6z"/></svg>WhatsApp</a>@endif
@php
$siteData = ['tabs' => [
    ['n' => st_plain('home.tab-owner-operator'), 't' => st_plain('home.tab-owner-operator-insurance'), 'd' => st_plain('home.tab-drive-with-confidence-with-affordable'), 'f' => [st_plain('home.tab-liability-coverage'), st_plain('home.tab-physical-damage'), st_plain('home.tab-multiple-carriers'), st_plain('home.tab-personalized-quotes')]],
    ['n' => st_plain('home.tab-fleet'), 't' => st_plain('home.tab-fleet-insurance'), 'd' => st_plain('home.tab-coverage-that-scales-with-your'), 'f' => [st_plain('home.tab-fleet-liability'), st_plain('home.tab-multi-vehicle-discounts'), st_plain('home.tab-multiple-carriers'), st_plain('home.tab-personalized-quotes')]],
    ['n' => st_plain('home.tab-cargo'), 't' => st_plain('home.tab-cargo-insurance'), 'd' => st_plain('home.tab-protect-the-freight-you-haul'), 'f' => [st_plain('home.tab-cargo-coverage'), st_plain('home.tab-reefer-breakdown'), st_plain('home.tab-multiple-carriers'), st_plain('home.tab-personalized-quotes')]],
    ['n' => st_plain('home.tab-physical-damage'), 't' => st_plain('home.tab-physical-damage-coverage'), 'd' => st_plain('home.tab-get-your-truck-and-trailer'), 'f' => [st_plain('home.tab-collision'), st_plain('home.tab-comprehensive'), st_plain('home.tab-multiple-carriers'), st_plain('home.tab-personalized-quotes')]],
    ['n' => st_plain('home.tab-general-liability'), 't' => st_plain('home.tab-general-liability'), 'd' => st_plain('home.tab-protect-your-trucking-business-from'), 'f' => [st_plain('home.tab-third-party-liability'), st_plain('home.tab-property-damage'), st_plain('home.tab-multiple-carriers'), st_plain('home.tab-personalized-quotes')]],
    ['n' => st_plain('home.tab-workers-comp'), 't' => st_plain('home.tab-workers-comp'), 'd' => st_plain('home.tab-coverage-for-your-drivers-and'), 'f' => [st_plain('home.tab-medical-coverage'), st_plain('home.tab-lost-wages'), st_plain('home.tab-multiple-carriers'), st_plain('home.tab-personalized-quotes')]],
], 'on' => "text-align:left;min-height:44px;padding:0 16px;border-radius:12px;border:0;font:500 14px Inter,sans-serif;cursor:pointer;background:#1f4a41;color:#ffffff;font-weight:700", 'off' => "text-align:left;min-height:44px;padding:0 16px;border-radius:12px;border:0;font:500 14px Inter,sans-serif;cursor:pointer;background:transparent;color:#c9ddd7"];
@endphp
<script>window.TRUCKSIDE_DATA = {!! json_encode($siteData, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!};</script>
@endpush
