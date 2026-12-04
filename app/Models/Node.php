<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Node extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'type',
        'required_capability',
        'input_schema',
        'output_schema',
        'config_schema',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'input_schema' => 'array',
            'output_schema' => 'array',
            'config_schema' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function workflowNodes(): HasMany
    {
        return $this->hasMany(WorkflowNode::class);
    }
}
