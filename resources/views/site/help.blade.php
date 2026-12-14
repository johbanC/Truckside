@extends('site.layout')

@section('title', 'Help & Support | Truckside')
@section('active', 'help-support')

@section('content')
<section id="top" class="topo" style="position:relative;overflow:hidden;background:radial-gradient(55% 90% at 100% 10%,#1f6b55 0%,rgba(12,43,37,0) 60%),#0c2b25;color:#ffffff;padding:96px 0 104px">
<div class="wrap" style="display:flex;flex-wrap:wrap;gap:56px;align-items:center">
<div style="flex:1 1 520px;display:flex;flex-direction:column;gap:22px">
<span class="eb" style="color:#6ae2ae">Help &amp; support</span>
<h1 style="font-size:64px;line-height:1.04;letter-spacing:-.02em;font-weight:800">Real help, right when <span class="grad">you need it.</span></h1>
<p style="margin:0;font-size:18px;line-height:1.6;color:#c9ddd7;max-width:540px">Questions about a quote, an existing policy, a certificate, or a claim? Our team gives you clear answers and practical next steps—in English or Spanish.</p>
<div style="display:flex;gap:14px;flex-wrap:wrap"><a class="btn" href="{{ $telHref }}">Call Our Team →</a><a class="ghost" href="mailto:{{ $email }}">Email Support</a></div>
<span style="font-size:14px;color:#9fc0b6">Monday–Friday · 8 AM–5 PM Eastern</span>
</div>
<div style="flex:1 1 400px;background:rgba(22,63,55,.9);border:1px solid #2c5a50;border-radius:24px;padding:24px;display:flex;flex-direction:column;gap:14px">
<div style="display:flex;gap:14px;align-items:center;background:rgba(12,43,37,.6);border-radius:16px;padding:18px">
<span style="width:44px;height:44px;border-radius:12px;background:#6ae2ae;display:flex;align-items:center;justify-content:center;flex:none"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#0c2b25" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"></path></svg></span>
<span style="display:flex;flex-direction:column"><span style="font-size:12px;color:#9fc0b6">Phone</span><strong style="font-family:'Rethink Sans',sans-serif;font-size:24px">{{ $phoneText }}</strong></span>
</div>
<div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px">
<div style="background:rgba(12,43,37,.6);border-radius:16px;padding:16px"><span class="eb" style="color:#6ae2ae;font-size:11px">Email</span><div style="font-size:14px;font-weight:600;margin-top:6px">{{ $email }}</div></div>
<div style="background:rgba(12,43,37,.6);border-radius:16px;padding:16px"><span class="eb" style="color:#6ae2ae;font-size:11px">Business hours</span><div style="font-size:14px;font-weight:600;margin-top:6px">Monday–Friday · 8 AM–5 PM Eastern</div></div>
</div>
@if($whatsapp)<a href="https://wa.me/{{ $whatsapp }}" style="display:flex;justify-content:center;align-items:center;gap:8px;min-height:48px;border-radius:999px;background:#25d366;color:#ffffff;font-weight:700;font-size:14px;text-decoration:none">Chat on WhatsApp</a>@endif
</div>
</div>
</section>

<section style="padding:104px 0">
<div class="wrap" style="display:flex;flex-direction:column;gap:48px">
<div style="text-align:center;display:flex;flex-direction:column;gap:16px;align-items:center">
<span class="eb">How can we help?</span>
<h2 style="font-size:48px;line-height:1.08;letter-spacing:-.02em">Choose the support you need.</h2>
<p style="margin:0;font-size:17px;color:#3d5a53;max-width:600px;line-height:1.6">Start with the option that best matches your request. Every path connects you with a real Truckside advisor.</p>
</div>
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(340px,1fr));gap:24px">

<article style="background:#f4f8f6;border:1px solid #e3ece9;border-radius:20px;padding:28px;display:flex;flex-direction:column;gap:12px">
<span style="width:48px;height:48px;border-radius:12px;background:#0c2b25;display:flex;align-items:center;justify-content:center"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#6ae2ae" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 3H6v18h12V7zM14 3v4h4M9 13h6M12 10v6"></path></svg></span>
<h3 style="font-size:20px">Get a New Quote</h3>
<p style="margin:0;font-size:15px;line-height:1.6;color:#3d5a53;flex-grow:1">Compare coverage from trusted carriers for commercial trucking, health, or life insurance.</p>
<a href="/get-quote" style="font-weight:700;font-size:14px;text-decoration:none;color:#1d7a5c">Start your quote →</a>
</article>

