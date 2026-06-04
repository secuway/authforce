<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use PhpParser\Node\Expr\Array_;

class PasswordSet extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'description',
        'list_structure',
        'is_active',
        'is_default',
    ];

    protected $casts = [
        'list_structure' => 'array',
        'is_active' => 'boolean',
        'is_default' => 'boolean',
    ];

    public function listItems(): array
    {
        if (empty($this->list_structure)) {
            return [];
        }

        return json_decode($this->list_structure) ?? [];
    }

}
