<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Workflow extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'modality',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function workflowNodes(): HasMany
    {
        return $this->hasMany(WorkflowNode::class);
    }

    public function generations(): HasMany
    {
        return $this->hasMany(Generation::class);
    }
}
