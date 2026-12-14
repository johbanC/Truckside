<?php

namespace App\Services;

use App\Models\Lead;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\Http;
use Throwable;

/** Envia cada contacto nuevo al webhook configurado (p. ej. un workflow de GoHighLevel). */
class LeadWebhook
{
    public static function send(Lead $lead): void
    {
        $url = SiteSetting::value('ghl_webhook_url');

        if (! $url || ! str_starts_with($url, 'https://')) {
            return;
        }

        try {
            $response = Http::timeout(8)->acceptJson()->post($url, $lead->toWebhookPayload());

            $lead->forceFill($response->successful()
                ? ['ghl_sent_at' => now(), 'ghl_error' => null]
                : ['ghl_error' => 'HTTP '.$response->status()])->save();
        } catch (Throwable $e) {
            $lead->forceFill(['ghl_error' => mb_substr($e->getMessage(), 0, 250)])->save();
        }
    }
}
