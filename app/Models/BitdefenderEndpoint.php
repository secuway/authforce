<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BitdefenderEndpoint extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'endpoint_id',
        'name',
        'label',
        'fqdn',
        'ip',
        'company_id',
        'company_name',
        'parent_id',
        'group_id',
        'type',
        'managed',
        'managed_with_best',
        'online',
        'machine_type',
        'operating_system',
        'product_outdated',
        'last_seen',
        'last_scan_name',
        'policy_name',
        'macs',
        'inventory_path',
        'raw',
        'synced_at',
    ];

    protected $casts = [
        'managed' => 'boolean',
        'managed_with_best' => 'boolean',
        'online' => 'boolean',
        'product_outdated' => 'boolean',
        'last_seen' => 'datetime',
        'synced_at' => 'datetime',
        'macs' => 'array',
        'inventory_path' => 'array',
        'raw' => 'array',
    ];
}
