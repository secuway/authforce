<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class PrinterModel extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'brand_id',
        'sku',
        'driver',
        'driver_version',
        'driver_url',
        'driver_file',
    ];

    public function brand(): BelongsTo
    {
        return $this->belongsTo(PrinterBrand::class);
    }

    public function configs(): HasMany
    {
        return $this->hasMany(PrinterConfig::class, 'model_id');
    }
}
