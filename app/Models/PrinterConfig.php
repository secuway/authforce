<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class PrinterConfig extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'company_id',
        'model_id',
        'name',
        'location',
        'ip_address',
        'mac_address',
        'drawer',
        'status',
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function model(): BelongsTo
    {
        return $this->belongsTo(PrinterModel::class);
    }
}
