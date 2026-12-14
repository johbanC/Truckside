@extends('site.layout')

@section('title', 'Commercial Truck Insurance for Owner-Operators & Fleets | Truckside')
@section('active', 'index')

@section('content')
<section id="top" style="position:relative;overflow:hidden;background:#0c2b25;color:#ffffff;min-height:720px;display:flex;align-items:center">
<video autoplay muted loop playsinline src="/assets/site/videos/hero-home.mp4" aria-hidden="true" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover"></video>
<div aria-hidden="true" style="position:absolute;inset:0;background:linear-gradient(90deg,rgba(12,43,37,.9) 0%,rgba(12,43,37,.55) 55%,rgba(12,43,37,.25) 100%)"></div>
<div class="wrap" style="position:relative;width:100%;display:flex;flex-direction:column;gap:22px;padding-top:80px;padding-bottom:96px">
<a href="#quote" style="align-self:flex-start;display:inline-flex;align-items:center;gap:10px;border:1px solid #2c5a50;background:rgba(12,43,37,.6);border-radius:999px;padding:8px 8px 8px 16px;color:#ffffff;text-decoration:none;font-size:14px"><span style="width:8px;height:8px;border-radius:999px;background:#6ae2ae"></span>How much can I save on coverage? <span style="width:28px;height:28px;border-radius:999px;border:1px solid #2c5a50;display:inline-flex;align-items:center;justify-content:center">→</span></a>
<span style="font-size:13px;font-weight:700;letter-spacing:.14em;color:#6ae2ae">SMART INSURANCE MADE SIMPLE</span>
<h1 style="font-weight:800;line-height:1.04;letter-spacing:-.02em"><span class="sr">Truckside — Trucks</span><span id="hero-word" data-words="Trucks,Fleets,Cargo,Operators,Routes" aria-hidden="true" class="grad" style="display:block;font-size:120px;min-height:1.1em">Trucks</span></h1>
<h2 style="font-size:40px;font-weight:700;letter-spacing:-.01em">Smarter Coverage. Better Protection.</h2>
<p style="margin:0;font-size:19px;line-height:1.55;color:#c9ddd7;max-width:560px">Compare trusted insurance carriers, receive expert guidance, and find the right coverage for your family or business — all in one place.</p>
<a class="btn" href="#quote" style="align-self:flex-start">Get Your Free Quote →</a>
</div>
<span style="position:absolute;right:24px;bottom:24px;font-size:12px;letter-spacing:.14em;color:#ffffff">FREIGHT OPERATIONS</span>
</section>

<section style="background:#ffffff;padding:56px 0 24px">
<div class="wrap" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(340px,1fr));gap:32px">
<article style="position:relative;min-height:400px;border-radius:24px;overflow:hidden;background:#163f37;box-shadow:0 24px 48px rgba(12,43,37,.18);display:flex">
<img src="/assets/site/images/home-testimonial-driver.jpg" alt="" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:center;transform:scaleX(-1)">
<div style="position:relative;flex:1;display:flex;flex-direction:column;justify-content:space-between;gap:28px;padding:40px;background:linear-gradient(90deg,rgba(12,43,37,.92),rgba(12,43,37,.55) 60%,rgba(12,43,37,0));color:#ffffff">
<p style="margin:0;max-width:300px;font-family:'Rethink Sans',sans-serif;font-size:24px;line-height:1.3;font-weight:700">“Truckside helped me compare multiple insurance companies and explained every option before I made a decision. The process was simple and stress-free.”</p>
<div style="display:flex;gap:12px;align-items:center"><span style="width:44px;height:44px;border-radius:999px;background:#1f4a41;color:#6ae2ae;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:14px">TC</span><span style="font-size:14px;line-height:1.35"><strong>Truckside Client</strong><br><span style="color:#c9ddd7">Verified customer</span></span></div>
</div>
</article>
<article style="position:relative;min-height:400px;border-radius:24px;overflow:hidden;background:#163f37;box-shadow:0 24px 48px rgba(12,43,37,.18);display:flex">
<img src="/assets/site/images/home-trust-trucker.jpg" alt="" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:right 20%">
<div style="position:relative;flex:1;display:flex;flex-direction:column;justify-content:space-between;gap:28px;padding:40px;background:linear-gradient(90deg,rgba(12,43,37,.92),rgba(12,43,37,.55) 60%,rgba(12,43,37,0));color:#ffffff">
<p style="margin:0;max-width:300px;font-family:'Rethink Sans',sans-serif;font-size:24px;line-height:1.3;font-weight:700"><span style="color:#6ae2ae">Thousands</span> of families and businesses trust Truckside to simplify insurance with expert guidance and access to leading insurance carriers.</p>
<a class="btn" href="#quote" style="align-self:flex-start">Get Your Free Quote</a>
</div>
</article>
</div>
</section>

