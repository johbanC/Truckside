@extends('site.layout')

@section('title', 'Help & Support | Truckside')
@section('active', 'help-support')

@section('content')
<section id="top" class="topo" style="position:relative;overflow:hidden;background:radial-gradient(55% 90% at 100% 10%,#1f6b55 0%,rgba(12,43,37,0) 60%),#0c2b25;color:#ffffff;padding:96px 0 104px">
<div class="wrap" style="display:flex;flex-wrap:wrap;gap:56px;align-items:center">
<div style="flex:1 1 520px;display:flex;flex-direction:column;gap:22px">
<span class="eb" style="color:#6ae2ae">{!! st('help.help-support') !!}</span>
<h1 style="font-size:64px;line-height:1.04;letter-spacing:-.02em;font-weight:800">{!! st('help.real-help-right-when') !!} <span class="grad">{!! st('help.you-need-it') !!}</span></h1>
<p style="margin:0;font-size:18px;line-height:1.6;color:#c9ddd7;max-width:540px">{!! st('help.questions-about-a-quote-an') !!}</p>
<div style="display:flex;gap:14px;flex-wrap:wrap"><a class="btn" href="{{ $telHref }}">{!! st('help.call-our-team') !!}</a><a class="ghost" href="mailto:{{ $email }}">{!! st('help.email-support') !!}</a></div>
<span style="font-size:14px;color:#9fc0b6">{!! st('help.monday-friday-8-am-5') !!}</span>
</div>
<div style="flex:1 1 400px;background:rgba(22,63,55,.9);border:1px solid #2c5a50;border-radius:24px;padding:24px;display:flex;flex-direction:column;gap:14px">
<div style="display:flex;gap:14px;align-items:center;background:rgba(12,43,37,.6);border-radius:16px;padding:18px">
<span style="width:44px;height:44px;border-radius:12px;background:#6ae2ae;display:flex;align-items:center;justify-content:center;flex:none"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#0c2b25" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"></path></svg></span>
<span style="display:flex;flex-direction:column"><span style="font-size:12px;color:#9fc0b6">{!! st('help.phone') !!}</span><strong style="font-family:'Rethink Sans',sans-serif;font-size:24px">{{ $phoneText }}</strong></span>
</div>
<div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px">
<div style="background:rgba(12,43,37,.6);border-radius:16px;padding:16px"><span class="eb" style="color:#6ae2ae;font-size:11px">{!! st('help.email') !!}</span><div style="font-size:14px;font-weight:600;margin-top:6px">{{ $email }}</div></div>
<div style="background:rgba(12,43,37,.6);border-radius:16px;padding:16px"><span class="eb" style="color:#6ae2ae;font-size:11px">{!! st('help.business-hours') !!}</span><div style="font-size:14px;font-weight:600;margin-top:6px">{!! st('help.monday-friday-8-am-5') !!}</div></div>
</div>
@if($whatsapp)<a href="https://wa.me/{{ $whatsapp }}" style="display:flex;justify-content:center;align-items:center;gap:8px;min-height:48px;border-radius:999px;background:#25d366;color:#ffffff;font-weight:700;font-size:14px;text-decoration:none">Chat on WhatsApp</a>@endif
</div>
</div>
</section>

<section style="padding:104px 0">
<div class="wrap" style="display:flex;flex-direction:column;gap:48px">
<div style="text-align:center;display:flex;flex-direction:column;gap:16px;align-items:center">
<span class="eb">{!! st('help.how-can-we-help') !!}</span>
<h2 style="font-size:48px;line-height:1.08;letter-spacing:-.02em">{!! st('help.choose-the-support-you-need') !!}</h2>
<p style="margin:0;font-size:17px;color:#3d5a53;max-width:600px;line-height:1.6">{!! st('help.start-with-the-option-that') !!}</p>
</div>
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(340px,1fr));gap:24px">

<article style="background:#f4f8f6;border:1px solid #e3ece9;border-radius:20px;padding:28px;display:flex;flex-direction:column;gap:12px">
<span style="width:48px;height:48px;border-radius:12px;background:#0c2b25;display:flex;align-items:center;justify-content:center"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#6ae2ae" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 3H6v18h12V7zM14 3v4h4M9 13h6M12 10v6"></path></svg></span>
<h3 style="font-size:20px">{!! st('help.get-a-new-quote') !!}</h3>
<p style="margin:0;font-size:15px;line-height:1.6;color:#3d5a53;flex-grow:1">{!! st('help.compare-coverage-from-trusted-carrie') !!}</p>
<a href="/get-quote" style="font-weight:700;font-size:14px;text-decoration:none;color:#1d7a5c">{!! st('help.start-your-quote') !!}</a>
</article>

<article style="background:#f4f8f6;border:1px solid #e3ece9;border-radius:20px;padding:28px;display:flex;flex-direction:column;gap:12px">
<span style="width:48px;height:48px;border-radius:12px;background:#0c2b25;display:flex;align-items:center;justify-content:center"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#6ae2ae" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 6h16v12H4zM4 7l8 6 8-6"></path></svg></span>
<h3 style="font-size:20px">{!! st('help.policy-support') !!}</h3>
<p style="margin:0;font-size:15px;line-height:1.6;color:#3d5a53;flex-grow:1">{!! st('help.ask-about-coverage-billing-renewals') !!}</p>
<a href="mailto:{{ $email }}" style="font-weight:700;font-size:14px;text-decoration:none;color:#1d7a5c">{!! st('help.email-support-2') !!}</a>
</article>

<article style="background:#f4f8f6;border:1px solid #e3ece9;border-radius:20px;padding:28px;display:flex;flex-direction:column;gap:12px">
<span style="width:48px;height:48px;border-radius:12px;background:#0c2b25;display:flex;align-items:center;justify-content:center"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#6ae2ae" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 3H6v18h12V7zM14 3v4h4M9 13l2 2 4-4"></path></svg></span>
<h3 style="font-size:20px">{!! st('help.certificate-of-insurance') !!}</h3>
<p style="margin:0;font-size:15px;line-height:1.6;color:#3d5a53;flex-grow:1">{!! st('help.request-coi-guidance-and-help') !!}</p>
<a href="mailto:{{ $email }}" style="font-weight:700;font-size:14px;text-decoration:none;color:#1d7a5c">{!! st('help.request-coi-help') !!}</a>
</article>

<article style="background:#f4f8f6;border:1px solid #e3ece9;border-radius:20px;padding:28px;display:flex;flex-direction:column;gap:12px">
<span style="width:48px;height:48px;border-radius:12px;background:#0c2b25;display:flex;align-items:center;justify-content:center"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#6ae2ae" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3l8 3v6c0 4.5-3.4 8.2-8 9-4.6-.8-8-4.5-8-9V6zM12 8v4M12 16h.01"></path></svg></span>
<h3 style="font-size:20px">{!! st('help.claims-guidance') !!}</h3>
<p style="margin:0;font-size:15px;line-height:1.6;color:#3d5a53;flex-grow:1">{!! st('help.get-practical-help-understanding-the') !!}</p>
<a href="#claims" style="font-weight:700;font-size:14px;text-decoration:none;color:#1d7a5c">{!! st('help.view-claim-steps') !!}</a>
</article>

<article style="background:#f4f8f6;border:1px solid #e3ece9;border-radius:20px;padding:28px;display:flex;flex-direction:column;gap:12px">
<span style="width:48px;height:48px;border-radius:12px;background:#0c2b25;display:flex;align-items:center;justify-content:center"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#6ae2ae" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18v12H3zM3 10h18M7 15h4"></path></svg></span>
<h3 style="font-size:20px">{!! st('help.down-payment-payment') !!}</h3>
<p style="margin:0;font-size:15px;line-height:1.6;color:#3d5a53;flex-grow:1">{!! st('help.pay-a-truckside-quote-invoice') !!}</p>
<a href="#top" style="font-weight:700;font-size:14px;text-decoration:none;color:#1d7a5c">{!! st('help.go-to-payment') !!}</a>
</article>

</div>
</div>
</section>

<section id="claims" class="carbon" style="background:#0c2b25;color:#ffffff;padding:104px 0">
<div class="wrap" style="display:flex;flex-wrap:wrap;gap:56px;align-items:center">
<div style="flex:1 1 380px;display:flex;flex-direction:column;gap:18px">
<span class="eb" style="color:#6ae2ae">{!! st('help.claims-guidance-2') !!}</span>
<h2 style="font-size:48px;line-height:1.08;letter-spacing:-.02em">{!! st('help.when-something-happens-start-here') !!}</h2>
<p style="margin:0;font-size:17px;line-height:1.65;color:#c9ddd7">{!! st('help.if-anyone-is-in-immediate') !!}</p>
<a class="btn" href="{{ $telHref }}" style="align-self:flex-start">{!! st('help.call-for-guidance') !!}</a>
</div>
<ol style="flex:1 1 520px;margin:0;padding:24px;list-style:none;display:flex;flex-direction:column;gap:12px;background:rgba(22,63,55,.85);border:1px solid #1f4a41;border-radius:20px">

<li style="display:flex;gap:14px;align-items:center;background:rgba(12,43,37,.6);border-radius:12px;padding:14px 16px;font-size:15px;font-weight:600"><span style="width:30px;height:30px;border-radius:999px;background:#6ae2ae;color:#0c2b25;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:14px;flex:none">1</span>{!! st('help.prioritize-safety-and-call-911') !!}</li>

<li style="display:flex;gap:14px;align-items:center;background:rgba(12,43,37,.6);border-radius:12px;padding:14px 16px;font-size:15px;font-weight:600"><span style="width:30px;height:30px;border-radius:999px;background:#6ae2ae;color:#0c2b25;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:14px;flex:none">2</span>{!! st('help.photograph-the-scene-damage-and') !!}</li>

<li style="display:flex;gap:14px;align-items:center;background:rgba(12,43,37,.6);border-radius:12px;padding:14px 16px;font-size:15px;font-weight:600"><span style="width:30px;height:30px;border-radius:999px;background:#6ae2ae;color:#0c2b25;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:14px;flex:none">3</span>{!! st('help.collect-names-contact-details-and') !!}</li>

<li style="display:flex;gap:14px;align-items:center;background:rgba(12,43,37,.6);border-radius:12px;padding:14px 16px;font-size:15px;font-weight:600"><span style="width:30px;height:30px;border-radius:999px;background:#6ae2ae;color:#0c2b25;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:14px;flex:none">4</span>{!! st('help.report-the-claim-to-your') !!}</li>

<li style="display:flex;gap:14px;align-items:center;background:rgba(12,43,37,.6);border-radius:12px;padding:14px 16px;font-size:15px;font-weight:600"><span style="width:30px;height:30px;border-radius:999px;background:#6ae2ae;color:#0c2b25;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:14px;flex:none">5</span>{!! st('help.contact-truckside-if-you-need') !!}</li>

</ol>
</div>
</section>

<section id="contact" style="padding:104px 0;background:#f4f8f6">
<div class="wrap" style="display:flex;flex-wrap:wrap;gap:56px;align-items:center">
<div style="flex:1 1 380px;display:flex;flex-direction:column;gap:18px">
<span class="eb">{!! st('help.contact-truckside') !!}</span>
<h2 style="font-size:48px;line-height:1.08;letter-spacing:-.02em">{!! st('help.a-real-person-is-ready') !!}</h2>
<p style="margin:0;font-size:17px;line-height:1.65;color:#3d5a53">{!! st('help.contact-our-support-team-for') !!}</p>
<div style="display:flex;gap:12px;align-items:center;background:#e3f8ee;border-radius:14px;padding:14px 18px;font-size:14px;font-weight:600;color:#1d5c4f"><span style="font-weight:800">✓</span>{!! st('help.messages-received-during-business-ho') !!}</div>
</div>
<div style="flex:1 1 520px;display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px">
<div class="ccard"><span class="eb" style="font-size:11px">{!! st('help.phone') !!}</span><a href="{{ $telHref }}" style="font-size:17px;font-weight:700;text-decoration:none">{{ $phoneText }}</a></div>
<div class="ccard"><span class="eb" style="font-size:11px">{!! st('help.email') !!}</span><a href="mailto:{{ $email }}" style="font-size:17px;font-weight:700;text-decoration:none">{{ $email }}</a></div>
<div class="ccard"><span class="eb" style="font-size:11px">{!! st('help.business-hours') !!}</span><span style="font-size:15px;font-weight:700">{!! st('help.monday-friday-8-am-5') !!}</span></div>
<div class="ccard"><span class="eb" style="font-size:11px">{!! st('help.mailing-address') !!}</span><span style="font-size:15px;font-weight:700">{!! st('help.28-w-flagler-st-suite') !!}</span></div>
</div>
</div>
</section>

<section id="faq" style="padding:104px 0">
<div class="wrap" style="max-width:860px;display:flex;flex-direction:column;gap:12px">
<div style="text-align:center;display:flex;flex-direction:column;gap:14px;align-items:center;margin-bottom:20px">
<span class="eb">{!! st('help.frequently-asked-questions') !!}</span>
<h2 style="font-size:44px;letter-spacing:-.02em">{!! st('help.quick-answers-before-you-contact') !!}</h2>
</div>

<details open style="border-bottom:1px solid #e3ece9;padding:18px 4px">
<summary style="display:flex;justify-content:space-between;align-items:center;gap:16px;font-weight:600;font-size:16px;cursor:pointer;min-height:32px">{!! st('help.how-do-i-request-a') !!} <span aria-hidden="true" style="width:28px;height:28px;border-radius:999px;border:1px solid #cfe0db;display:inline-flex;align-items:center;justify-content:center;flex:none">+</span></summary>
<p style="margin:10px 0 0;color:#3d5a53;font-size:15px;line-height:1.6">{!! st('help.open-the-get-a-quote') !!}</p>
</details>

