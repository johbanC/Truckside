@extends('site.layout')

@section('title', 'Get a Free Commercial Truck Insurance Quote | Truckside')
@section('active', 'get-quote')

@section('content')
<section id="top" class="topo" style="position:relative;overflow:hidden;background:radial-gradient(55% 90% at 100% 10%,#1f6b55 0%,rgba(12,43,37,0) 60%),#0c2b25;color:#ffffff;padding:96px 0 112px">
<div class="wrap" style="display:flex;flex-wrap:wrap;gap:56px;align-items:center">
<div style="flex:1 1 560px;display:flex;flex-direction:column;gap:20px">
<span class="eb" style="color:#6ae2ae">Free personalized quote</span>
<h1 style="font-size:64px;line-height:1.04;letter-spacing:-.02em;font-weight:800">Protect what matters with a quote built for <span class="grad">you.</span></h1>
<span style="font-size:13px;font-weight:700;letter-spacing:.08em;color:#ffffff">COMMERCIAL TRUCK INSURANCE • HEALTH INSURANCE • LIFE INSURANCE</span>
<p style="margin:0;font-size:17px;line-height:1.65;color:#c9ddd7;max-width:560px">At Truckside, we believe protecting what matters most should be simple, transparent, and stress-free. Our experienced insurance advisors compare options from more than 35 top-rated carriers to deliver coverage that fits your business or personal needs at the best possible value.</p>
<div style="display:flex;gap:18px;flex-wrap:wrap;align-items:center"><a class="btn" href="#form">Get Started →</a><span style="font-size:14px;color:#9fc0b6;max-width:300px;line-height:1.5">No obligation. No sales pressure. Just clear, expert guidance tailored to you.</span></div>
</div>
<div style="flex:1 1 360px;background:rgba(22,63,55,.9);border:1px solid #2c5a50;border-radius:24px;padding:36px;display:flex;flex-direction:column;gap:14px">
<span style="width:48px;height:48px;border-radius:12px;border:1px solid #6ae2ae;display:flex;align-items:center;justify-content:center"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#6ae2ae" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3l8 3v6c0 4.5-3.4 8.2-8 9-4.6-.8-8-4.5-8-9V6zM9 12l2 2 4-4"></path></svg></span>
<span class="grad" style="font-family:'Rethink Sans',sans-serif;font-size:56px;font-weight:800;line-height:1">35+</span>
<strong style="font-size:17px">trusted carriers</strong>
<p style="margin:0;font-size:14px;line-height:1.6;color:#c9ddd7">One experienced team comparing options for your business and your family.</p>
<div style="display:flex;gap:8px;flex-wrap:wrap"><span style="border:1px solid #2c5a50;border-radius:999px;padding:6px 12px;font-size:12px;color:#c9ddd7">Commercial Truck</span><span style="border:1px solid #2c5a50;border-radius:999px;padding:6px 12px;font-size:12px;color:#c9ddd7">Health Insurance</span><span style="border:1px solid #2c5a50;border-radius:999px;padding:6px 12px;font-size:12px;color:#c9ddd7">Life Insurance</span></div>
</div>
</div>
</section>

<section id="form" style="padding:104px 0;background:#f4f8f6">
<div class="wrap" style="max-width:960px;display:flex;flex-direction:column;gap:32px">
<div style="text-align:center;display:flex;flex-direction:column;gap:14px;align-items:center">
<span class="eb">Start your quote</span>
<h2 style="font-size:44px;letter-spacing:-.02em">Choose Your Insurance Type</h2>
<p style="margin:0;font-size:17px;color:#3d5a53">Select the type of insurance you need and complete the secure form below.</p>
</div>
<div role="tablist" aria-label="Insurance type" style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:8px;background:#0c2b25;border-radius:18px;padding:8px">

<button type="button" class="js-qtab" data-i="0" role="tab" aria-selected="true" style="min-height:52px;border-radius:12px;border:0;font:600 14px Inter,sans-serif;cursor:pointer;background:#6ae2ae;color:#0c2b25;font-weight:700">Commercial Truck</button>

