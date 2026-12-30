@extends('admin.layouts.app')

@section('title', 'Kelola Proyek')

@section('content')
  <div class="flex flex-wrap items-center justify-between gap-4 mb-8">
    <div>
      <span class="font-mono text-xs font-bold uppercase tracking-widest text-rose-600">// Modul Proyek</span>
      <h1 class="font-display text-4xl uppercase tracking-tight mt-1">DAFTAR PROYEK.</h1>
    </div>
    <a href="{{ route('admin.proyek.create') }}" class="px-5 py-3 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-extrabold uppercase tracking-wider shadow-[4px_4px_0_0_rgba(225,29,72,0.35)] transition">
      + Tambah Proyek
    </a>
  </div>

  <div class="space-y-4">
    @foreach($projects as $project)
      <div class="pixel-card relative rounded-2xl bg-white p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
          <span class="font-mono text-[11px] font-bold uppercase text-rose-600">{{ $project->badge_label }} &bull; #{{ $project->sort_order }}</span>
          <h2 class="font-display text-2xl uppercase mt-0.5">{{ $project->title }}</h2>
          <p class="text-xs text-zinc-500 mt-1">{{ implode(', ', $project->tech_stack ?? []) }}</p>
        </div>
        <div class="flex items-center gap-2 shrink-0">
          <a href="{{ route('admin.proyek.edit', $project) }}" class="px-4 py-2 rounded-xl bg-zinc-950 text-white text-xs font-bold uppercase">Edit</a>
          <form method="POST" action="{{ route('admin.proyek.destroy', $project) }}" onsubmit="return confirm('Hapus proyek ini?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="px-4 py-2 rounded-xl bg-rose-600/10 text-rose-600 hover:bg-rose-600 hover:text-white text-xs font-bold uppercase transition">Hapus</button>
          </form>
        </div>
      </div>
    @endforeach
  </div>
@endsection
