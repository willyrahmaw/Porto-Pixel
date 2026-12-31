<?php

namespace App\Http\Middleware;

use App\Models\BlockedIp;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class BlockMaliciousIps
{
    private const TRAP_PATHS = [
        '.env',
        '.git',
        'wp-login.php',
        'wp-admin',
        'wp-content',
        'xmlrpc.php',
        'phpmyadmin',
        'eval-stdin.php',
        'vendor/phpunit',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $ip = $request->ip();

        // 1. Reject already-banned IPs immediately with 403
        if (BlockedIp::isBlocked($ip)) {
            abort(403, 'Akses IP Anda diblokir permanen.');
        }

        // 2. Skip heuristic WAF on admin routes (protected by auth middleware)
        if ($request->is('admin', 'admin/*') && ! $request->is('admin/login')) {
            return $next($request);
        }

        // 3. Detect classic bot/vulnerability scanner paths
        $path = strtolower(ltrim($request->path(), '/'));
        foreach (self::TRAP_PATHS as $trap) {
            if ($path === $trap || str_starts_with($path, $trap . '/')) {
                BlockedIp::ban($ip, 'Bot Scanner Path: /' . $trap, '/' . $path);
                abort(403, 'Akses IP Anda diblokir permanen.');
            }
        }

        // 4. Lightweight WAF for explicit XSS / SQLi / Traversal payloads on public endpoints
        $queryRaw = urldecode((string) $request->getQueryString());
        $inputs = collect($request->except(['_token', 'form_token', 'password', 'password_confirmation', 'current_password']))
            ->flatten()
            ->filter(fn ($v) => is_string($v))
            ->implode(' ');

        $payload = trim($queryRaw . ' ' . $inputs);
        if ($payload !== '' && $this->hasMaliciousPayload($payload)) {
            BlockedIp::ban($ip, 'Injection / Scripting Payload Detected', '/' . $path);
            abort(403, 'Akses IP Anda diblokir permanen.');
        }

        return $next($request);
    }

    private function hasMaliciousPayload(string $payload): bool
    {
        $patterns = [
            '/<\s*script\b|javascript\s*:|vbscript\s*:|on(?:error|load|click|mouseover|focus)\s*=/i',
            '/\bunion\s+(?:all\s+)?select\b|\b(?:sleep|benchmark)\s*\(|\'\s*(?:or|and)\s+[\'"]?\d+[\'"]?\s*=\s*[\'"]?\d+/i',
            '/\.\.\/|\.\.\\|%2e%2e%2f/i',
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $payload) === 1) {
                return true;
            }
        }

        return false;
    }
}