<section id="services" style="padding:80px 0 96px">
<div class="wrap" style="display:flex;flex-direction:column;gap:48px">
<div id="about" style="text-align:center;display:flex;flex-direction:column;gap:16px;align-items:center">
<span class="pill">Why truckers choose Truckside</span>
<h2 style="font-size:48px;letter-spacing:-.02em">Trucking Insurance Made Simple.</h2>
<p style="margin:0;font-size:17px;line-height:1.6;color:#3d5a53;max-width:640px">Choosing trucking insurance shouldn't be overwhelming. Our licensed advisors compare multiple carriers, explain your options, and help you find coverage built for your truck, your cargo, and your business.</p>
<a class="btn btn-out" href="/about-us">Learn about Truckside →</a>
</div>
<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(320px,1fr));gap:24px">

<article style="position:relative;height:300px;border-radius:20px;overflow:hidden;background:#163f37;color:#ffffff;display:flex;flex-direction:column;justify-content:space-between;padding:24px;box-sizing:border-box">
<img src="/assets/site/images/coverage-owner-operator.jpg" alt="Truck driver with a clipboard beside his semi truck" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:70% 30%"><div aria-hidden="true" style="position:absolute;inset:0;background:linear-gradient(180deg,rgba(12,43,37,.15) 0%,rgba(12,43,37,.45) 40%,rgba(12,43,37,.95) 100%)"></div>
<span style="position:relative;width:40px;height:40px;border-radius:10px;background:rgba(12,43,37,.55);border:1px solid rgba(106,226,174,.35);display:flex;align-items:center;justify-content:center"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#6ae2ae" stroke-width="2" aria-hidden="true"><path d="M12 3l8 3v6c0 4.5-3.4 8.2-8 9-4.6-.8-8-4.5-8-9V6z"/></svg></span>
<div style="position:relative;display:flex;flex-direction:column;gap:6px"><h3 style="font-size:19px;color:#6ae2ae">Owner-Operator Insurance</h3><p style="margin:0;font-size:14px;line-height:1.5;color:#e2efeb">Coverage built for independent truckers hauling on their own or under a carrier.</p></div>
</article>

<article style="position:relative;height:300px;border-radius:20px;overflow:hidden;background:#163f37;color:#ffffff;display:flex;flex-direction:column;justify-content:space-between;padding:24px;box-sizing:border-box">
<img src="/assets/site/images/coverage-fleet.jpg" alt="Smiling truck driver in the cab of a blue truck" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:68% 35%"><div aria-hidden="true" style="position:absolute;inset:0;background:linear-gradient(180deg,rgba(12,43,37,.15) 0%,rgba(12,43,37,.45) 40%,rgba(12,43,37,.95) 100%)"></div>
<span style="position:relative;width:40px;height:40px;border-radius:10px;background:rgba(12,43,37,.55);border:1px solid rgba(106,226,174,.35);display:flex;align-items:center;justify-content:center"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#6ae2ae" stroke-width="2" aria-hidden="true"><path d="M12 3l8 3v6c0 4.5-3.4 8.2-8 9-4.6-.8-8-4.5-8-9V6z"/></svg></span>
<div style="position:relative;display:flex;flex-direction:column;gap:6px"><h3 style="font-size:19px;color:#6ae2ae">Fleet Insurance</h3><p style="margin:0;font-size:14px;line-height:1.5;color:#e2efeb">Protect two trucks or two hundred with coverage that scales as your fleet grows.</p></div>
</article>

