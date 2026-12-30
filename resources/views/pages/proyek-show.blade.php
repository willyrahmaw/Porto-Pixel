@extends('layouts.app')

@section('title', $project->title . ' — Willy Rahma Wijaya')
@section('meta_description', $project->summary)
@if($project->images->isNotEmpty())
  @section('og_image', asset('storage/' . $project->images->first()->image_path))
@endif

@section('content')
  <section class="relative pt-32 pb-24 sm:py-36 px-5 sm:px-8 overflow-x-clip">
    <div class="pixel-bg-blend absolute inset-0 pointer-events-none select-none z-0 overflow-hidden" aria-hidden="true">
      <img
        src="{{ asset('assets/images/project-bg-pixel.jpg') }}"
        alt=""
        class="pixel-art-img w-full h-full object-cover object-bottom dark:opacity-20 dark:contrast-125 transition-opacity duration-300"
      />
    </div>

    <div class="max-w-4xl mx-auto relative z-10">
      <a href="{{ url('/#proyek') }}" class="inline-flex items-center gap-2 font-mono text-xs font-bold uppercase tracking-wider text-zinc-600 hover:text-rose-600 mb-8 transition">
        <i class="fa-solid fa-arrow-left"></i>
        <span>Kembali ke Semua Proyek</span>
      </a>

      <div class="pixel-card rounded-2xl bg-white dark:bg-zinc-900 p-8 sm:p-12">
        <span class="inline-block px-3 py-1 rounded-full bg-rose-500/10 border border-rose-500/20 font-mono text-[11px] font-bold uppercase tracking-wider text-rose-600 dark:text-rose-400 mb-5">
          {{ $project->badge_label }}
        </span>

        <h1 class="font-display text-4xl sm:text-5xl lg:text-6xl uppercase tracking-tight text-zinc-950 dark:text-white leading-[0.95] mb-6">
          {{ $project->title }}
        </h1>

        <p class="text-base sm:text-lg text-zinc-600 dark:text-zinc-300 leading-relaxed mb-8">
          {{ $project->description }}
        </p>

        @if($project->images->isNotEmpty())
          <div class="mb-8 pt-6 border-t border-zinc-200 dark:border-zinc-800">
            <span class="block font-mono text-[11px] font-bold uppercase tracking-widest text-rose-600 mb-4">Galeri Tampilan Proyek ({{ $project->images->count() }})</span>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              @foreach($project->images as $img)
                <a href="{{ asset('storage/' . $img->image_path) }}" target="_blank" rel="noopener noreferrer" class="group block rounded-xl border-2 border-zinc-200 overflow-hidden bg-zinc-50 hover:border-rose-600 transition">
                  <img src="{{ asset('storage/' . $img->image_path) }}" alt="{{ $project->title }}" class="w-full h-56 object-cover group-hover:scale-[1.03] transition-transform duration-300" />
                </a>
              @endforeach
            </div>
          </div>
        @endif

        <div class="mb-8 pt-6 border-t border-zinc-200 dark:border-zinc-800">
          <span class="block font-mono text-[11px] font-bold uppercase tracking-widest text-zinc-400 mb-3">Tech Stack yang Digunakan</span>
          <div class="flex flex-wrap gap-2">
            @foreach(($project->tech_stack ?? []) as $tech)
              <span class="px-3.5 py-1.5 rounded-lg bg-zinc-100 dark:bg-zinc-800 font-mono text-xs font-semibold text-zinc-800 dark:text-zinc-200">{{ $tech }}</span>
            @endforeach
          </div>
        </div>

        <div class="flex flex-wrap items-center gap-3">
          <a href="{{ url('/#kontak') }}" class="inline-flex items-center gap-2 px-6 py-3.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-extrabold uppercase tracking-wider shadow-[4px_4px_0_0_rgba(225,29,72,0.35)] transition">
            <span>Diskusi Proyek Serupa</span>
            <i class="fa-solid fa-arrow-right"></i>
          </a>
          <a href="{{ $project->repo_url ?: $siteSettings->github_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 px-5 py-3.5 rounded-xl border border-zinc-300 dark:border-zinc-700 text-xs font-bold uppercase tracking-wider text-zinc-800 dark:text-zinc-200 hover:border-zinc-950 dark:hover:border-white transition">
            <i class="fa-brands fa-github"></i>
            <span>Lihat Repository</span>
          </a>
        </div>
      </div>
    </div>
  </section>
@endsection
