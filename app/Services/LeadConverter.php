<?php

namespace App\Services;

use App\Models\Application;
use App\Models\Client;
use App\Models\Lead;
use App\Models\User;

/** Pasa un contacto del sitio web a la plataforma de cotizaciones sin volver a escribir los datos. */
class LeadConverter
{
    public static function toQuote(Lead $lead, User $advisor): Application
    {
        $client = $lead->client ?? static::findClient($lead) ?? Client::create([
            'company_name' => $lead->company ?: $lead->name,
            'contact_name' => $lead->name,
            'email' => $lead->email,
            'phone' => $lead->phone,
            'assigned_user_id' => $advisor->id,
            'created_by' => $advisor->id,
            'notes' => 'From the website ('.$lead->kind.'): '.($lead->type ?: 'general').'.',
        ]);

        $application = Application::createForClient($client, $advisor);

        $lead->update([
            'client_id' => $client->id,
            'application_id' => $application->id,
            'status' => 'converted',
            'handled_by' => $advisor->id,
        ]);

        return $application;
    }

    private static function findClient(Lead $lead): ?Client
    {
        $phone = Client::normalizePhone($lead->phone);
        $email = $lead->email ? mb_strtolower(trim($lead->email)) : null;

        return Client::query()
            ->where(function ($q) use ($phone, $email) {
                if ($email) {
                    $q->orWhere('email', $email);
                }
                if ($phone) {
                    $q->orWhere('phone_normalized', $phone);
                }
            })
            ->when(! $phone && ! $email, fn ($q) => $q->whereRaw('1 = 0'))
            ->first();
    }
}