<article style="position:relative;height:300px;border-radius:20px;overflow:hidden;background:#163f37;color:#ffffff;display:flex;flex-direction:column;justify-content:space-between;padding:24px;box-sizing:border-box">
<img src="/assets/site/images/coverage-cargo.jpg" alt="White semi truck crossing a bridge at sunset" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:65% center"><div aria-hidden="true" style="position:absolute;inset:0;background:linear-gradient(180deg,rgba(12,43,37,.15) 0%,rgba(12,43,37,.45) 40%,rgba(12,43,37,.95) 100%)"></div>
<span style="position:relative;width:40px;height:40px;border-radius:10px;background:rgba(12,43,37,.55);border:1px solid rgba(106,226,174,.35);display:flex;align-items:center;justify-content:center"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#6ae2ae" stroke-width="2" aria-hidden="true"><path d="M12 3l8 3v6c0 4.5-3.4 8.2-8 9-4.6-.8-8-4.5-8-9V6z"/></svg></span>
<div style="position:relative;display:flex;flex-direction:column;gap:6px"><h3 style="font-size:19px;color:#6ae2ae">Cargo Insurance</h3><p style="margin:0;font-size:14px;line-height:1.5;color:#e2efeb">Protect what you haul, from produce to freight, mile after mile.</p></div>
</article>

<article style="position:relative;height:300px;border-radius:20px;overflow:hidden;background:#163f37;color:#ffffff;display:flex;flex-direction:column;justify-content:space-between;padding:24px;box-sizing:border-box">
<img src="/assets/site/images/coverage-physical-damage.jpg" alt="Semi truck headlights glowing at night" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:30% 40%"><div aria-hidden="true" style="position:absolute;inset:0;background:linear-gradient(180deg,rgba(12,43,37,.15) 0%,rgba(12,43,37,.45) 40%,rgba(12,43,37,.95) 100%)"></div>
<span style="position:relative;width:40px;height:40px;border-radius:10px;background:rgba(12,43,37,.55);border:1px solid rgba(106,226,174,.35);display:flex;align-items:center;justify-content:center"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#6ae2ae" stroke-width="2" aria-hidden="true"><path d="M12 3l8 3v6c0 4.5-3.4 8.2-8 9-4.6-.8-8-4.5-8-9V6z"/></svg></span>
<div style="position:relative;display:flex;flex-direction:column;gap:6px"><h3 style="font-size:19px;color:#6ae2ae">Physical Damage Coverage</h3><p style="margin:0;font-size:14px;line-height:1.5;color:#e2efeb">Repair or replace your truck and trailer after a collision, fire, or theft.</p></div>
</article>

<article style="position:relative;height:300px;border-radius:20px;overflow:hidden;background:#163f37;color:#ffffff;display:flex;flex-direction:column;justify-content:space-between;padding:24px;box-sizing:border-box">
<img src="/assets/site/images/coverage-general-liability.jpg" alt="Truck driver sitting in his cab doorway" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:70% 30%"><div aria-hidden="true" style="position:absolute;inset:0;background:linear-gradient(180deg,rgba(12,43,37,.15) 0%,rgba(12,43,37,.45) 40%,rgba(12,43,37,.95) 100%)"></div>
<span style="position:relative;width:40px;height:40px;border-radius:10px;background:rgba(12,43,37,.55);border:1px solid rgba(106,226,174,.35);display:flex;align-items:center;justify-content:center"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#6ae2ae" stroke-width="2" aria-hidden="true"><path d="M12 3l8 3v6c0 4.5-3.4 8.2-8 9-4.6-.8-8-4.5-8-9V6z"/></svg></span>
<div style="position:relative;display:flex;flex-direction:column;gap:6px"><h3 style="font-size:19px;color:#6ae2ae">General Liability</h3><p style="margin:0;font-size:14px;line-height:1.5;color:#e2efeb">Protect your trucking business from third-party claims and lawsuits.</p></div>
</article>