<article style="background:#f4f8f6;border:1px solid #e3ece9;border-radius:20px;padding:28px;display:flex;flex-direction:column;gap:12px">
<span style="width:48px;height:48px;border-radius:12px;background:#0c2b25;display:flex;align-items:center;justify-content:center"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#6ae2ae" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 6h16v12H4zM4 7l8 6 8-6"></path></svg></span>
<h3 style="font-size:20px">Policy Support</h3>
<p style="margin:0;font-size:15px;line-height:1.6;color:#3d5a53;flex-grow:1">Ask about coverage, billing, renewals, policy changes, or documents for an active policy.</p>
<a href="mailto:{{ $email }}" style="font-weight:700;font-size:14px;text-decoration:none;color:#1d7a5c">Email support →</a>
</article>

<article style="background:#f4f8f6;border:1px solid #e3ece9;border-radius:20px;padding:28px;display:flex;flex-direction:column;gap:12px">
<span style="width:48px;height:48px;border-radius:12px;background:#0c2b25;display:flex;align-items:center;justify-content:center"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#6ae2ae" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 3H6v18h12V7zM14 3v4h4M9 13l2 2 4-4"></path></svg></span>
<h3 style="font-size:20px">Certificate of Insurance</h3>
<p style="margin:0;font-size:15px;line-height:1.6;color:#3d5a53;flex-grow:1">Request COI guidance and help keeping broker, shipper, or terminal requirements moving.</p>
<a href="mailto:{{ $email }}" style="font-weight:700;font-size:14px;text-decoration:none;color:#1d7a5c">Request COI help →</a>
</article>

<article style="background:#f4f8f6;border:1px solid #e3ece9;border-radius:20px;padding:28px;display:flex;flex-direction:column;gap:12px">
<span style="width:48px;height:48px;border-radius:12px;background:#0c2b25;display:flex;align-items:center;justify-content:center"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#6ae2ae" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3l8 3v6c0 4.5-3.4 8.2-8 9-4.6-.8-8-4.5-8-9V6zM12 8v4M12 16h.01"></path></svg></span>
<h3 style="font-size:20px">Claims Guidance</h3>
<p style="margin:0;font-size:15px;line-height:1.6;color:#3d5a53;flex-grow:1">Get practical help understanding the claim process and what information to prepare.</p>
<a href="#claims" style="font-weight:700;font-size:14px;text-decoration:none;color:#1d7a5c">View claim steps →</a>
</article>

<article style="background:#f4f8f6;border:1px solid #e3ece9;border-radius:20px;padding:28px;display:flex;flex-direction:column;gap:12px">
<span style="width:48px;height:48px;border-radius:12px;background:#0c2b25;display:flex;align-items:center;justify-content:center"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#6ae2ae" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18v12H3zM3 10h18M7 15h4"></path></svg></span>
<h3 style="font-size:20px">Down Payment / Payment</h3>
<p style="margin:0;font-size:15px;line-height:1.6;color:#3d5a53;flex-grow:1">Pay a Truckside quote, invoice, or policy reference securely by card or eligible US bank account.</p>
<a href="#top" style="font-weight:700;font-size:14px;text-decoration:none;color:#1d7a5c">Go to payment →</a>
</article>

</div>
</div>
</section>

<section id="claims" class="carbon" style="background:#0c2b25;color:#ffffff;padding:104px 0">
<div class="wrap" style="display:flex;flex-wrap:wrap;gap:56px;align-items:center">
<div style="flex:1 1 380px;display:flex;flex-direction:column;gap:18px">
<span class="eb" style="color:#6ae2ae">Claims guidance</span>
<h2 style="font-size:48px;line-height:1.08;letter-spacing:-.02em">When something happens, start here.</h2>
<p style="margin:0;font-size:17px;line-height:1.65;color:#c9ddd7">If anyone is in immediate danger, contact emergency services first. Then document the incident and notify the insurance carrier listed on your policy. Truckside can help you understand the next steps.</p>
<a class="btn" href="{{ $telHref }}" style="align-self:flex-start">Call for guidance</a>
</div>
<ol style="flex:1 1 520px;margin:0;padding:24px;list-style:none;display:flex;flex-direction:column;gap:12px;background:rgba(22,63,55,.85);border:1px solid #1f4a41;border-radius:20px">

<li style="display:flex;gap:14px;align-items:center;background:rgba(12,43,37,.6);border-radius:12px;padding:14px 16px;font-size:15px;font-weight:600"><span style="width:30px;height:30px;border-radius:999px;background:#6ae2ae;color:#0c2b25;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:14px;flex:none">1</span>Prioritize safety and call 911 when necessary.</li>

