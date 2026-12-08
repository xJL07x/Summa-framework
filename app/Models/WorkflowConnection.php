<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkflowConnection extends Model
{
    protected $fillable = [
        'from_node_id',
        'to_node_id',
        'source_output',
        'target_input',
    ];

    public function fromNode(): BelongsTo
    {
        return $this->belongsTo(
            WorkflowNode::class,
            'from_node_id'
        );
    }

    public function toNode(): BelongsTo
    {
        return $this->belongsTo(
            WorkflowNode::class,
            'to_node_id'
        );
    }
}