<article style="position:relative;height:300px;border-radius:20px;overflow:hidden;background:#163f37;color:#ffffff;display:flex;flex-direction:column;justify-content:space-between;padding:24px;box-sizing:border-box">
<img src="/assets/site/images/coverage-workers-comp.jpg" alt="Smiling truck driver with arms crossed in front of his trucks" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:52% 25%"><div aria-hidden="true" style="position:absolute;inset:0;background:linear-gradient(180deg,rgba(12,43,37,.15) 0%,rgba(12,43,37,.45) 40%,rgba(12,43,37,.95) 100%)"></div>
<span style="position:relative;width:40px;height:40px;border-radius:10px;background:rgba(12,43,37,.55);border:1px solid rgba(106,226,174,.35);display:flex;align-items:center;justify-content:center"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#6ae2ae" stroke-width="2" aria-hidden="true"><path d="M12 3l8 3v6c0 4.5-3.4 8.2-8 9-4.6-.8-8-4.5-8-9V6z"/></svg></span>
<div style="position:relative;display:flex;flex-direction:column;gap:6px"><h3 style="font-size:19px;color:#6ae2ae">Workers' Comp</h3><p style="margin:0;font-size:14px;line-height:1.5;color:#e2efeb">Coverage for your drivers and staff if they're injured on the job.</p></div>
</article>

</div>
</div>
</section>

<section class="carbon" style="background:#0c2b25;color:#ffffff;padding:96px 0 72px">
<div class="wrap" style="display:flex;flex-direction:column;gap:48px">
<div style="text-align:center;display:flex;flex-direction:column;gap:18px;align-items:center">
<h2 style="font-size:46px;line-height:1.1;letter-spacing:-.02em;max-width:640px">One Agency. Every Trucking Coverage You Need.</h2>
<p style="margin:0;font-size:17px;line-height:1.6;color:#c9ddd7;max-width:620px">Whether you're an owner-operator with one truck or running a growing fleet, Truckside makes trucking insurance simple by bringing every coverage together under one trusted agency.</p>
<a class="btn" href="#quote">Get Your Free Quote →</a>
</div>
<div style="display:flex;flex-wrap:wrap;gap:24px;background:rgba(18,47,41,.82);border:1px solid #1f4a41;border-radius:24px;padding:20px">
<div role="tablist" aria-label="Coverage types" style="flex:0 1 220px;display:flex;flex-direction:column;gap:4px">

<button type="button" class="js-tab" data-i="0" role="tab" aria-selected="true" style="text-align:left;min-height:44px;padding:0 16px;border-radius:12px;border:0;font:500 14px Inter,sans-serif;cursor:pointer;background:#1f4a41;color:#ffffff;font-weight:700">Owner-Operator</button>

<button type="button" class="js-tab" data-i="1" role="tab" aria-selected="false" style="text-align:left;min-height:44px;padding:0 16px;border-radius:12px;border:0;font:500 14px Inter,sans-serif;cursor:pointer;background:transparent;color:#c9ddd7">Fleet</button>

<button type="button" class="js-tab" data-i="2" role="tab" aria-selected="false" style="text-align:left;min-height:44px;padding:0 16px;border-radius:12px;border:0;font:500 14px Inter,sans-serif;cursor:pointer;background:transparent;color:#c9ddd7">Cargo</button>

<button type="button" class="js-tab" data-i="3" role="tab" aria-selected="false" style="text-align:left;min-height:44px;padding:0 16px;border-radius:12px;border:0;font:500 14px Inter,sans-serif;cursor:pointer;background:transparent;color:#c9ddd7">Physical Damage</button>