<li style="display:flex;gap:14px;align-items:center;background:rgba(12,43,37,.6);border-radius:12px;padding:14px 16px;font-size:15px;font-weight:600"><span style="width:30px;height:30px;border-radius:999px;background:#6ae2ae;color:#0c2b25;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:14px;flex:none">2</span>Photograph the scene, damage, and relevant documents.</li>

<li style="display:flex;gap:14px;align-items:center;background:rgba(12,43,37,.6);border-radius:12px;padding:14px 16px;font-size:15px;font-weight:600"><span style="width:30px;height:30px;border-radius:999px;background:#6ae2ae;color:#0c2b25;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:14px;flex:none">3</span>Collect names, contact details, and incident information.</li>

<li style="display:flex;gap:14px;align-items:center;background:rgba(12,43,37,.6);border-radius:12px;padding:14px 16px;font-size:15px;font-weight:600"><span style="width:30px;height:30px;border-radius:999px;background:#6ae2ae;color:#0c2b25;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:14px;flex:none">4</span>Report the claim to your carrier and keep the claim number.</li>

<li style="display:flex;gap:14px;align-items:center;background:rgba(12,43,37,.6);border-radius:12px;padding:14px 16px;font-size:15px;font-weight:600"><span style="width:30px;height:30px;border-radius:999px;background:#6ae2ae;color:#0c2b25;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:14px;flex:none">5</span>Contact Truckside if you need help navigating the process.</li>

</ol>
</div>
</section>

<section id="contact" style="padding:104px 0;background:#f4f8f6">
<div class="wrap" style="display:flex;flex-wrap:wrap;gap:56px;align-items:center">
<div style="flex:1 1 380px;display:flex;flex-direction:column;gap:18px">
<span class="eb">Contact Truckside</span>
<h2 style="font-size:48px;line-height:1.08;letter-spacing:-.02em">A real person is ready to help.</h2>
<p style="margin:0;font-size:17px;line-height:1.65;color:#3d5a53">Contact our support team for policy questions, documentation, COIs, claims guidance, or help choosing the right next step.</p>
<div style="display:flex;gap:12px;align-items:center;background:#e3f8ee;border-radius:14px;padding:14px 18px;font-size:14px;font-weight:600;color:#1d5c4f"><span style="font-weight:800">✓</span>Messages received during business hours are typically answered the same day.</div>
</div>
<div style="flex:1 1 520px;display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px">
<div class="ccard"><span class="eb" style="font-size:11px">Phone</span><a href="{{ $telHref }}" style="font-size:17px;font-weight:700;text-decoration:none">{{ $phoneText }}</a></div>
<div class="ccard"><span class="eb" style="font-size:11px">Email</span><a href="mailto:{{ $email }}" style="font-size:17px;font-weight:700;text-decoration:none">{{ $email }}</a></div>
<div class="ccard"><span class="eb" style="font-size:11px">Business hours</span><span style="font-size:15px;font-weight:700">Monday–Friday · 8 AM–5 PM Eastern</span></div>
<div class="ccard"><span class="eb" style="font-size:11px">Mailing address</span><span style="font-size:15px;font-weight:700">28 W Flagler St, Suite 300B #336, Miami, FL 33130</span></div>
</div>
</div>
</section>

<section id="faq" style="padding:104px 0">
<div class="wrap" style="max-width:860px;display:flex;flex-direction:column;gap:12px">
<div style="text-align:center;display:flex;flex-direction:column;gap:14px;align-items:center;margin-bottom:20px">
<span class="eb">Frequently asked questions</span>
<h2 style="font-size:44px;letter-spacing:-.02em">Quick answers before you contact us.</h2>
</div>

<details open style="border-bottom:1px solid #e3ece9;padding:18px 4px">
<summary style="display:flex;justify-content:space-between;align-items:center;gap:16px;font-weight:600;font-size:16px;cursor:pointer;min-height:32px">How do I request a free quote? <span aria-hidden="true" style="width:28px;height:28px;border-radius:999px;border:1px solid #cfe0db;display:inline-flex;align-items:center;justify-content:center;flex:none">+</span></summary>
<p style="margin:10px 0 0;color:#3d5a53;font-size:15px;line-height:1.6">Open the Get a Quote page and select commercial truck, health, or life insurance. Complete the secure form and a Truckside advisor will follow up with you.</p>
</details>