<button type="button" class="js-qtab" data-i="1" role="tab" aria-selected="false" style="min-height:52px;border-radius:12px;border:0;font:600 14px Inter,sans-serif;cursor:pointer;background:transparent;color:#c9ddd7">Health Insurance</button>

<button type="button" class="js-qtab" data-i="2" role="tab" aria-selected="false" style="min-height:52px;border-radius:12px;border:0;font:600 14px Inter,sans-serif;cursor:pointer;background:transparent;color:#c9ddd7">Life Insurance</button>

</div>
<form method="POST" action="/leads/quote" style="background:#ffffff;border:1px solid #e3ece9;border-radius:24px;padding:36px;display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:18px 20px;box-shadow:0 24px 48px rgba(12,43,37,.08)">
@csrf
<input type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true" style="position:absolute;left:-9999px">
<input type="hidden" name="type" id="lead-type" value="Commercial Truck">
<div style="grid-column:1 / -1;display:flex;gap:12px;align-items:center;padding-bottom:16px;border-bottom:1px solid #e3ece9"><span style="width:30px;height:30px;border-radius:999px;background:#6ae2ae;display:flex;align-items:center;justify-content:center;font-weight:800">✓</span><h3 style="font-size:20px"><span id="qtype">Commercial Truck</span></h3></div>
<label class="fld">Full name *<input name="full_name" required class="inp" type="text"></label>
<label class="fld">Phone number *<input name="phone" required class="inp" type="tel"></label>
<label class="fld">Email address *<input name="email" required class="inp" type="email"></label>
<label class="fld">State of operation *<select name="state" required class="inp"><option value="">Select an option</option><option>FL</option><option>TX</option></select></label>
<div class="q-fields" data-show="0" style="display:contents">
<label class="fld">Company name (optional)<input name="company" class="inp" type="text"></label>
<label class="fld">Type of operation *<select name="operation_type" class="inp"><option value="">Select an option</option><option>Owner-operator</option><option>Fleet</option><option>New Venture</option></select></label>
<label class="fld">Number of trucks / trailers *<select name="fleet_size" class="inp"><option value="">Select an option</option><option>1</option><option>2–4</option><option>5–10</option><option>11 or more</option></select></label>
<label class="fld">Preferred language<select name="language" class="inp"><option value="">Select an option</option><option>Español</option><option>English</option></select></label>
</div>
<div class="q-fields" data-show="1" style="display:none">
<label class="fld">Household size *<select name="household_size" class="inp"><option value="">Select an option</option><option>1</option><option>2</option><option>3</option><option>4</option><option>5 or more</option></select></label>
</div>
<div class="q-fields" data-show="2" style="display:none">
<label class="fld">Desired coverage amount *<select name="coverage_amount" class="inp"><option value="">Select an option</option><option>$50,000–$100,000</option><option>$100,001–$250,000</option><option>$250,001–$500,000</option><option>$500,001 or more</option></select></label>
</div>
<label class="fld">Best time to contact you<select name="best_time" class="inp"><option value="">Select an option</option><option>Morning</option><option>Afternoon</option><option>Evening</option></select></label>
<label class="fld">Preferred contact method<select name="contact_method" class="inp"><option value="">Select an option</option><option>Phone call</option><option>Email</option></select></label>
<div class="q-fields" data-show="0" style="display:contents">
<fieldset style="grid-column:1 / -1;border:0;margin:0;padding:0;display:flex;flex-direction:column;gap:10px">
<legend style="font-size:13px;font-weight:600;margin-bottom:10px">Coverages to review (optional)</legend>
<div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px">
<label class="chk"><input type="checkbox" name="coverages[]" value="Liability" style="width:18px;height:18px;accent-color:#1d7a5c">Liability</label><label class="chk"><input type="checkbox" name="coverages[]" value="Motor Truck Cargo (MTC)" style="width:18px;height:18px;accent-color:#1d7a5c">Motor Truck Cargo (MTC)</label><label class="chk"><input type="checkbox" name="coverages[]" value="Bobtail / Non-Trucking Liability" style="width:18px;height:18px;accent-color:#1d7a5c">Bobtail / Non-Trucking Liability</label><label class="chk"><input type="checkbox" name="coverages[]" value="Umbrella / Excess" style="width:18px;height:18px;accent-color:#1d7a5c">Umbrella / Excess</label><label class="chk"><input type="checkbox" name="coverages[]" value="Physical Damage (PD)" style="width:18px;height:18px;accent-color:#1d7a5c">Physical Damage (PD)</label><label class="chk"><input type="checkbox" name="coverages[]" value="Trailer Interchange (TI)" style="width:18px;height:18px;accent-color:#1d7a5c">Trailer Interchange (TI)</label><label class="chk"><input type="checkbox" name="coverages[]" value="General Liability" style="width:18px;height:18px;accent-color:#1d7a5c">General Liability</label><label class="chk"><input type="checkbox" name="coverages[]" value="Workers' Compensation" style="width:18px;height:18px;accent-color:#1d7a5c">Workers' Compensation</label>
</div>
</fieldset>
</div>
<label style="grid-column:1 / -1;display:flex;gap:10px;align-items:flex-start;font-size:13px;color:#3d5a53;line-height:1.5"><input type="checkbox" name="consent" value="1" required style="width:18px;height:18px;margin-top:1px;accent-color:#1d7a5c">I authorize Truckside to contact me about this quote request. I am not subscribing to promotional SMS campaigns.</label>
<button type="submit" class="btn" style="grid-column:1 / -1;width:100%">Request my quote</button>
<span style="grid-column:1 / -1;font-size:12px;color:#4a6a62">Submitting this form does not activate a policy or guarantee a price. <a href="/privacy-policy" style="color:#1d7a5c">Privacy Policy</a></span>
</form>
</div>
</section>

