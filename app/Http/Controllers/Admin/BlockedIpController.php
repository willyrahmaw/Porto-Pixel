<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlockedIp;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BlockedIpController extends Controller
{
    public function index(): View
    {
        $blockedIps = BlockedIp::orderByDesc('updated_at')->get();

        return view('admin.security.blocked-ips', compact('blockedIps'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'ip_address' => ['required', 'ip'],
            'reason' => ['required', 'string', 'max:200'],
        ]);

        if (in_array($data['ip_address'], ['127.0.0.1', '::1'], true)) {
            return back()->withErrors(['ip_address' => 'IP localhost tidak boleh diblokir.']);
        }

        BlockedIp::ban($data['ip_address'], $data['reason'], 'Manual Admin Ban');

        return back()->with('status', "IP {$data['ip_address']} berhasil diblokir permanen.");
    }

    public function destroy(BlockedIp $blockedIp): RedirectResponse
    {
        $ip = $blockedIp->ip_address;
        $blockedIp->delete();
        BlockedIp::clearCache();

        return back()->with('status', "Blokir untuk IP {$ip} berhasil dibuka (unban).");
    }
}
