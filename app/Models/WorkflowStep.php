<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkflowStep extends Model
{
    protected $fillable = [
        'step_number',
        'eyebrow',
        'title',
        'description',
        'tags',
        'icon_class',
        'is_highlighted',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'tags' => 'array',
            'is_highlighted' => 'boolean',
        ];
    }
}
