<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    protected $fillable = [
        'client_name',
        'role',
        'company',
        'quote',
        'rating',
        'is_anonymous',
        'sort_order',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'is_anonymous' => 'boolean',
            'is_published' => 'boolean',
        ];
    }
}
