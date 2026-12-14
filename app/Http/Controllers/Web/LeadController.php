<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Services\LeadWebhook;
use Illuminate\Http\Request;

class LeadController extends Controller
{
    public function store(Request $request, string $kind)
    {
        // Honeypot: un bot rellena el campo oculto; fingimos exito y no guardamos nada.
        if (filled($request->input('website'))) {
            return $this->done();
        }

        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:40'],
            'email' => [$kind === 'quote' ? 'required' : 'nullable', 'email', 'max:190'],
            'state' => ['nullable', 'string', 'max:40'],
            'company' => ['nullable', 'string', 'max:160'],
            'type' => ['nullable', 'string', 'max:80'],
            'consent' => ['accepted'],
        ], [
            'consent.accepted' => 'Please authorize Truckside to contact you so we can follow up.',
        ]);

        $details = collect($request->except(['_token', 'website', 'full_name', 'phone', 'email', 'state', 'company', 'type', 'consent']))
            ->map(fn ($v) => is_array($v) ? array_values(array_map(fn ($x) => mb_substr((string) $x, 0, 120), $v)) : mb_substr((string) $v, 0, 500))
            ->filter(fn ($v) => $v !== '' && $v !== [])
            ->all();

        $lead = Lead::create([
            'kind' => $kind,
            'type' => $data['type'] ?? null,
            'name' => $data['full_name'],
            'company' => $data['company'] ?? null,
            'email' => $data['email'] ?? null,
            'phone' => $data['phone'],
            'state' => $data['state'] ?? null,
            'details' => $details ?: null,
            'ip' => $request->ip(),
            'user_agent' => mb_substr((string) $request->userAgent(), 0, 250),
        ]);

        // Despues de responder, para que el visitante no espere al sistema externo.
        dispatch(fn () => LeadWebhook::send($lead))->afterResponse();

        return $this->done();
    }

    private function done()
    {
        return back()->with('lead_ok', "Thanks! We got your request and an advisor will contact you shortly.");
    }
}