<button type="button" class="js-tab" data-i="4" role="tab" aria-selected="false" style="text-align:left;min-height:44px;padding:0 16px;border-radius:12px;border:0;font:500 14px Inter,sans-serif;cursor:pointer;background:transparent;color:#c9ddd7">General Liability</button>

<button type="button" class="js-tab" data-i="5" role="tab" aria-selected="false" style="text-align:left;min-height:44px;padding:0 16px;border-radius:12px;border:0;font:500 14px Inter,sans-serif;cursor:pointer;background:transparent;color:#c9ddd7">Workers' Comp</button>

</div>
<div style="flex:1 1 300px;display:flex;flex-direction:column;gap:16px;padding:20px">
<h3 id="tab-title" style="font-size:28px">Owner-Operator Insurance</h3>
<p style="margin:0;font-size:16px;line-height:1.6;color:#c9ddd7;max-width:360px" id="tab-desc">Drive with confidence with affordable coverage from top-rated carriers who specialize in independent truckers.</p>
<a class="btn" href="#quote" style="align-self:flex-start">Request Free Quote →</a>
</div>
<div style="flex:0 1 300px;background:#163f37;border:1px solid #1f4a41;border-radius:16px;padding:24px;display:flex;flex-direction:column;gap:14px;align-self:flex-start">
<span style="font-size:14px;font-weight:700;color:#6ae2ae">Included Coverages</span>
<div id="tab-feats" style="display:contents"><span style="display:flex;gap:10px;align-items:center;font-size:14px"><span style="width:20px;height:20px;border-radius:999px;background:#6ae2ae;color:#0c2b25;display:inline-flex;align-items:center;justify-content:center;font-size:12px;font-weight:700">✓</span>Liability Coverage</span><span style="display:flex;gap:10px;align-items:center;font-size:14px"><span style="width:20px;height:20px;border-radius:999px;background:#6ae2ae;color:#0c2b25;display:inline-flex;align-items:center;justify-content:center;font-size:12px;font-weight:700">✓</span>Physical Damage</span><span style="display:flex;gap:10px;align-items:center;font-size:14px"><span style="width:20px;height:20px;border-radius:999px;background:#6ae2ae;color:#0c2b25;display:inline-flex;align-items:center;justify-content:center;font-size:12px;font-weight:700">✓</span>Multiple Carriers</span><span style="display:flex;gap:10px;align-items:center;font-size:14px"><span style="width:20px;height:20px;border-radius:999px;background:#6ae2ae;color:#0c2b25;display:inline-flex;align-items:center;justify-content:center;font-size:12px;font-weight:700">✓</span>Personalized Quotes</span></div>
</div>
</div>
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:24px;text-align:center">
<div><div class="grad" style="font-family:'Rethink Sans',sans-serif;font-size:52px;font-weight:800">5,000+</div><div style="color:#c9ddd7;font-size:14px">Clients Protected</div></div>
<div><div class="grad" style="font-family:'Rethink Sans',sans-serif;font-size:52px;font-weight:800">FL • TX</div><div style="color:#c9ddd7;font-size:14px">Licensed States</div></div>
<div><div class="grad" style="font-family:'Rethink Sans',sans-serif;font-size:52px;font-weight:800">Multiple</div><div style="color:#c9ddd7;font-size:14px">Top-Rated Insurance Carriers</div></div>
<div><div class="grad" style="font-family: 'Rethink Sans',sans-serif; font-size: 52px; font-weight: 800; width: 321px">Personalized</div><div style="color:#c9ddd7;font-size:14px">Insurance Guidance</div></div>
</div>
</div>
</section>

<section style="padding:96px 0;background:#f6faf8">
<div class="wrap" style="display:flex;flex-direction:column;gap:40px">
<div style="text-align:center;display:flex;flex-direction:column;gap:14px;align-items:center">
<span class="pill">Trusted by our clients</span>
<h2 style="font-size:44px;letter-spacing:-.02em">Protection Starts With Confidence</h2>
<p style="margin:0;font-size:17px;color:#3d5a53">See why families and businesses choose Truckside for their insurance needs.</p>
</div>
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:24px">

