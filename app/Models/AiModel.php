<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AiModel extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'provider',
        'model_identifier',
        'modality',
        'adapter_key',
        'is_active',
        'settings',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'settings' => 'array',
    ];

    public function capabilities(): HasMany
    {
        return $this->hasMany(ModelCapability::class);
    }
}
