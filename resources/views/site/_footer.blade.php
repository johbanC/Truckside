<footer style="background:#071c18;color:#ffffff;padding:72px 0 32px">
<div class="wrap" style="display:flex;flex-direction:column;gap:40px">
<div style="display:flex;flex-wrap:wrap;gap:40px">
<div style="flex:1 1 240px;display:flex;flex-direction:column;gap:16px;max-width:280px">
<img src="/assets/site/images/truckside-logo.png" alt="Truckside Insurance Agency" style="height:48px;width:auto;align-self:flex-start">
<p style="margin:0;color:#c9ddd7;font-size:14px;line-height:1.6">{!! st('footer.compare-trusted-insurance-carriers-g') !!}</p>
<div style="display:flex;gap:10px">
@foreach($social as $label => [$short, $url])
@if($url)<a href="{{ $url }}" target="_blank" rel="noopener" aria-label="{{ $label }}" style="width:36px;height:36px;border-radius:999px;background:#163f37;color:#6ae2ae;display:flex;align-items:center;justify-content:center;text-decoration:none;font-weight:700;font-size:12px">{{ $short }}</a>@endif
@endforeach
</div>
</div>
<nav aria-label="Insurance" style="flex:1 1 150px;display:flex;flex-direction:column;gap:12px">
<span style="font-weight:700;font-size:14px">{!! st('footer.insurance') !!}</span>
<a class="flink" href="/#services">{!! st('footer.owner-operator-insurance') !!}</a>
<a class="flink" href="/#services">{!! st('footer.fleet-insurance') !!}</a>
<a class="flink" href="/#services">{!! st('footer.cargo-insurance') !!}</a>
<a class="flink" href="/#services">{!! st('footer.physical-damage-coverage') !!}</a>
<a class="flink" href="/services">{!! st('footer.non-trucking-liability') !!}</a>
</nav>
<nav aria-label="For Business" style="flex:1 1 150px;display:flex;flex-direction:column;gap:12px">
<span style="font-weight:700;font-size:14px">{!! st('footer.for-business') !!}</span>
<a class="flink" href="/services">{!! st('footer.commercial-trucking') !!}</a>
<a class="flink" href="/truck-services">{!! st('footer.truck-services') !!}</a>
<a class="flink" href="/services">{!! st('footer.general-liability') !!}</a>
<a class="flink" href="/services">{!! st('footer.workers-comp') !!}</a>
</nav>
<nav aria-label="Resources" style="flex:1 1 150px;display:flex;flex-direction:column;gap:12px">
<span style="font-weight:700;font-size:14px">{!! st('footer.resources') !!}</span>
<a class="flink" href="/help-support#faq">{!! st('footer.blog') !!}</a>
<a class="flink" href="/help-support">{!! st('footer.guides-tools') !!}</a>
<a class="flink" href="/help-support">{!! st('footer.support-center') !!}</a>
<a class="flink" href="/help-support#contact">{!! st('footer.contact-us') !!}</a>
</nav>
<nav aria-label="Company" style="flex:1 1 150px;display:flex;flex-direction:column;gap:12px">
<span style="font-weight:700;font-size:14px">{!! st('footer.company') !!}</span>
<a class="flink" href="/about-us">{!! st('footer.about-us') !!}</a>
<a class="flink" href="/about-us">{!! st('footer.licensed-states') !!}</a>
<a class="flink" href="#top">{!! st('footer.careers') !!}</a>
<a class="flink" href="/get-quote">{!! st('footer.free-quote') !!}</a>
</nav>
</div>
<p style="margin:0;font-size:12px;line-height:1.6;color:#8fb0a6">{!! st('footer.by-sharing-my-personal-information') !!}</p>
<div style="display:flex;gap:20px;font-size:13px"><a class="flink" href="/privacy-policy">{!! st('footer.privacy-policy') !!}</a><a class="flink" href="/terms-and-conditions">{!! st('footer.terms-and-conditions') !!}</a></div>
<div style="border-top:1px solid #1f4a41;padding-top:20px;font-size:13px;color:#8fb0a6">© {{ date('Y') }} {!! st('footer.truckside-insurance-agency-llc-insur') !!}</div>
</div>
</footer>