<figure style="margin:0;background:#ffffff;border-radius:20px;padding:28px;display:flex;flex-direction:column;gap:18px;border:1px solid #e3ece9">
<span aria-label="5 out of 5 stars" role="img" style="color:#1d7a5c;letter-spacing:2px">★★★★★</span>
<blockquote style="margin:0;font-size:16px;line-height:1.55">“They compared multiple companies and found better coverage for less than I expected.”</blockquote>
<figcaption style="display:flex;gap:12px;align-items:center"><span style="width:40px;height:40px;border-radius:999px;background:#e3f8ee;color:#1d7a5c;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:13px">MG</span><span style="font-size:14px"><strong>Maria G.</strong><br><span style="color:#4a6a62;font-size:13px">Auto &amp; Home client</span></span></figcaption>
</figure>

<figure style="margin:0;background:#ffffff;border-radius:20px;padding:28px;display:flex;flex-direction:column;gap:18px;border:1px solid #e3ece9">
<span aria-label="5 out of 5 stars" role="img" style="color:#1d7a5c;letter-spacing:2px">★★★★★</span>
<blockquote style="margin:0;font-size:16px;line-height:1.55">“The team made the entire process easy and explained every detail clearly.”</blockquote>
<figcaption style="display:flex;gap:12px;align-items:center"><span style="width:40px;height:40px;border-radius:999px;background:#e3f8ee;color:#1d7a5c;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:13px">JT</span><span style="font-size:14px"><strong>James T.</strong><br><span style="color:#4a6a62;font-size:13px">Small business owner</span></span></figcaption>
</figure>

<figure style="margin:0;background:#ffffff;border-radius:20px;padding:28px;display:flex;flex-direction:column;gap:18px;border:1px solid #e3ece9">
<span aria-label="5 out of 5 stars" role="img" style="color:#1d7a5c;letter-spacing:2px">★★★★★</span>
<blockquote style="margin:0;font-size:16px;line-height:1.55">“Fast, professional, and always available whenever I have questions.”</blockquote>
<figcaption style="display:flex;gap:12px;align-items:center"><span style="width:40px;height:40px;border-radius:999px;background:#e3f8ee;color:#1d7a5c;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:13px">DR</span><span style="font-size:14px"><strong>David R.</strong><br><span style="color:#4a6a62;font-size:13px">Commercial client</span></span></figcaption>
</figure>

</div>
</div>
</section>

<section style="padding:96px 0">
<div class="wrap" style="display:flex;flex-direction:column;gap:44px">
<div style="text-align:center;display:flex;flex-direction:column;gap:14px;align-items:center">
<span class="pill">Explore our coverage</span>
<h2 style="font-size:44px;letter-spacing:-.02em;max-width:520px;line-height:1.1">Find the Coverage That Fits Your Needs</h2>
<p style="margin:0;font-size:17px;color:#3d5a53;max-width:600px;line-height:1.6">Whether you’re protecting your family, your home, your vehicle, or your business, our licensed advisors help you compare options and choose with confidence.</p>
</div>
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:24px;align-items:stretch">

<article style="position:relative;border-radius:20px;padding:28px;display:flex;flex-direction:column;gap:14px;background:#ffffff;border:1px solid #e3ece9">

<h3 style="font-size:22px">Auto Insurance</h3>
<p style="margin:0;font-size:14px;color:#3d5a53">Coverage that fits your needs and budget.</p>
<div style="display:flex;flex-direction:column;gap:10px;flex-grow:1"><span style="font-size:14px">✓ Liability Coverage</span><span style="font-size:14px">✓ Full Coverage</span><span style="font-size:14px">✓ Multiple Carriers</span><span style="font-size:14px">✓ Personalized Quotes</span></div>
<a class="btn btn-out" href="#quote">Get Quote</a>
</article>

