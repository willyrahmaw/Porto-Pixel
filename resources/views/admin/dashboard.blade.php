@extends('admin.layouts.app')

@section('title', 'Dashboard Ringkasan')

@section('content')
  <div class="mb-8">
    <span class="font-mono text-xs font-bold uppercase tracking-widest text-rose-600">// Ringkasan Portal</span>
    <h1 class="font-display text-4xl sm:text-5xl uppercase tracking-tight mt-1">DASHBOARD RINGKASAN.</h1>
    <p class="text-sm text-zinc-600 mt-1">Setiap menu dikelola secara mandiri melalui modul masing-masing.</p>
  </div>

  <!-- Summary Metrics Only -->
  <div class="grid grid-cols-2 md:grid-cols-3 gap-5 mb-10">
    <a href="{{ route('admin.proyek.index') }}" class="pixel-card relative rounded-2xl bg-white p-6 block hover:-translate-y-0.5 transition">
      <span class="font-mono text-xs font-bold uppercase text-zinc-500">Proyek</span>
      <p class="font-display text-5xl text-zinc-950 mt-2">{{ $stats['projects'] }}</p>
      <span class="inline-block mt-3 font-mono text-[11px] font-bold text-rose-600 uppercase">Kelola Proyek &rarr;</span>
    </a>

    <a href="{{ route('admin.keahlian.index') }}" class="pixel-card relative rounded-2xl bg-white p-6 block hover:-translate-y-0.5 transition">
      <span class="font-mono text-xs font-bold uppercase text-zinc-500">Keahlian &amp; Tech</span>
      <p class="font-display text-5xl text-zinc-950 mt-2">{{ $stats['skills'] }}</p>
      <span class="inline-block mt-3 font-mono text-[11px] font-bold text-rose-600 uppercase">Kelola Keahlian &rarr;</span>
    </a>

    <a href="{{ route('admin.jasa.index') }}" class="pixel-card relative rounded-2xl bg-white p-6 block hover:-translate-y-0.5 transition">
      <span class="font-mono text-xs font-bold uppercase text-zinc-500">Layanan &amp; Jasa</span>
      <p class="font-display text-5xl text-zinc-950 mt-2">{{ $stats['services'] }}</p>
      <span class="inline-block mt-3 font-mono text-[11px] font-bold text-rose-600 uppercase">Kelola Jasa &rarr;</span>
    </a>

    <a href="{{ route('admin.cara-kerja.index') }}" class="pixel-card relative rounded-2xl bg-white p-6 block hover:-translate-y-0.5 transition">
      <span class="font-mono text-xs font-bold uppercase text-zinc-500">Cara Kerja</span>
      <p class="font-display text-5xl text-zinc-950 mt-2">{{ $stats['workflow_steps'] }}</p>
      <span class="inline-block mt-3 font-mono text-[11px] font-bold text-rose-600 uppercase">Kelola Langkah &rarr;</span>
    </a>

    <a href="{{ route('admin.klien.index') }}" class="pixel-card relative rounded-2xl bg-white p-6 block hover:-translate-y-0.5 transition">
      <span class="font-mono text-xs font-bold uppercase text-zinc-500">Partner Klien</span>
      <p class="font-display text-5xl text-zinc-950 mt-2">{{ $stats['clients'] }}</p>
      <span class="inline-block mt-3 font-mono text-[11px] font-bold text-rose-600 uppercase">Kelola Klien &rarr;</span>
    </a>

    <a href="{{ route('admin.testimoni.index') }}" class="pixel-card relative rounded-2xl bg-white p-6 block hover:-translate-y-0.5 transition">
      <span class="font-mono text-xs font-bold uppercase text-zinc-500">Testimoni</span>
      <p class="font-display text-5xl text-zinc-950 mt-2">{{ $stats['testimonials'] }}</p>
      <span class="inline-block mt-3 font-mono text-[11px] font-bold text-rose-600 uppercase">Kelola Testimoni &rarr;</span>
    </a>
  </div>

  <!-- Quick Links to Singleton Menu Editors -->
  <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <a href="{{ route('admin.settings.edit') }}" class="pixel-card relative rounded-2xl bg-white p-6 flex items-center justify-between">
      <div>
        <span class="font-mono text-[11px] font-bold uppercase text-rose-600">Menu Beranda &amp; Kontak</span>
        <h2 class="font-display text-2xl uppercase mt-1">Hero, Sosial Media &amp; Footer</h2>
      </div>
      <i class="fa-solid fa-arrow-right text-lg text-rose-600"></i>
    </a>

    <a href="{{ route('admin.about.edit') }}" class="pixel-card relative rounded-2xl bg-white p-6 flex items-center justify-between">
      <div>
        <span class="font-mono text-[11px] font-bold uppercase text-rose-600">Menu Tentang Saya</span>
        <h2 class="font-display text-2xl uppercase mt-1">Bio Full Stack &amp; Metrik Angka</h2>
      </div>
      <i class="fa-solid fa-arrow-right text-lg text-rose-600"></i>
    </a>
  </div>
@endsection
