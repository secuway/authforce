<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class BitdefenderSecurityEvent extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'module',
        'bitdefender_id',
        'computer_name',
        'computer_ip',
        'computer_id',
        'status',
        'mail_sent',
        'event_response',
    ];

    protected $casts = [
        'mail_sent' => 'boolean',
        'event_response' => 'array',
    ];

    protected $appends = ['company_name'];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class, 'bitdefender_id', 'bitdefender_id');
    }

    public function getCompanyNameAttribute(): string
    {
        return $this->company?->name ?? 'Onbekend';
    }

    public function actions()
    {
        return $this->hasMany(BitdefenderSecurityEventAction::class, 'bitdefender_security_event_id');
    }
}
