<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Company extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'uuid',
        'password',
        'connection_code',
        'location',
        'zip_code',
        'city',
        'street',
        'house_number',
        'status',
        'logo',
        'contact_name',
        'contact_email',
        'contact_phone',
        'also_id',
        'bitdefender_id',
        'datto_id',
    ];

    public function printerConfigs(): HasMany
    {
        return $this->hasMany(PrinterConfig::class);
    }

    public function getUsage(): hasMany
    {
        return $this->hasMany(Usage::class);
    }

    public function subscriptions(): hasMany
    {
        return $this->hasMany(Subscription::class, 'company_id');
    }

    public function securityEvents(): HasMany
    {
        return $this->hasMany(BitdefenderSecurityEvent::class, 'bitdefender_id', 'bitdefender_id');
    }

}
