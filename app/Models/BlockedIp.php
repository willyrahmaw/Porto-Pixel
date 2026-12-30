<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Throwable;

class BlockedIp extends Model
{
    private const CACHE_KEY = 'blocked_ips_list_v1';

    protected $fillable = [
        'ip_address',
        'reason',
        'path',
        'hits',
        'blocked_until',
    ];

    protected function casts(): array
    {
        return [
            'blocked_until' => 'datetime',
        ];
    }

    public static function isBlocked(?string $ip): bool
    {
        if (! $ip || in_array($ip, ['127.0.0.1', '::1'], true)) {
            return false;
        }

        try {
            $blocked = Cache::remember(self::CACHE_KEY, 300, function () {
                if (! Schema::hasTable('blocked_ips')) {
                    return [];
                }

                return static::query()
                    ->where(function ($q) {
                        $q->whereNull('blocked_until')
                            ->orWhere('blocked_until', '>', now());
                    })
                    ->pluck('ip_address')
                    ->all();
            });

            return in_array($ip, $blocked, true);
        } catch (Throwable) {
            return false;
        }
    }

    public static function ban(?string $ip, string $reason, ?string $path = null): void
    {
        if (! $ip || in_array($ip, ['127.0.0.1', '::1'], true)) {
            return;
        }

        try {
            $existing = static::where('ip_address', $ip)->first();
            if ($existing) {
                $existing->increment('hits');
                $existing->update([
                    'reason' => $reason,
                    'path' => $path,
                    'blocked_until' => null, // Permanent ban
                ]);
            } else {
                static::create([
                    'ip_address' => $ip,
                    'reason' => $reason,
                    'path' => $path,
                    'hits' => 1,
                    'blocked_until' => null, // Permanent ban
                ]);
            }

            Cache::forget(self::CACHE_KEY);

            Log::alert('IP permanently banned', [
                'ip' => $ip,
                'reason' => $reason,
                'path' => $path,
            ]);
        } catch (Throwable) {
            // Never crash app if logging/ban storage fails
        }
    }

    public static function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }
}
