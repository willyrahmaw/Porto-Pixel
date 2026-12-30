  <!-- FLOATING CAPSULE GLASS NAVBAR (Hidden in Hero on Home, Visible Elsewhere & On Scroll) -->
  @php
    $isHome = request()->routeIs('home');
  @endphp
  <header
    id="main-navbar"
    class="fixed top-4 sm:top-5 inset-x-0 z-50 px-4 sm:px-8 transition-all duration-300 {{ $isHome ? 'opacity-0 -translate-y-4 pointer-events-none' : '' }}"
  >
    <div class="max-w-4xl mx-auto h-13 sm:h-14 px-2.5 sm:px-3 rounded-full backdrop-blur-xl bg-white/85 dark:bg-zinc-900/80 border border-zinc-900/12 dark:border-white/15 shadow-[0_8px_32px_rgba(0,0,0,0.08)] flex items-center justify-between gap-4">
      <!-- Mini Avatar Brand -->
      <a href="{{ route('home') }}" class="group inline-flex items-center gap-2.5 pl-0.5 shrink-0" aria-label="Beranda Willy Rahma Wijaya">
        <span class="w-9 h-9 rounded-full overflow-hidden bg-rose-600 border border-white/30 shadow-sm transition-transform duration-300 group-hover:scale-105">
          <img src="{{ asset('assets/images/willy-real-cutout.png?v=2') }}" alt="Willy" class="w-full h-full object-cover object-top" />
        </span>
        <span class="md:hidden font-extrabold text-xs tracking-tight text-zinc-900 dark:text-white">WILLY</span>
      </a>

      <!-- Center Nav Links (Direct Section Anchors) -->
      <nav class="hidden md:flex items-center gap-5 lg:gap-6 text-[11px] font-bold uppercase tracking-[0.12em] text-zinc-600" aria-label="Navigasi Utama">
        <a href="{{ url('/#hero') }}" data-nav="hero" class="nav-spy text-rose-600 transition">{{ tr('Beranda') }}</a>
        <a href="{{ url('/#tentang') }}" data-nav="tentang" class="nav-spy hover:text-zinc-950 transition">{{ tr('Tentang') }}</a>
        <a href="{{ url('/#proyek') }}" data-nav="proyek" class="nav-spy hover:text-zinc-950 transition">{{ tr('Proyek') }}</a>
        <a href="{{ url('/#keahlian') }}" data-nav="keahlian" class="nav-spy hover:text-zinc-950 transition">{{ tr('Keahlian') }}</a>
        <a href="{{ url('/#jasa') }}" data-nav="jasa" class="nav-spy hover:text-zinc-950 transition">{{ tr('Jasa') }}</a>
        <a href="{{ url('/#cara-kerja') }}" data-nav="cara-kerja" class="nav-spy hover:text-zinc-950 transition">{{ tr('Cara Kerja') }}</a>
        <a href="{{ url('/#klien') }}" data-nav="klien" class="nav-spy hover:text-zinc-950 transition">{{ tr('Klien') }}</a>
      </nav>

      <!-- Right Controls: Language Switcher + Circular Contact Button + Mobile Trigger -->
      <div class="flex items-center gap-2 shrink-0">
        @php $curLocale = app()->getLocale(); @endphp
        <div class="inline-flex items-center rounded-full bg-zinc-100 border border-zinc-200 p-0.5 font-mono text-[10px] font-bold">
          <a href="{{ route('lang.switch', 'id') }}" class="px-2.5 py-1 rounded-full {{ $curLocale === 'id' ? 'bg-rose-600 text-white' : 'text-zinc-600 hover:text-zinc-950' }} transition">ID</a>
          <a href="{{ route('lang.switch', 'en') }}" class="px-2.5 py-1 rounded-full {{ $curLocale === 'en' ? 'bg-rose-600 text-white' : 'text-zinc-600 hover:text-zinc-950' }} transition">EN</a>
        </div>

        <a href="{{ url('/#kontak') }}" aria-label="{{ tr('Hubungi Saya') }}" title="{{ tr('Hubungi Saya') }}" class="w-9 h-9 rounded-full bg-zinc-950 border border-zinc-900/10 text-white flex items-center justify-center hover:bg-rose-600 hover:border-transparent transition-all duration-200">
          <i class="fa-solid fa-phone text-xs"></i>
        </a>

        <button id="mobile-menu-btn" type="button" class="md:hidden w-9 h-9 rounded-full border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-zinc-800 dark:text-white flex items-center justify-center" aria-label="Buka Menu" aria-expanded="false">
          <svg id="menu-icon-open" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h10" />
          </svg>
          <svg id="menu-icon-close" class="w-4 h-4 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
      </div>
    </div>

    <div id="mobile-menu" class="hidden md:hidden max-w-4xl mx-auto mt-2 rounded-2xl bg-white/95 backdrop-blur-xl border border-zinc-200 p-4 space-y-2 shadow-xl">
      <a href="{{ url('/#hero') }}" class="block py-1.5 text-sm font-bold text-rose-600">Home</a>
      <a href="{{ url('/#tentang') }}" class="block py-1.5 text-sm font-semibold text-zinc-700">Tentang</a>
      <a href="{{ url('/#proyek') }}" class="block py-1.5 text-sm font-semibold text-zinc-700">Proyek</a>
      <a href="{{ url('/#keahlian') }}" class="block py-1.5 text-sm font-semibold text-zinc-700">Keahlian</a>
      <a href="{{ url('/#jasa') }}" class="block py-1.5 text-sm font-semibold text-zinc-700">Jasa</a>
      <a href="{{ url('/#cara-kerja') }}" class="block py-1.5 text-sm font-semibold text-zinc-700">Cara Kerja</a>
      <a href="{{ url('/#klien') }}" class="block py-1.5 text-sm font-semibold text-zinc-700">Klien</a>
      <a href="{{ url('/#kontak') }}" class="block text-center py-2.5 rounded-full bg-rose-600 hover:bg-rose-700 text-white text-sm font-bold">Hubungi Saya</a>
    </div>
  </header>