<article style="position:relative;border-radius:20px;padding:28px;display:flex;flex-direction:column;gap:14px;background:#ffffff;border:2px solid #6ae2ae;box-shadow:0 16px 40px rgba(12,43,37,.12)">
<span style="position:absolute;top:-13px;left:50%;transform:translateX(-50%);background:#6ae2ae;color:#0c2b25;border-radius:999px;padding:5px 12px;font-size:11px;font-weight:700;letter-spacing:.08em">RECOMMENDED</span>
<h3 style="font-size:22px">Commercial Insurance</h3>
<p style="margin:0;font-size:14px;color:#3d5a53">Protection for businesses of every size.</p>
<div style="display:flex;flex-direction:column;gap:10px;flex-grow:1"><span style="font-size:14px">✓ General Liability</span><span style="font-size:14px">✓ Business Owners Policy</span><span style="font-size:14px">✓ Workers Compensation</span><span style="font-size:14px">✓ Commercial Auto</span></div>
<a class="btn" href="#quote">Get Quote</a>
</article>

<article style="position:relative;border-radius:20px;padding:28px;display:flex;flex-direction:column;gap:14px;background:#ffffff;border:1px solid #e3ece9">

<h3 style="font-size:22px">Life &amp; Health Insurance</h3>
<p style="margin:0;font-size:14px;color:#3d5a53">Security for you and your family.</p>
<div style="display:flex;flex-direction:column;gap:10px;flex-grow:1"><span style="font-size:14px">✓ Individual Plans</span><span style="font-size:14px">✓ Family Coverage</span><span style="font-size:14px">✓ Long-Term Protection</span><span style="font-size:14px">✓ Flexible Options</span></div>
<a class="btn btn-out" href="#quote">Get Quote</a>
</article>

</div>
</div>
</section>

<section id="faq" style="padding:0 0 96px">
<div class="wrap" style="max-width:860px;display:flex;flex-direction:column;gap:16px">
<div style="text-align:center;display:flex;flex-direction:column;gap:14px;align-items:center;margin-bottom:16px">
<span class="pill">Questions &amp; answers</span>
<h2 style="font-size:42px;letter-spacing:-.02em">Frequently Asked Questions</h2>
</div>
<details open style="border-bottom:1px solid #e3ece9;padding:18px 4px">
<summary style="display:flex;justify-content:space-between;align-items:center;font-weight:600;font-size:16px;cursor:pointer;min-height:32px">How do I get a quote? <span aria-hidden="true" style="width:28px;height:28px;border-radius:999px;border:1px solid #cfe0db;display:inline-flex;align-items:center;justify-content:center">−</span></summary>
<p style="margin:10px 0 0;color:#3d5a53;font-size:14px;line-height:1.6">Request a free quote online or speak with one of our licensed insurance advisors.</p>
</details>

<details style="border-bottom:1px solid #e3ece9;padding:18px 4px">
<summary style="display:flex;justify-content:space-between;align-items:center;font-weight:600;font-size:16px;cursor:pointer;min-height:32px">Can you compare multiple insurance companies? <span aria-hidden="true" style="width:28px;height:28px;border-radius:999px;border:1px solid #cfe0db;display:inline-flex;align-items:center;justify-content:center">+</span></summary>
</details>

<details style="border-bottom:1px solid #e3ece9;padding:18px 4px">
<summary style="display:flex;justify-content:space-between;align-items:center;font-weight:600;font-size:16px;cursor:pointer;min-height:32px">Can I bundle my policies? <span aria-hidden="true" style="width:28px;height:28px;border-radius:999px;border:1px solid #cfe0db;display:inline-flex;align-items:center;justify-content:center">+</span></summary>
</details>

<details style="border-bottom:1px solid #e3ece9;padding:18px 4px">
<summary style="display:flex;justify-content:space-between;align-items:center;font-weight:600;font-size:16px;cursor:pointer;min-height:32px">Do you work with businesses? <span aria-hidden="true" style="width:28px;height:28px;border-radius:999px;border:1px solid #cfe0db;display:inline-flex;align-items:center;justify-content:center">+</span></summary>
</details>

