<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VisitorLog extends Model
{
    protected $fillable = [
        'ip_address',
        'visit_date',
        'path',
        'user_agent',
        'hits',
    ];

    public static function summary(): array
    {
        $today = now()->toDateString();

        return [
            'today_unique' => static::where('visit_date', $today)->count(),
            'total_unique' => static::count(),
            'total_hits' => (int) static::sum('hits'),
        ];
    }
}