<section style="padding:104px 0">
<div class="wrap" style="display:flex;flex-wrap:wrap;gap:56px;align-items:center">
<div style="flex:1 1 340px;display:flex;flex-direction:column;gap:18px">
<span class="eb">The Truckside difference</span>
<h2 style="font-size:48px;line-height:1.08;letter-spacing:-.02em">Why choose Truckside?</h2>
<p style="margin:0;font-size:17px;line-height:1.65;color:#3d5a53">Traditional agencies move slowly. We don’t. Our process is built to make insurance clearer and faster.</p>
</div>
<div style="flex:1 1 600px;display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:20px">

<article style="background:#f4f8f6;border:1px solid #e3ece9;border-radius:20px;padding:26px;display:flex;flex-direction:column;gap:10px">
<span style="width:44px;height:44px;border-radius:12px;background:#0c2b25;display:flex;align-items:center;justify-content:center"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#6ae2ae" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3l2.6 5.6 6 .7-4.5 4.1 1.2 6-5.3-3-5.3 3 1.2-6L3.4 9.3l6-.7z"></path></svg></span>
<h3 style="font-size:18px">Top-Rated Carriers</h3>
<p style="margin:0;font-size:14px;line-height:1.6;color:#3d5a53">Access to more than 35 respected national insurance carriers.</p>
</article>

<article style="background:#f4f8f6;border:1px solid #e3ece9;border-radius:20px;padding:26px;display:flex;flex-direction:column;gap:10px">
<span style="width:44px;height:44px;border-radius:12px;background:#0c2b25;display:flex;align-items:center;justify-content:center"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#6ae2ae" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M13 3L4 14h7l-1 7 9-11h-7z"></path></svg></span>
<h3 style="font-size:18px">Fast Comparison</h3>
<p style="margin:0;font-size:14px;line-height:1.6;color:#3d5a53">A multi-quote comparison system built to find the right value.</p>
</article>

