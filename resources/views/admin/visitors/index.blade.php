@extends('admin.layouts.app')

@section('title', 'Statistik Pengunjung')

@section('content')
  <div class="mb-8">
    <span class="font-mono text-xs font-bold uppercase tracking-widest text-rose-600">// Analitik Trafik</span>
    <h1 class="font-display text-4xl uppercase tracking-tight mt-1">PENGUNJUNG SITUS.</h1>
    <p class="text-sm text-zinc-600 mt-1">Statistik kunjungan unik harian dan total pageviews portofolio Anda.</p>
  </div>

  <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-8">
    <div class="pixel-card relative rounded-2xl bg-white p-6">
      <span class="font-mono text-xs font-bold uppercase text-zinc-500">Pengunjung Hari Ini</span>
      <p class="font-display text-5xl text-rose-600 mt-2">{{ number_format($summary['today_unique']) }}</p>
    </div>
    <div class="pixel-card relative rounded-2xl bg-white p-6">
      <span class="font-mono text-xs font-bold uppercase text-zinc-500">Total Kunjungan Unik/Hari</span>
      <p class="font-display text-5xl text-zinc-950 mt-2">{{ number_format($summary['total_unique']) }}</p>
    </div>
    <div class="pixel-card relative rounded-2xl bg-white p-6">
      <span class="font-mono text-xs font-bold uppercase text-zinc-500">Total Pageviews</span>
      <p class="font-display text-5xl text-zinc-950 mt-2">{{ number_format($summary['total_hits']) }}</p>
    </div>
  </div>

  <div class="pixel-card relative rounded-2xl bg-white overflow-hidden">
    <div class="px-6 py-4 border-b border-zinc-200 flex items-center justify-between">
      <h2 class="font-display text-2xl uppercase">100 KUNJUNGAN TERAKHIR</h2>
      <span class="font-mono text-xs text-zinc-500">Update Real-time</span>
    </div>
    <div class="overflow-x-auto">
      <table class="w-full text-left text-xs">
        <thead class="bg-zinc-50 font-mono uppercase text-zinc-500 border-b border-zinc-200">
          <tr>
            <th class="px-5 py-3">Tanggal</th>
            <th class="px-5 py-3">IP Address</th>
            <th class="px-5 py-3">Halaman</th>
            <th class="px-5 py-3">Hits</th>
            <th class="px-5 py-3">Perangkat / Browser</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-zinc-100">
          @forelse($visitors as $v)
            <tr class="hover:bg-zinc-50">
              <td class="px-5 py-3 font-mono whitespace-nowrap">{{ \Carbon\Carbon::parse($v->visit_date)->format('d M Y') }}</td>
              <td class="px-5 py-3 font-mono font-bold text-zinc-900">{{ $v->ip_address }}</td>
              <td class="px-5 py-3 font-mono text-rose-600">{{ $v->path }}</td>
              <td class="px-5 py-3 font-bold">{{ $v->hits }}x</td>
              <td class="px-5 py-3 text-zinc-500 max-w-xs truncate">{{ $v->user_agent ?: '-' }}</td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="px-5 py-8 text-center font-mono text-zinc-500">Belum ada data pengunjung.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection
