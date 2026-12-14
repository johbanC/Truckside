@extends('site.layout')

@section('title', 'Terms and Conditions | Truckside')
@section('active', 'terms-and-conditions')

@section('content')
<section id="top" class="topo" style="position:relative;overflow:hidden;background:radial-gradient(55% 90% at 100% 10%,#1f6b55 0%,rgba(12,43,37,0) 60%),#0c2b25;color:#ffffff;padding:88px 0 96px">
<div class="wrap" style="display:flex;flex-direction:column;gap:20px">
<span class="eb" style="color:#6ae2ae">{!! st('terms.terms-and-conditions') !!}</span>
<h1 style="font-size:64px;line-height:1.04;letter-spacing:-.02em;font-weight:800">{!! st('terms.terms-and-conditions-2') !!}</h1>
<p style="margin:0;font-size:18px;line-height:1.6;color:#c9ddd7;max-width:640px">{!! st('terms.these-terms-and-conditions-apply') !!}</p>
</div>
</section>

<section style="padding:80px 0 104px;background:#f4f8f6">
<div class="wrap" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(340px,1fr));gap:24px">
<article style="background:#ffffff;border:1px solid #e3ece9;border-radius:20px;padding:28px;display:flex;flex-direction:column;gap:12px">
<span style="width:40px;height:40px;border-radius:10px;background:#e3f8ee;color:#1d7a5c;display:flex;align-items:center;justify-content:center;font-family:'Rethink Sans',sans-serif;font-weight:800;font-size:14px">01</span>
<h2 style="font-size:20px">{!! st('terms.website-information') !!}</h2>
<p style="margin:0;font-size:15px;line-height:1.65;color:#3d5a53">{!! st('terms.the-information-on-this-website') !!}</p>
</article>
<article style="background:#ffffff;border:1px solid #e3ece9;border-radius:20px;padding:28px;display:flex;flex-direction:column;gap:12px">
<span style="width:40px;height:40px;border-radius:10px;background:#e3f8ee;color:#1d7a5c;display:flex;align-items:center;justify-content:center;font-family:'Rethink Sans',sans-serif;font-weight:800;font-size:14px">02</span>
<h2 style="font-size:20px">{!! st('terms.quotes-and-coverage') !!}</h2>
<p style="margin:0;font-size:15px;line-height:1.65;color:#3d5a53">{!! st('terms.insurance-availability-pricing-eligi') !!}</p>
</article>
<article style="background:#ffffff;border:1px solid #e3ece9;border-radius:20px;padding:28px;display:flex;flex-direction:column;gap:12px">
<span style="width:40px;height:40px;border-radius:10px;background:#e3f8ee;color:#1d7a5c;display:flex;align-items:center;justify-content:center;font-family:'Rethink Sans',sans-serif;font-weight:800;font-size:14px">03</span>
<h2 style="font-size:20px">{!! st('terms.communications-consent') !!}</h2>
<p style="margin:0;font-size:15px;line-height:1.65;color:#3d5a53">{!! st('terms.by-sharing-your-information-you') !!}</p>
</article>
<article style="background:#ffffff;border:1px solid #e3ece9;border-radius:20px;padding:28px;display:flex;flex-direction:column;gap:12px">
<span style="width:40px;height:40px;border-radius:10px;background:#e3f8ee;color:#1d7a5c;display:flex;align-items:center;justify-content:center;font-family:'Rethink Sans',sans-serif;font-weight:800;font-size:14px">04</span>
<h2 style="font-size:20px">{!! st('terms.third-party-services') !!}</h2>
<p style="margin:0;font-size:15px;line-height:1.65;color:#3d5a53">{!! st('terms.this-website-may-reference-insurance') !!}</p>
</article>
<article style="background:#ffffff;border:1px solid #e3ece9;border-radius:20px;padding:28px;display:flex;flex-direction:column;gap:12px">
<span style="width:40px;height:40px;border-radius:10px;background:#e3f8ee;color:#1d7a5c;display:flex;align-items:center;justify-content:center;font-family:'Rethink Sans',sans-serif;font-weight:800;font-size:14px">05</span>
<h2 style="font-size:20px">{!! st('terms.user-responsibilities') !!}</h2>
<p style="margin:0;font-size:15px;line-height:1.65;color:#3d5a53">{!! st('terms.you-agree-to-provide-accurate') !!}</p>
</article>
<article style="background:#ffffff;border:1px solid #e3ece9;border-radius:20px;padding:28px;display:flex;flex-direction:column;gap:12px">
<span style="width:40px;height:40px;border-radius:10px;background:#e3f8ee;color:#1d7a5c;display:flex;align-items:center;justify-content:center;font-family:'Rethink Sans',sans-serif;font-weight:800;font-size:14px">06</span>
<h2 style="font-size:20px">{!! st('terms.changes-to-these-terms') !!}</h2>
<p style="margin:0;font-size:15px;line-height:1.65;color:#3d5a53">{!! st('terms.truckside-may-update-these-terms') !!}</p>
</article>
</div>
</section>
@endsection

@push('scripts')
@if($whatsapp)<a href="https://wa.me/{{ $whatsapp }}" style="position:fixed;right:24px;bottom:24px;display:flex;align-items:center;gap:8px;background:#25d366;color:#ffffff;border-radius:999px;padding:12px 18px;font-weight:700;font-size:14px;text-decoration:none;box-shadow:0 8px 24px rgba(0,0,0,.25)"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" aria-hidden="true"><path d="M3 21l1.6-4.6A8.5 8.5 0 1 1 8 19.6z"></path></svg>WhatsApp</a>@endif
@endpush