<details style="border-bottom:1px solid #e3ece9;padding:18px 4px">
<summary style="display:flex;justify-content:space-between;align-items:center;font-weight:600;font-size:16px;cursor:pointer;min-height:32px">Can I get assistance in Spanish? <span aria-hidden="true" style="width:28px;height:28px;border-radius:999px;border:1px solid #cfe0db;display:inline-flex;align-items:center;justify-content:center">+</span></summary>
</details>

</div>
</section>

<section id="quote" style="position:relative;overflow:hidden;background:#0c2b25;color:#ffffff;padding:120px 24px">
<video autoplay muted loop playsinline src="/assets/site/videos/cta-home.mp4" aria-hidden="true" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover"></video>
<div aria-hidden="true" style="position:absolute;inset:0;background:rgba(12,43,37,.72)"></div>
<div style="position:relative;max-width:720px;margin:0 auto;text-align:center;display:flex;flex-direction:column;gap:18px;align-items:center">
<h2 style="font-size:52px;letter-spacing:-.02em">Protection Starts Here</h2>
<p style="margin:0;font-size:18px;line-height:1.6;color:#c9ddd7">Whether you’re looking for personal insurance or business coverage, Truckside helps you compare trusted carriers, understand your options, and choose with confidence.</p>
<a class="btn" href="#quote">Get Your Free Quote →</a>
</div>
</section>
@endsection

@push('scripts')
@if($whatsapp)<a href="https://wa.me/{{ $whatsapp }}" style="position:fixed;right:24px;bottom:24px;display:flex;align-items:center;gap:8px;background:#25d366;color:#ffffff;border-radius:999px;padding:12px 18px;font-weight:700;font-size:14px;text-decoration:none;box-shadow:0 8px 24px rgba(0,0,0,.25)"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" aria-hidden="true"><path d="M3 21l1.6-4.6A8.5 8.5 0 1 1 8 19.6z"/></svg>WhatsApp</a>@endif
<script>window.TRUCKSIDE_DATA={"tabs": [{"n": "Owner-Operator", "t": "Owner-Operator Insurance", "d": "Drive with confidence with affordable coverage from top-rated carriers who specialize in independent truckers.", "f": ["Liability Coverage", "Physical Damage", "Multiple Carriers", "Personalized Quotes"]}, {"n": "Fleet", "t": "Fleet Insurance", "d": "Coverage that scales with your business, from a two-truck operation to a growing fleet.", "f": ["Fleet Liability", "Multi-Vehicle Discounts", "Multiple Carriers", "Personalized Quotes"]}, {"n": "Cargo", "t": "Cargo Insurance", "d": "Protect the freight you haul against loss, theft, and damage in transit.", "f": ["Cargo Coverage", "Reefer Breakdown", "Multiple Carriers", "Personalized Quotes"]}, {"n": "Physical Damage", "t": "Physical Damage Coverage", "d": "Get your truck and trailer back on the road after a collision, fire, or theft.", "f": ["Collision", "Comprehensive", "Multiple Carriers", "Personalized Quotes"]}, {"n": "General Liability", "t": "General Liability", "d": "Protect your trucking business from third-party claims, property damage, and lawsuits.", "f": ["Third-Party Liability", "Property Damage", "Multiple Carriers", "Personalized Quotes"]}, {"n": "Workers' Comp", "t": "Workers' Comp", "d": "Coverage for your drivers and staff if they're injured while on the job.", "f": ["Medical Coverage", "Lost Wages", "Multiple Carriers", "Personalized Quotes"]}], "on": "text-align:left;min-height:44px;padding:0 16px;border-radius:12px;border:0;font:500 14px Inter,sans-serif;cursor:pointer;background:#1f4a41;color:#ffffff;font-weight:700", "off": "text-align:left;min-height:44px;padding:0 16px;border-radius:12px;border:0;font:500 14px Inter,sans-serif;cursor:pointer;background:transparent;color:#c9ddd7"};</script>
@endpush