<details style="border-bottom:1px solid #e3ece9;padding:18px 4px">
<summary style="display:flex;justify-content:space-between;align-items:center;gap:16px;font-weight:600;font-size:16px;cursor:pointer;min-height:32px">Can Truckside help me understand my current policy? <span aria-hidden="true" style="width:28px;height:28px;border-radius:999px;border:1px solid #cfe0db;display:inline-flex;align-items:center;justify-content:center;flex:none">+</span></summary>
<p style="margin:10px 0 0;color:#3d5a53;font-size:15px;line-height:1.6">Yes. Contact support with your name, carrier, and policy number if available. We can explain coverage and help identify the correct next step.</p>
</details>

<details style="border-bottom:1px solid #e3ece9;padding:18px 4px">
<summary style="display:flex;justify-content:space-between;align-items:center;gap:16px;font-weight:600;font-size:16px;cursor:pointer;min-height:32px">How do I request help with a certificate of insurance? <span aria-hidden="true" style="width:28px;height:28px;border-radius:999px;border:1px solid #cfe0db;display:inline-flex;align-items:center;justify-content:center;flex:none">+</span></summary>
<p style="margin:10px 0 0;color:#3d5a53;font-size:15px;line-height:1.6">Email {{ $email }} with your policy information and the certificate holder requirements. Include any deadline so our team can prioritize the request correctly.</p>
</details>

<details style="border-bottom:1px solid #e3ece9;padding:18px 4px">
<summary style="display:flex;justify-content:space-between;align-items:center;gap:16px;font-weight:600;font-size:16px;cursor:pointer;min-height:32px">What should I do first after an accident or loss? <span aria-hidden="true" style="width:28px;height:28px;border-radius:999px;border:1px solid #cfe0db;display:inline-flex;align-items:center;justify-content:center;flex:none">+</span></summary>
<p style="margin:10px 0 0;color:#3d5a53;font-size:15px;line-height:1.6">Make sure everyone is safe, contact emergency services when needed, document the incident, and report the claim to the carrier shown on your policy. Truckside can then help you navigate the process.</p>
</details>

<details style="border-bottom:1px solid #e3ece9;padding:18px 4px">
<summary style="display:flex;justify-content:space-between;align-items:center;gap:16px;font-weight:600;font-size:16px;cursor:pointer;min-height:32px">Is support available in Spanish? <span aria-hidden="true" style="width:28px;height:28px;border-radius:999px;border:1px solid #cfe0db;display:inline-flex;align-items:center;justify-content:center;flex:none">+</span></summary>
<p style="margin:10px 0 0;color:#3d5a53;font-size:15px;line-height:1.6">Yes. Our bilingual team can assist you in English or Spanish with quotes, policy questions, documents, and general guidance.</p>
</details>

<details style="border-bottom:1px solid #e3ece9;padding:18px 4px">
<summary style="display:flex;justify-content:space-between;align-items:center;gap:16px;font-weight:600;font-size:16px;cursor:pointer;min-height:32px">How quickly will I receive a response? <span aria-hidden="true" style="width:28px;height:28px;border-radius:999px;border:1px solid #cfe0db;display:inline-flex;align-items:center;justify-content:center;flex:none">+</span></summary>
<p style="margin:10px 0 0;color:#3d5a53;font-size:15px;line-height:1.6">Messages received during normal business hours are typically answered the same day. Urgent claim events should also be reported directly to your insurance carrier.</p>
</details>

</div>
</section>

<section id="quote" class="metal" style="background:#0c2b25;padding:104px 24px">
<div style="position:relative;max-width:720px;margin:0 auto;text-align:center;display:flex;flex-direction:column;gap:18px;align-items:center">
<h2 style="font-size:48px;line-height:1.1;letter-spacing:-.02em;color:#ffffff">Need coverage instead of support?</h2>
<p style="margin:0;font-size:18px;line-height:1.6;color:#c9ddd7">Start a free, no-obligation quote and let our advisors compare options for you.</p>
<div style="display:flex;gap:14px;flex-wrap:wrap;justify-content:center"><a class="btn" href="/get-quote">Get Your Free Quote →</a><a class="ghost" href="{{ $telHref }}">Talk With Our Team</a></div>
</div>
</section>
@endsection

@push('scripts')
@if($whatsapp)<a href="https://wa.me/{{ $whatsapp }}" style="position:fixed;right:24px;bottom:24px;display:flex;align-items:center;gap:8px;background:#25d366;color:#ffffff;border-radius:999px;padding:12px 18px;font-weight:700;font-size:14px;text-decoration:none;box-shadow:0 8px 24px rgba(0,0,0,.25)"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" aria-hidden="true"><path d="M3 21l1.6-4.6A8.5 8.5 0 1 1 8 19.6z"></path></svg>WhatsApp</a>@endif
@endpush
