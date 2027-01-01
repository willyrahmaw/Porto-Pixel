@extends('layouts.app')

@section('title', 'Willy Rahma Wijaya — Creative Web Developer')

@section('content')
  <!-- ======================================================================
       SECTION 1: ETHEREAL EDITORIAL SERIF HERO (PORTRAIT ANCHORED IN HERO)
       ====================================================================== -->
  <section id="hero" class="relative min-h-screen w-full overflow-hidden flex flex-col items-center justify-between pt-8 sm:pt-12">

    <!-- Top-Right Hero Language Switcher (ID | EN) -->
    @php $heroLocale = app()->getLocale(); @endphp
    <div class="absolute top-5 right-5 sm:right-8 z-40 inline-flex items-center rounded-full bg-white/90 backdrop-blur-md border border-zinc-900/10 p-1 shadow-md font-mono text-[11px] font-bold">
      <a href="{{ route('lang.switch', 'id') }}" class="px-3 py-1 rounded-full {{ $heroLocale === 'id' ? 'bg-rose-600 text-white' : 'text-zinc-600 hover:text-zinc-950' }} transition">ID</a>
      <a href="{{ route('lang.switch', 'en') }}" class="px-3 py-1 rounded-full {{ $heroLocale === 'en' ? 'bg-rose-600 text-white' : 'text-zinc-600 hover:text-zinc-950' }} transition">EN</a>
    </div>

    <!-- Layer 0: Pixel-Art Sakura & Cityscape Background -->
    <div class="absolute inset-0 pointer-events-none select-none z-0" aria-hidden="true">
      <img
        src="{{ asset('assets/images/hero-bg-pixel.jpg') }}"
        alt=""
        fetchpriority="high"
        decoding="async"
        class="pixel-art-img w-full h-full object-cover object-bottom dark:opacity-25 dark:contrast-125 transition-opacity duration-300"
      />
    </div>

    <!-- Layer 1: Top-Center Editorial Serif Headline + Pill CTA -->
    <div
      id="bg-typography"
      class="relative z-40 w-full max-w-4xl mx-auto px-5 text-center flex flex-col items-center"
    >
      <h1 class="editorial-serif-hero text-zinc-950 dark:text-white mb-5 sm:mb-6">
        <span class="block">{{ $siteSettings->hero_greeting }}</span>
        <span class="block">
          {{ $siteSettings->hero_intro_prefix }}
          <em class="italic text-rose-600 dark:text-rose-400 font-normal">
            <span id="hero-typed-role" data-roles='@json($siteSettings->hero_typed_roles)'>{{ $siteSettings->hero_typed_roles[0] ?? 'Web Developer' }}</span><span class="typed-cursor" aria-hidden="true">|</span>
          </em>
        </span>
        <span class="block">{{ $siteSettings->hero_location }}</span>
      </h1>

      <!-- Twin Pill CTA + Circular Phone & Social Buttons -->
      <div id="hero-dock" class="inline-flex flex-wrap items-center justify-center gap-2.5 transition-opacity duration-300">
        <a
          href="#proyek"
          class="inline-flex items-center justify-center px-6 sm:px-7 py-3 rounded-full bg-rose-600 hover:bg-rose-700 text-white text-[11px] sm:text-xs font-extrabold uppercase tracking-[0.16em] shadow-[0_0_28px_rgba(225,29,72,0.42)] transition-all duration-200 hover:-translate-y-0.5"
        >
          {{ tr('Lihat Karya Saya') }}
        </a>
        <a
          href="#kontak"
          aria-label="Hubungi Willy"
          title="Hubungi Willy"
          class="w-11 h-11 rounded-full bg-rose-600 hover:bg-rose-700 text-white flex items-center justify-center shadow-[0_0_24px_rgba(225,29,72,0.4)] transition-all duration-200 hover:-translate-y-0.5"
        >
          <i class="fa-solid fa-phone text-xs"></i>
        </a>

        <span class="hidden sm:inline-block w-[1px] h-5 bg-zinc-900/15 dark:bg-white/20 mx-0.5" aria-hidden="true"></span>

        <a
          href="{{ $siteSettings->github_url }}"
          target="_blank"
          rel="noopener noreferrer"
          aria-label="GitHub"
          title="GitHub"
          class="w-11 h-11 rounded-full bg-white/85 dark:bg-zinc-900/85 backdrop-blur-md border border-rose-600/20 dark:border-white/15 text-zinc-800 dark:text-zinc-200 hover:bg-rose-600 hover:text-white hover:border-transparent flex items-center justify-center shadow-[0_0_18px_rgba(225,29,72,0.12)] transition-all duration-200 hover:-translate-y-0.5"
        >
          <i class="fa-brands fa-github text-base"></i>
        </a>
        <a
          href="{{ $siteSettings->instagram_url }}"
          target="_blank"
          rel="noopener noreferrer"
          aria-label="Instagram"
          title="Instagram"
          class="w-11 h-11 rounded-full bg-white/85 dark:bg-zinc-900/85 backdrop-blur-md border border-rose-600/20 dark:border-white/15 text-zinc-800 dark:text-zinc-200 hover:bg-rose-600 hover:text-white hover:border-transparent flex items-center justify-center shadow-[0_0_18px_rgba(225,29,72,0.12)] transition-all duration-200 hover:-translate-y-0.5"
        >
          <i class="fa-brands fa-instagram text-base"></i>
        </a>
        <a
          href="{{ $siteSettings->linkedin_url }}"
          target="_blank"
          rel="noopener noreferrer"
          aria-label="LinkedIn"
          title="LinkedIn"
          class="w-11 h-11 rounded-full bg-white/85 dark:bg-zinc-900/85 backdrop-blur-md border border-rose-600/20 dark:border-white/15 text-zinc-800 dark:text-zinc-200 hover:bg-rose-600 hover:text-white hover:border-transparent flex items-center justify-center shadow-[0_0_18px_rgba(225,29,72,0.12)] transition-all duration-200 hover:-translate-y-0.5"
        >
          <i class="fa-brands fa-linkedin-in text-base"></i>
        </a>
      </div>
    </div>

    <!-- Layer 2: Subtle Cardless Tech Stack Icons (Mid-Lower Left & Right) -->
    <div
      id="hero-orbit-left"
      class="hidden md:block absolute left-8 lg:left-14 xl:left-20 top-[56%] -translate-y-1/2 z-30 pointer-events-none transition-opacity duration-300"
    >
      <div class="flex flex-col items-start gap-3 animate-float-left">
        <div class="flex items-center gap-4 text-2xl lg:text-3xl">
          <i class="fa-brands fa-html5 text-[#E34F26]" title="HTML5"></i>
          <i class="fa-brands fa-css3-alt text-[#1572B6]" title="CSS3"></i>
          <i class="fa-brands fa-js text-[#E5B800] dark:text-[#F7DF1E]" title="JavaScript"></i>
          <i class="fa-brands fa-react text-[#06B6D4]" title="React"></i>
        </div>
        <div class="flex items-center gap-2 font-mono text-[10px] font-bold uppercase tracking-widest text-zinc-700 dark:text-zinc-300">
          <span class="w-4 h-[1.5px] bg-rose-600"></span>
          <span>Frontend Stack</span>
        </div>
      </div>
    </div>

    <div
      id="hero-orbit-right"
      class="hidden md:block absolute right-8 lg:right-14 xl:right-20 top-[56%] -translate-y-1/2 z-30 pointer-events-none transition-opacity duration-300"
    >
      <div class="flex flex-col items-end gap-3 animate-float-right">
        <div class="flex items-center gap-4 text-2xl lg:text-3xl">
          <i class="fa-brands fa-php text-[#777BB4]" title="PHP"></i>
          <i class="fa-brands fa-laravel text-[#FF2D20]" title="Laravel"></i>
          <i class="fa-brands fa-node-js text-[#339933]" title="Node.js"></i>
          <i class="fa-brands fa-git-alt text-[#F05032]" title="Git"></i>
        </div>
        <div class="flex items-center gap-2 font-mono text-[10px] font-bold uppercase tracking-widest text-zinc-700 dark:text-zinc-300">
          <span>Backend &amp; Tools</span>
          <span class="w-4 h-[1.5px] bg-rose-600"></span>
        </div>
      </div>
    </div>

    <!-- Layer 4: Bottom-Centered Large Portrait Fixed in Hero (with Pixel Loupe) -->
    <div class="relative z-30 w-full flex justify-center items-end pointer-events-none -mt-3 sm:-mt-5">
      <div
        id="hero-photo-anchor"
        class="relative w-[98vw] max-w-[500px] sm:max-w-[600px] lg:w-[min(56vw,78vh)] lg:max-w-[760px] xl:max-w-[820px] aspect-[24/25] pointer-events-auto"
      >
        <div id="travelling-subject" class="w-full h-full">
          <div
            id="portrait-stage"
            class="subject-stage animate-zoom-reveal relative w-full h-full cursor-none"
          >
            <!-- Base Cutout: Pixel Art Willy -->
            <img
              src="{{ asset('assets/images/willy-pixel-cutout.png?v=2') }}"
              alt="Willy Rahma Wijaya - Pixel Art"
              fetchpriority="high"
              decoding="async"
              class="pixel-art-img absolute inset-0 w-full h-full object-contain object-bottom select-none pointer-events-none"
              draggable="false"
            />

            <!-- Top Clipped Cutout: Real Willy (Revealed inside Magnifying Glass!) -->
            <div
              id="portrait-pixel-layer"
              class="portrait-overlay smooth-clip absolute inset-0 w-full h-full pointer-events-none"
              style="clip-path: circle(0px at 50% 45%);"
            >
              <img
                src="{{ asset('assets/images/willy-real-cutout.png?v=2') }}"
                alt="Willy Rahma Wijaya - Foto Asli"
                class="w-full h-full object-contain object-bottom select-none"
                draggable="false"
              />
            </div>

            <div
              id="loupe-lens"
              class="loupe-lens absolute z-30 opacity-0 pointer-events-none"
              style="left: 50%; top: 45%;"
              aria-hidden="true"
            >
              <span class="loupe-handle"></span>
              <span class="absolute -bottom-6 left-1/2 -translate-x-1/2 px-2 py-0.5 rounded-full bg-zinc-950/90 text-white font-mono text-[9px] font-bold tracking-widest uppercase whitespace-nowrap border border-white/25 shadow">
                REAL VIEW
              </span>
            </div>
          </div>
        </div>
      </div>
    </div>

  </section>

  <!-- KINETIC EDITORIAL MARQUEE DIVIDER -->
  @php
    $marqueeItems = $siteSettings->marquee_items ?: ['WILLY RAHMA WIJAYA', 'CREATIVE WEB DEVELOPER', 'FRONTEND ARCHITECTURE', 'INTERACTIVE UI / UX', 'HIGH PERFORMANCE WEB'];
  @endphp
  <div class="relative z-20 w-full bg-zinc-950 text-white py-3.5 border-y border-white/10 overflow-hidden select-none shadow-xl">
    <div class="marquee-track flex items-center gap-8 font-mono text-xs sm:text-sm font-bold tracking-[0.2em] uppercase">
      <div class="flex items-center gap-8 shrink-0">
        @foreach($marqueeItems as $item)
          <span>{{ $item }}</span>
          <span class="text-rose-500">✦</span>
        @endforeach
      </div>
      <div class="flex items-center gap-8 shrink-0" aria-hidden="true">
        @foreach($marqueeItems as $item)
          <span>{{ $item }}</span>
          <span class="text-rose-500">✦</span>
        @endforeach
      </div>
    </div>
  </div>

  @include('sections.tentang')
  @include('sections.proyek', ['limit' => 5])
  @include('sections.keahlian')
  @include('sections.jasa')
  @include('sections.cara-kerja')
  @include('sections.klien')
  @include('sections.kontak')
@endsection
