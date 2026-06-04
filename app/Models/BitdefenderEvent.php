<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class BitdefenderEvent extends Model
{
    use HasFactory;

    protected $fillable = [
        'key', 'label', 'category', 'description',
    ];

    public function selection(): HasOne
    {
        return $this->hasOne(SelectedBitdefenderEvent::class);
    }

    public function scopeCategory($query, string $category)
    {
        return $query->where('category', $category);
    }

    public function scopeKeyIn($query, array $keys)
    {
        return $query->whereIn('key', $keys);
    }
}
