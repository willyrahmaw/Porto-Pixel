  <!-- ======================================================================
       SECTION 5: LAYANAN & JASA WEB DEVELOPMENT
       ====================================================================== -->
  <section id="jasa" class="relative py-24 sm:py-32 px-5 sm:px-8 overflow-x-clip">
    <!-- Pixel-Art Coding Desk Background -->
    <div class="pixel-bg-blend absolute inset-0 pointer-events-none select-none z-0 overflow-hidden" aria-hidden="true">
      <img
        src="{{ asset('assets/images/tech-bg-pixel.jpg?v=2') }}"
        alt=""
        class="pixel-art-img w-full h-full object-cover object-bottom dark:opacity-22 dark:contrast-125 transition-opacity duration-300"
      />
    </div>

    <div class="max-w-7xl mx-auto relative z-10">
      <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-2 sm:mb-4 relative z-10 reveal-on-scroll">
        <div class="pb-4 md:pb-12">
          <div class="inline-flex items-center gap-3 mb-4">
            <span class="w-8 h-[2px] bg-rose-600 rounded-full"></span>
            <span class="font-mono text-xs font-bold tracking-[0.22em] uppercase text-rose-600 dark:text-rose-400">
              05 // Layanan &amp; Jasa
            </span>
          </div>
          <h2 class="font-display text-4xl sm:text-5xl lg:text-6xl uppercase tracking-tight text-zinc-950 dark:text-white leading-[0.95]">
            SOLUSI WEB YANG
            <span class="text-rose-600 dark:text-rose-500">
              SIAP MEMBANTU BISNISMU.
            </span>
          </h2>
        </div>
        <div class="flex items-end gap-4 md:justify-end">
          <p class="font-mono text-xs text-zinc-500 dark:text-zinc-400 max-w-xs md:text-right pb-4 md:pb-12">
            // Mulai dari bangun website baru, perawatan rutin, hingga perbaikan bug &amp; pengembangan fitur.
          </p>
          <img
            src="{{ asset('assets/images/willy-pixel-arms.png') }}"
            alt="Willy Pixel Crossed Arms"
            class="pixel-art-img relative z-0 -mb-16 sm:-mb-24 lg:-mb-32 w-96 h-72 sm:w-[32rem] sm:h-[25rem] lg:w-[38rem] lg:h-[30rem] object-contain object-bottom shrink-0 pointer-events-none drop-shadow-[5px_5px_0_rgba(9,9,11,0.22)]"
          />
        </div>
      </div>

      <div class="pixel-card relative z-20 grid grid-cols-1 md:grid-cols-2 gap-px bg-zinc-200 dark:bg-zinc-800 rounded-2xl overflow-hidden border border-zinc-200 dark:border-zinc-800 reveal-on-scroll">
        @php
          $serviceColors = [
            'rose' => ['icon' => 'bg-rose-600 shadow-rose-600/20', 'badge' => 'bg-rose-500/10 border-rose-500/20 text-rose-600 dark:text-rose-400', 'hover' => 'group-hover:text-rose-600 dark:group-hover:text-rose-400', 'num' => 'group-hover:text-rose-600/25'],
            'orange' => ['icon' => 'bg-orange-600 shadow-orange-600/20', 'badge' => 'bg-orange-500/10 border-orange-500/20 text-orange-600 dark:text-orange-400', 'hover' => 'group-hover:text-orange-600 dark:group-hover:text-orange-400', 'num' => 'group-hover:text-orange-600/25'],
            'cyan' => ['icon' => 'bg-cyan-600 shadow-cyan-600/20', 'badge' => 'bg-cyan-500/10 border-cyan-500/20 text-cyan-600 dark:text-cyan-400', 'hover' => 'group-hover:text-cyan-600 dark:group-hover:text-cyan-400', 'num' => 'group-hover:text-cyan-600/25'],
            'emerald' => ['icon' => 'bg-emerald-600 shadow-emerald-600/20', 'badge' => 'bg-emerald-500/10 border-emerald-500/20 text-emerald-600 dark:text-emerald-400', 'hover' => 'group-hover:text-emerald-600 dark:group-hover:text-emerald-400', 'num' => 'group-hover:text-emerald-600/25'],
          ];
        @endphp

        @foreach($services as $service)
          @php $sc = $serviceColors[$service->accent_color] ?? $serviceColors['rose']; @endphp
          <article class="group relative bg-[#f4f3ef]/80 dark:bg-zinc-900/85 backdrop-blur-[2px] p-7 sm:p-10 flex flex-col justify-between transition-colors duration-300 hover:bg-white/95 dark:hover:bg-zinc-900">
            <div>
              <div class="flex items-start justify-between gap-4 mb-8">
                <div class="flex items-center gap-3">
                  <span class="w-11 h-11 rounded-2xl {{ $sc['icon'] }} text-white flex items-center justify-center shadow-md">
                    <i class="{{ $service->icon_class }} text-base"></i>
                  </span>
                  <span class="px-3 py-1 rounded-full border font-mono text-[10px] font-bold uppercase tracking-widest {{ $sc['badge'] }}">
                    {{ $service->badge }}
                  </span>
                </div>
                <span class="font-display text-5xl sm:text-6xl leading-none text-zinc-900/10 dark:text-white/10 {{ $sc['num'] }} transition-colors select-none">
                  {{ $service->step_number }}
                </span>
              </div>

              <h3 class="font-display text-3xl sm:text-4xl uppercase tracking-tight text-zinc-950 dark:text-white mb-3 {{ $sc['hover'] }} transition-colors">
                {{ $service->title }}
              </h3>
              <p class="text-sm sm:text-base text-zinc-600 dark:text-zinc-400 leading-relaxed mb-8">
                {{ $service->description }}
              </p>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-4 pt-6 border-t border-zinc-200/80 dark:border-zinc-800/80">
              <div class="flex flex-wrap gap-2 font-mono text-[11px] text-zinc-600 dark:text-zinc-400">
                @foreach(($service->tags ?? []) as $tag)
                  <span class="px-2.5 py-1 rounded-lg bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800">{{ $tag }}</span>
                @endforeach
              </div>
              <a href="{{ url('/#kontak') }}" class="inline-flex items-center gap-2 text-xs font-extrabold uppercase tracking-wider text-zinc-950 {{ $sc['hover'] }} transition">
                <span>Konsultasi</span>
                <i class="fa-solid fa-arrow-right transition-transform group-hover:translate-x-1"></i>
              </a>
            </div>
          </article>
        @endforeach
      </div>
    </div>
  </section>
