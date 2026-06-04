<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BitdefenderSecurityEventAction extends Model
{
    protected $fillable = [
        'bitdefender_security_event_id',
        'type',
        'status',
        'endpoint_id',
        'file_path',
        'gravityzone_task_id',
        'request_payload',
        'response_payload',
        'error_message',
        'requested_at',
        'completed_at',
    ];

    protected $casts = [
        'request_payload' => 'array',
        'response_payload' => 'array',
        'requested_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function securityEvent(): BelongsTo
    {
        return $this->belongsTo(BitdefenderSecurityEvent::class, 'bitdefender_security_event_id');
    }
}
