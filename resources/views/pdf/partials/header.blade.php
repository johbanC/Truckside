{{-- $title, $reference, $date, $status (optional) --}}
@if (! empty($isDemo))
    <div class="demo">{{ __('app.demo_badge') }}</div>
@endif

<table class="head" width="100%"><tr>
    <td><img src="data:image/png;base64,{{ base64_encode(file_get_contents(public_path('images/brand/logo-dark.png'))) }}" style="height:38px"></td>
    <td class="contact">
        {{ config('truckside.agency_contact') }}<br>
        @if(config('truckside.agency_address')){{ config('truckside.agency_address') }}<br>@endif
        {{ config('truckside.agency_website') }}
    </td>
</tr></table>

<table width="100%"><tr>
    <td class="title">{{ $title }}</td>
    <td class="meta">
        {{ __('app.ref') }}: {{ $reference }} &nbsp;&middot;&nbsp; {{ $date }}@if (! empty($status)) &nbsp;&middot;&nbsp; {{ mb_strtoupper($status) }}@endif
    </td>
</tr></table>
