  <!-- ========================================================================
       NEO-PIXEL EDITORIAL FOOTER (MATCHING SITE THEME & PIXEL CARDS)
       ======================================================================== -->
  <footer id="main-footer" class="relative text-zinc-950 dark:text-white pt-14 sm:pt-20 pb-8 px-5 sm:px-8 overflow-hidden">
    <!-- Pixel-Art Sakura Lake & Torii Gate Background -->
    <div class="pixel-bg-blend-top absolute inset-0 pointer-events-none select-none z-0 overflow-hidden" aria-hidden="true">
      <img
        src="{{ asset('assets/images/footer-bg-pixel.jpg') }}"
        alt=""
        class="pixel-art-img w-full h-full object-cover object-bottom dark:opacity-25 dark:contrast-125 transition-opacity duration-300"
      />
    </div>

    <div class="max-w-7xl mx-auto relative z-10">

      <!-- 1. FLOATING NEO-PIXEL CTA CARD WITH PIXEL SIGNATURE -->
      <div class="pixel-card relative rounded-2xl bg-white dark:bg-zinc-900 p-7 sm:py-9 sm:px-10 lg:py-11 lg:px-12 mb-12 overflow-hidden">
        <!-- Pixel Art Peace Sign Mascot (Anchored Flush to Bottom Border, Doesn't Stretch Card Height) -->
        <img
          src="{{ asset('assets/images/willy-pixel-peace.png?v=2') }}"
          alt="Willy Pixel Peace"
          class="pixel-art-img hidden sm:block sm:absolute sm:bottom-0 sm:left-2 lg:left-4 sm:w-64 sm:h-52 lg:w-72 lg:h-56 object-contain object-bottom pointer-events-none select-none z-10 drop-shadow-[4px_4px_0_rgba(225,29,72,0.35)]"
        />

        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6 sm:pl-56 lg:pl-64 relative z-20">
          <div>
            <span class="font-mono text-[11px] font-bold uppercase tracking-widest text-rose-600">// {{ tr('1 Klien • 1 Fokus') }}</span>
            <h2 class="font-display text-3xl sm:text-4xl lg:text-5xl uppercase tracking-tight text-zinc-950 leading-[0.95] mt-1">
              {{ tr($siteSettings->footer_cta_title) }}
            </h2>
          </div>

          <div class="flex flex-wrap items-center gap-3 shrink-0">
            <a href="{{ url('/#kontak') }}" class="group inline-flex items-center gap-2.5 px-6 py-3.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-extrabold uppercase tracking-wider shadow-[4px_4px_0_0_rgba(225,29,72,0.35)] hover:-translate-y-0.5 transition">
              <span>{{ tr('Mulai Konsultasi') }}</span>
              <i class="fa-solid fa-arrow-right transition-transform group-hover:translate-x-1"></i>
            </a>
            <a href="{{ url('/#hero') }}" class="group inline-flex items-center gap-2 px-5 py-3.5 rounded-xl bg-zinc-100 hover:bg-zinc-950 hover:text-white border border-zinc-200 text-xs font-mono font-bold uppercase tracking-wider transition">
              <span>{{ tr('Ke Atas') }}</span>
              <i class="fa-solid fa-rocket transition-transform group-hover:-translate-y-1"></i>
            </a>
          </div>
        </div>

        <!-- Mobile Mascot (Below CTA on narrow screens, flush to bottom border) -->
        <div class="sm:hidden flex justify-center mt-4 -mb-7">
          <img
            src="{{ asset('assets/images/willy-pixel-peace.png?v=2') }}"
            alt="Willy Pixel Peace"
            class="pixel-art-img w-52 h-40 object-contain object-bottom pointer-events-none select-none drop-shadow-[4px_4px_0_rgba(225,29,72,0.35)]"
          />
        </div>
      </div>

      <!-- 2. ULTRA-CLEAN HORIZONTAL DOCK (LIVE CLOCK + NAV PILLS + SOCIALS) -->
      <div class="flex flex-col lg:flex-row items-center justify-between gap-6 pb-10 border-b border-zinc-900/10 dark:border-white/10">
        <!-- Live WIB Clock + Visitor Counter -->
        <div class="flex flex-wrap items-center justify-center gap-2.5">
          <div class="inline-flex items-center gap-3 px-4 py-2 rounded-full bg-white/85 border border-zinc-900/10 font-mono text-xs text-zinc-700 shadow-sm">
            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
            <span>Indonesia (WIB) &bull; <strong id="footer-wib-clock" class="text-zinc-950">--:--:--</strong></span>
          </div>
          <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/85 border border-zinc-900/10 font-mono text-xs text-zinc-700 shadow-sm" title="Total Pageviews: {{ number_format($visitorSummary['total_hits']) }}">
            <i class="fa-solid fa-eye text-rose-600 text-[11px]"></i>
            <span>Pengunjung: <strong class="text-zinc-950">{{ number_format($visitorSummary['total_unique']) }}</strong></span>
            <span class="text-zinc-300">|</span>
            <span>Hari Ini: <strong class="text-rose-600">{{ number_format($visitorSummary['today_unique']) }}</strong></span>
          </div>
        </div>

        <!-- Clean Pill Nav (Direct Section Anchors) -->
        <nav class="flex flex-wrap items-center justify-center gap-1.5 sm:gap-2 text-xs font-bold uppercase tracking-wider text-zinc-600" aria-label="Navigasi Footer">
          <a href="{{ url('/#hero') }}" class="px-3 py-1.5 rounded-full hover:bg-rose-600 hover:text-white transition">{{ tr('Beranda') }}</a>
          <a href="{{ url('/#tentang') }}" class="px-3 py-1.5 rounded-full hover:bg-rose-600 hover:text-white transition">{{ tr('Tentang') }}</a>
          <a href="{{ url('/#proyek') }}" class="px-3 py-1.5 rounded-full hover:bg-rose-600 hover:text-white transition">{{ tr('Proyek') }}</a>
          <a href="{{ url('/#keahlian') }}" class="px-3 py-1.5 rounded-full hover:bg-rose-600 hover:text-white transition">{{ tr('Keahlian') }}</a>
          <a href="{{ url('/#jasa') }}" class="px-3 py-1.5 rounded-full hover:bg-rose-600 hover:text-white transition">{{ tr('Jasa') }}</a>
          <a href="{{ url('/#cara-kerja') }}" class="px-3 py-1.5 rounded-full hover:bg-rose-600 hover:text-white transition">{{ tr('Cara Kerja') }}</a>
          <a href="{{ url('/#klien') }}" class="px-3 py-1.5 rounded-full hover:bg-rose-600 hover:text-white transition">{{ tr('Klien') }}</a>
          <a href="{{ url('/#kontak') }}" class="px-3 py-1.5 rounded-full hover:bg-rose-600 hover:text-white transition">{{ tr('Kontak') }}</a>
        </nav>

        <!-- Socials (Unified Rose Theme) -->
        <div class="flex items-center gap-2.5">
          <a href="{{ $siteSettings->github_url }}" target="_blank" rel="noopener noreferrer" aria-label="GitHub" class="w-10 h-10 rounded-full bg-white/85 dark:bg-zinc-900/85 border border-rose-600/20 dark:border-white/15 flex items-center justify-center text-zinc-800 dark:text-zinc-200 hover:bg-rose-600 hover:text-white hover:border-transparent hover:-translate-y-1 transition-all shadow-sm">
            <i class="fa-brands fa-github text-base"></i>
          </a>
          <a href="{{ $siteSettings->linkedin_url }}" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn" class="w-10 h-10 rounded-full bg-white/85 dark:bg-zinc-900/85 border border-rose-600/20 dark:border-white/15 flex items-center justify-center text-zinc-800 dark:text-zinc-200 hover:bg-rose-600 hover:text-white hover:border-transparent hover:-translate-y-1 transition-all shadow-sm">
            <i class="fa-brands fa-linkedin-in text-base"></i>
          </a>
          <a href="{{ $siteSettings->instagram_url }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram" class="w-10 h-10 rounded-full bg-white/85 dark:bg-zinc-900/85 border border-rose-600/20 dark:border-white/15 flex items-center justify-center text-zinc-800 dark:text-zinc-200 hover:bg-rose-600 hover:text-white hover:border-transparent hover:-translate-y-1 transition-all shadow-sm">
            <i class="fa-brands fa-instagram text-base"></i>
          </a>
          <a href="https://wa.me/{{ $siteSettings->whatsapp_number }}" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp" class="w-10 h-10 rounded-full bg-white/85 dark:bg-zinc-900/85 border border-rose-600/20 dark:border-white/15 flex items-center justify-center text-zinc-800 dark:text-zinc-200 hover:bg-rose-600 hover:text-white hover:border-transparent hover:-translate-y-1 transition-all shadow-sm">
            <i class="fa-brands fa-whatsapp text-base"></i>
          </a>
          @if(!empty($siteSettings->whatsapp_number_2))
            <a href="https://wa.me/{{ $siteSettings->whatsapp_number_2 }}" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp 2" title="WhatsApp 2" class="w-10 h-10 rounded-full bg-white/85 dark:bg-zinc-900/85 border border-rose-600/20 dark:border-white/15 flex items-center justify-center text-zinc-800 dark:text-zinc-200 hover:bg-rose-600 hover:text-white hover:border-transparent hover:-translate-y-1 transition-all shadow-sm">
              <i class="fa-brands fa-whatsapp text-base"></i>
            </a>
          @endif
        </div>
      </div>

      <!-- 3. INTERACTIVE CURSOR-SPOTLIGHT WORDMARK REVEAL -->
      <div class="py-8 sm:py-10 text-center select-none overflow-hidden">
        <div id="footer-wordmark" class="footer-wordmark-wrap relative inline-block cursor-default">
          <p class="footer-wordmark-text footer-wordmark-outline uppercase">
            WILLY RAHMA WIJAYA
          </p>
          <p class="footer-wordmark-text footer-wordmark-glow absolute inset-0 uppercase pointer-events-none" aria-hidden="true">
            WILLY RAHMA WIJAYA
          </p>
        </div>
      </div>

      <!-- 4. BOTTOM COPYRIGHT STRIP -->
      <div class="flex flex-col sm:flex-row items-center justify-between gap-3 pt-4 border-t border-zinc-900/10 dark:border-white/10 text-xs font-mono text-zinc-600 dark:text-zinc-400">
        <p>{{ $siteSettings->copyright_text }}</p>
        <p class="flex items-center gap-2">
          <span>Arahkan kursor ke nama di atas</span>
          <span class="text-rose-600 dark:text-rose-500">&bull;</span>
          <a href="{{ route('admin.login') }}" class="hover:text-rose-600 transition">Admin Portal</a>
        </p>
      </div>

    </div>
  </footer>
