<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Lead extends Model
{
    public const STATUSES = ['new', 'contacted', 'converted', 'spam'];

    protected $guarded = ['id'];

    protected $casts = [
        'details' => 'array',
        'ghl_sent_at' => 'datetime',
    ];

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    public function handler(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handled_by');
    }

    /** Datos listos para enviar a un sistema externo (GoHighLevel, CRM, etc.). */
    public function toWebhookPayload(): array
    {
        return [
            'source' => 'trucksideinsurance.com',
            'lead_id' => $this->id,
            'kind' => $this->kind,
            'type' => $this->type,
            'name' => $this->name,
            'company' => $this->company,
            'email' => $this->email,
            'phone' => $this->phone,
            'state' => $this->state,
            'details' => $this->details ?? [],
            'submitted_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