<details style="border-bottom:1px solid #e3ece9;padding:18px 4px">
<summary style="display:flex;justify-content:space-between;align-items:center;gap:16px;font-weight:600;font-size:16px;cursor:pointer;min-height:32px">{!! st('help.can-truckside-help-me-understand') !!} <span aria-hidden="true" style="width:28px;height:28px;border-radius:999px;border:1px solid #cfe0db;display:inline-flex;align-items:center;justify-content:center;flex:none">+</span></summary>
<p style="margin:10px 0 0;color:#3d5a53;font-size:15px;line-height:1.6">{!! st('help.yes-contact-support-with-your') !!}</p>
</details>

<details style="border-bottom:1px solid #e3ece9;padding:18px 4px">
<summary style="display:flex;justify-content:space-between;align-items:center;gap:16px;font-weight:600;font-size:16px;cursor:pointer;min-height:32px">{!! st('help.how-do-i-request-help') !!} <span aria-hidden="true" style="width:28px;height:28px;border-radius:999px;border:1px solid #cfe0db;display:inline-flex;align-items:center;justify-content:center;flex:none">+</span></summary>
<p style="margin:10px 0 0;color:#3d5a53;font-size:15px;line-height:1.6">{!! st('help.email') !!} {{ $email }} {!! st('help.with-your-policy-information-and') !!}</p>
</details>

<details style="border-bottom:1px solid #e3ece9;padding:18px 4px">
<summary style="display:flex;justify-content:space-between;align-items:center;gap:16px;font-weight:600;font-size:16px;cursor:pointer;min-height:32px">{!! st('help.what-should-i-do-first') !!} <span aria-hidden="true" style="width:28px;height:28px;border-radius:999px;border:1px solid #cfe0db;display:inline-flex;align-items:center;justify-content:center;flex:none">+</span></summary>
<p style="margin:10px 0 0;color:#3d5a53;font-size:15px;line-height:1.6">{!! st('help.make-sure-everyone-is-safe') !!}</p>
</details>

<details style="border-bottom:1px solid #e3ece9;padding:18px 4px">
<summary style="display:flex;justify-content:space-between;align-items:center;gap:16px;font-weight:600;font-size:16px;cursor:pointer;min-height:32px">{!! st('help.is-support-available-in-spanish') !!} <span aria-hidden="true" style="width:28px;height:28px;border-radius:999px;border:1px solid #cfe0db;display:inline-flex;align-items:center;justify-content:center;flex:none">+</span></summary>
<p style="margin:10px 0 0;color:#3d5a53;font-size:15px;line-height:1.6">{!! st('help.yes-our-bilingual-team-can') !!}</p>
</details>

<details style="border-bottom:1px solid #e3ece9;padding:18px 4px">
<summary style="display:flex;justify-content:space-between;align-items:center;gap:16px;font-weight:600;font-size:16px;cursor:pointer;min-height:32px">{!! st('help.how-quickly-will-i-receive') !!} <span aria-hidden="true" style="width:28px;height:28px;border-radius:999px;border:1px solid #cfe0db;display:inline-flex;align-items:center;justify-content:center;flex:none">+</span></summary>
<p style="margin:10px 0 0;color:#3d5a53;font-size:15px;line-height:1.6">{!! st('help.messages-received-during-normal-busi') !!}</p>
</details>

</div>
</section>

<section id="quote" class="metal" style="background:#0c2b25;padding:104px 24px">
<div style="position:relative;max-width:720px;margin:0 auto;text-align:center;display:flex;flex-direction:column;gap:18px;align-items:center">
<h2 style="font-size:48px;line-height:1.1;letter-spacing:-.02em;color:#ffffff">{!! st('help.need-coverage-instead-of-support') !!}</h2>
<p style="margin:0;font-size:18px;line-height:1.6;color:#c9ddd7">{!! st('help.start-a-free-no-obligation') !!}</p>
<div style="display:flex;gap:14px;flex-wrap:wrap;justify-content:center"><a class="btn" href="/get-quote">{!! st('help.get-your-free-quote') !!}</a><a class="ghost" href="{{ $telHref }}">{!! st('help.talk-with-our-team') !!}</a></div>
</div>
</section>
@endsection

@push('scripts')
@if($whatsapp)<a href="https://wa.me/{{ $whatsapp }}" style="position:fixed;right:24px;bottom:24px;display:flex;align-items:center;gap:8px;background:#25d366;color:#ffffff;border-radius:999px;padding:12px 18px;font-weight:700;font-size:14px;text-decoration:none;box-shadow:0 8px 24px rgba(0,0,0,.25)"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" aria-hidden="true"><path d="M3 21l1.6-4.6A8.5 8.5 0 1 1 8 19.6z"></path></svg>WhatsApp</a>@endif
@endpush
