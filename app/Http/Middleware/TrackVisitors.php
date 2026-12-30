<?php

namespace App\Http\Middleware;

use App\Models\VisitorLog;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class TrackVisitors
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (
            ! $request->isMethod('GET') ||
            $response->getStatusCode() >= 400 ||
            $request->is('admin*', 'up', 'sitemap.xml', 'robots.txt')
        ) {
            return $response;
        }

        try {
            if (! Schema::hasTable('visitor_logs')) {
                return $response;
            }

            $ip = (string) ($request->ip() ?: '0.0.0.0');
            $today = now()->toDateString();
            $path = '/' . ltrim($request->path(), '/');

            $log = VisitorLog::where('ip_address', $ip)
                ->where('visit_date', $today)
                ->first();

            if ($log) {
                $log->increment('hits');
                $log->update(['path' => $path]);
            } else {
                VisitorLog::create([
                    'ip_address' => $ip,
                    'visit_date' => $today,
                    'path' => $path,
                    'user_agent' => mb_substr((string) $request->userAgent(), 0, 250),
                    'hits' => 1,
                ]);
            }
        } catch (Throwable) {
            // Do not break response if tracking fails
        }

        return $response;
    }
}