<article style="background:#f4f8f6;border:1px solid #e3ece9;border-radius:20px;padding:26px;display:flex;flex-direction:column;gap:10px">
<span style="width:44px;height:44px;border-radius:12px;background:#0c2b25;display:flex;align-items:center;justify-content:center"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#6ae2ae" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM4 21c0-4 3.6-6 8-6s8 2 8 6"></path></svg></span>
<h3 style="font-size:18px">Expert Advisors</h3>
<p style="margin:0;font-size:14px;line-height:1.6;color:#3d5a53">Licensed advisors with deep industry expertise and clear answers.</p>
</article>

<article style="background:#f4f8f6;border:1px solid #e3ece9;border-radius:20px;padding:26px;display:flex;flex-direction:column;gap:10px">
<span style="width:44px;height:44px;border-radius:12px;background:#0c2b25;display:flex;align-items:center;justify-content:center"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#6ae2ae" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 3h10v18H7zM11 18h2"></path></svg></span>
<h3 style="font-size:18px">Digital-First</h3>
<p style="margin:0;font-size:14px;line-height:1.6;color:#3d5a53">A fully digital experience, always human when you need it.</p>
</article>

</div>
</div>
</section>

<section class="carbon" style="background:#0c2b25;color:#ffffff;padding:80px 0">
<div class="wrap" style="display:flex;flex-wrap:wrap;gap:40px;align-items:center">
<div style="flex:1 1 400px;display:flex;flex-direction:column;gap:14px">
<span class="eb" style="color:#6ae2ae">We are here to help</span>
<h2 style="font-size:40px;letter-spacing:-.02em">Still have questions?</h2>
<p style="margin:0;font-size:16px;line-height:1.6;color:#c9ddd7">Talk with our team before you begin or whenever you need help with the form.</p>
</div>
<div style="flex:1 1 520px;display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px">
<a href="{{ $telHref }}" style="background:rgba(22,63,55,.85);border:1px solid #2c5a50;border-radius:14px;padding:18px 20px;color:#ffffff;font-weight:700;text-decoration:none">{{ $phone ? 'Call '.$phone : 'Email us' }}</a>
<a href="mailto:{{ $email }}" style="background:rgba(22,63,55,.85);border:1px solid #2c5a50;border-radius:14px;padding:18px 20px;color:#ffffff;font-weight:700;text-decoration:none">{{ $email }}</a>
<span style="background:rgba(22,63,55,.85);border:1px solid #2c5a50;border-radius:14px;padding:18px 20px;font-size:14px;color:#c9ddd7">Monday–Friday · 8 AM–5 PM Eastern</span>
<span style="background:rgba(22,63,55,.85);border:1px solid #2c5a50;border-radius:14px;padding:18px 20px;font-size:14px;color:#c9ddd7">28 W Flagler St, Suite 300B #336, Miami, FL 33130</span>
</div>
</div>
</section>
@endsection

@push('scripts')
@if($whatsapp)<a href="https://wa.me/{{ $whatsapp }}" style="position:fixed;right:24px;bottom:24px;display:flex;align-items:center;gap:8px;background:#25d366;color:#ffffff;border-radius:999px;padding:12px 18px;font-weight:700;font-size:14px;text-decoration:none;box-shadow:0 8px 24px rgba(0,0,0,.25)"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" aria-hidden="true"><path d="M3 21l1.6-4.6A8.5 8.5 0 1 1 8 19.6z"></path></svg>WhatsApp</a>@endif
<script>window.TRUCKSIDE_DATA={"on": "min-height:52px;border-radius:12px;border:0;font:600 14px Inter,sans-serif;cursor:pointer;background:#6ae2ae;color:#0c2b25;font-weight:700", "off": "min-height:52px;border-radius:12px;border:0;font:600 14px Inter,sans-serif;cursor:pointer;background:transparent;color:#c9ddd7", "names": ["Commercial Truck", "Health Insurance", "Life Insurance"]};</script>
@endpush
