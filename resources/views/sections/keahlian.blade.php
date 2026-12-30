  <!-- ======================================================================
       SECTION 4: KEAHLIAN & TECH STACK (UNIFIED CARDLESS EDITORIAL SHOWCASE)
       ====================================================================== -->
  <section id="keahlian" class="relative py-24 sm:py-32 px-5 sm:px-8 overflow-x-clip">
    <!-- Pixel-Art Clouds Background -->
    <div class="pixel-bg-blend absolute inset-0 pointer-events-none select-none z-0 overflow-hidden" aria-hidden="true">
      <img
        src="{{ asset('assets/images/clouds-bg-pixel.jpg') }}"
        alt=""
        class="pixel-art-img w-full h-full object-cover object-bottom dark:opacity-20 dark:contrast-125 transition-opacity duration-300"
      />
    </div>

    <div class="max-w-5xl mx-auto relative z-10 text-center">
      <div class="mb-14 sm:mb-16 reveal-on-scroll">
        <div class="inline-flex items-center gap-3 mb-4">
          <span class="w-8 h-[2px] bg-rose-600 rounded-full"></span>
          <span class="font-mono text-xs font-bold tracking-[0.22em] uppercase text-rose-600 dark:text-rose-400">
            04 // Keahlian &amp; Tech Stack
          </span>
          <span class="w-8 h-[2px] bg-rose-600 rounded-full"></span>
        </div>
        <h2 class="font-display text-4xl sm:text-5xl lg:text-6xl uppercase tracking-tight text-zinc-950 dark:text-white leading-[0.95]">
          TEKNOLOGI &amp; ALAT YANG
          <span class="text-rose-600 dark:text-rose-500">SAYA KUASAI.</span>
        </h2>
      </div>

      <div class="skills-focus-group flex flex-wrap items-center justify-center gap-x-8 gap-y-8 sm:gap-x-12 sm:gap-y-10 reveal-on-scroll">
        @foreach($skills as $skill)
          @php
            $isDarkHex = in_array(strtolower($skill->icon_color), ['#18181b', '#27272a', '#09090b', '#000000']);
          @endphp
          <div class="skill-pill group inline-flex items-center gap-3.5 transition-all duration-200 cursor-default">
            <i class="{{ $skill->icon_class }} text-3xl sm:text-4xl transition-transform duration-200 group-hover:scale-115 {{ $isDarkHex ? 'dark:!text-white' : '' }}" style="color: {{ $skill->icon_color }};"></i>
            <span class="font-display text-2xl sm:text-3xl lg:text-4xl tracking-wide uppercase text-zinc-900 dark:text-white">{{ $skill->name }}</span>
          </div>
        @endforeach
      </div>
    </div>
  </section>
