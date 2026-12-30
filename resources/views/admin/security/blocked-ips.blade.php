@extends('admin.layouts.app')

@section('title', 'Keamanan & Blokir IP')

@section('content')
  <div class="mb-8">
    <span class="font-mono text-xs font-bold uppercase tracking-widest text-rose-600">// Firewall &amp; Auto-Ban IP</span>
    <h1 class="font-display text-4xl uppercase tracking-tight mt-1">KEAMANAN IP (AUTO-BAN).</h1>
    <p class="text-sm text-zinc-600 mt-1">IP yang mencoba scanner bot, honeypot, brute-force, atau injection payload otomatis diblokir permanen (403).</p>
  </div>

  <!-- Manual Ban Form -->
  <form method="POST" action="{{ route('admin.blocked-ips.store') }}" class="pixel-card relative rounded-2xl bg-white p-6 mb-8 grid grid-cols-1 sm:grid-cols-4 gap-3 items-end">
    @csrf
    <div>
      <label class="block font-mono text-[11px] font-bold uppercase mb-1">IP Address</label>
      <input type="text" name="ip_address" placeholder="203.0.113.55" required class="w-full px-3 py-2 rounded-xl border-2 border-zinc-200 text-sm font-mono" />
    </div>
    <div class="sm:col-span-2">
      <label class="block font-mono text-[11px] font-bold uppercase mb-1">Alasan Blokir</label>
      <input type="text" name="reason" placeholder="Spam / Percobaan Serangan" required class="w-full px-3 py-2 rounded-xl border-2 border-zinc-200 text-sm" />
    </div>
    <button type="submit" class="py-2.5 px-4 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-extrabold uppercase">Ban Permanen</button>
  </form>

  <!-- Blocked IPs List -->
  <div class="space-y-4">
    @forelse($blockedIps as $item)
      <div class="pixel-card relative rounded-2xl bg-white p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
          <div class="flex flex-wrap items-center gap-2">
            <span class="font-mono text-base font-extrabold text-zinc-950">{{ $item->ip_address }}</span>
            <span class="px-2 py-0.5 rounded bg-rose-600 text-white font-mono text-[10px] font-bold uppercase">Permanen</span>
            <span class="px-2 py-0.5 rounded bg-zinc-100 text-zinc-600 font-mono text-[10px] font-bold uppercase">{{ $item->hits }}x Percobaan</span>
          </div>
          <p class="text-xs text-zinc-600 mt-1">
            <strong>Alasan:</strong> {{ $item->reason }}
            @if($item->path)
              &bull; <span class="font-mono text-rose-600">{{ $item->path }}</span>
            @endif
          </p>
        </div>
        <form method="POST" action="{{ route('admin.blocked-ips.destroy', $item) }}" onsubmit="return confirm('Buka blokir (unban) IP ini?')">
          @csrf
          @method('DELETE')
          <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-500 hover:bg-emerald-600 text-white text-xs font-bold uppercase transition">
            Unban IP
          </button>
        </form>
      </div>
    @empty
      <div class="pixel-card relative rounded-2xl bg-white p-8 text-center font-mono text-xs text-zinc-500">
        Belum ada IP yang diblokir. Semua trafik aman.
      </div>
    @endforelse
  </div>
@endsection
