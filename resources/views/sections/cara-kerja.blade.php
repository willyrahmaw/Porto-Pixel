  <!-- ======================================================================
       SECTION 6: 1 KLIEN, 1 FOKUS — HORIZONTAL 3-STEP EDITORIAL PROCESS
       ====================================================================== -->
  <section id="cara-kerja" class="relative py-24 sm:py-32 px-5 sm:px-8 overflow-x-clip">
    <!-- Pixel-Art Clouds Background -->
    <div class="pixel-bg-blend absolute inset-0 pointer-events-none select-none z-0 overflow-hidden" aria-hidden="true">
      <img
        src="{{ asset('assets/images/clouds-bg-pixel.jpg') }}"
        alt=""
        class="pixel-art-img w-full h-full object-cover object-bottom dark:opacity-20 dark:contrast-125 transition-opacity duration-300"
      />
    </div>

    <div class="max-w-7xl mx-auto relative z-10">
      <div class="max-w-3xl mx-auto text-center mb-16 sm:mb-20 reveal-on-scroll">
        <div class="inline-flex items-center gap-2.5 px-4 py-1.5 rounded-full bg-rose-600 text-white font-mono text-xs font-bold uppercase tracking-widest mb-5 shadow-lg shadow-rose-500/25">
          <span class="w-2 h-2 rounded-full bg-white animate-pulse"></span>
          <span>1 Klien &bull; 1 Fokus</span>
        </div>

        <h2 class="font-display text-4xl sm:text-5xl lg:text-6xl uppercase tracking-tight text-zinc-950 dark:text-white leading-[0.95] mb-6">
          CARA KERJA SAYA &mdash;
          <span class="text-rose-600 dark:text-rose-500">3 LANGKAH JELAS.</span>
        </h2>

        <p class="text-base sm:text-lg font-medium italic text-zinc-600 dark:text-zinc-300 leading-relaxed">
          &ldquo;Bukan sekadar membangun lalu pergi &mdash; saya tetap siap mendampingi setiap kali Anda butuh bantuan.&rdquo;
        </p>
      </div>

      <div class="relative reveal-on-scroll">
        <div class="hidden lg:block absolute top-7 left-[16%] right-[16%] h-[2px] bg-zinc-200 dark:bg-zinc-800 pointer-events-none z-0" aria-hidden="true"></div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-7 sm:gap-8 relative z-10">
          @foreach($steps as $step)
            @if($step->is_highlighted)
              <div class="flex flex-col items-center lg:items-stretch">
                <div class="w-14 h-14 rounded-2xl bg-rose-600 text-white font-mono text-sm font-extrabold flex items-center justify-center shadow-lg shadow-rose-600/30 mb-6 lg:mx-auto">
                  {{ $step->step_number }}
                </div>
                <div class="pixel-card-dark relative flex-1 w-full p-7 sm:p-8 rounded-2xl bg-zinc-950 dark:bg-rose-600 text-white border border-zinc-800 dark:border-rose-500 flex flex-col justify-between">
                  <div>
                    <div class="flex items-center justify-between gap-3 mb-4">
                      <span class="font-mono text-[11px] font-bold uppercase tracking-widest text-rose-400 dark:text-white/85">
                        {{ $step->eyebrow }}
                      </span>
                      <i class="{{ $step->icon_class }} text-lg text-rose-400 dark:text-white"></i>
                    </div>
                    <h3 class="font-display text-2xl sm:text-3xl uppercase tracking-wide mb-3">
                      {{ $step->title }}
                    </h3>
                    <p class="text-sm text-zinc-300 dark:text-white/90 leading-relaxed mb-6">
                      {{ $step->description }}
                    </p>
                  </div>
                  <div class="flex flex-wrap gap-2 font-mono text-[11px] font-semibold pt-5 border-t border-white/15">
                    @foreach(($step->tags ?? []) as $tag)
                      <span class="px-2.5 py-1 rounded-lg bg-white/10 text-white">{{ $tag }}</span>
                    @endforeach
                  </div>
                </div>
              </div>
            @else
              <div class="flex flex-col items-center lg:items-stretch">
                <div class="w-14 h-14 rounded-2xl bg-white dark:bg-zinc-900 border-2 border-zinc-200 dark:border-zinc-800 font-mono text-sm font-extrabold text-rose-600 dark:text-rose-400 flex items-center justify-center shadow-sm mb-6 lg:mx-auto">
                  {{ $step->step_number }}
                </div>
                <div class="pixel-card relative flex-1 w-full p-7 sm:p-8 rounded-2xl bg-white dark:bg-zinc-900/95 border border-zinc-200/90 dark:border-zinc-800 flex flex-col justify-between">
                  <div>
                    <div class="flex items-center justify-between gap-3 mb-4">
                      <span class="font-mono text-[11px] font-bold uppercase tracking-widest text-rose-600 dark:text-rose-400">
                        {{ $step->eyebrow }}
                      </span>
                      <i class="{{ $step->icon_class }} text-lg text-rose-500"></i>
                    </div>
                    <h3 class="font-display text-2xl sm:text-3xl uppercase tracking-wide text-zinc-950 dark:text-white mb-3">
                      {{ $step->title }}
                    </h3>
                    <p class="text-sm text-zinc-600 dark:text-zinc-400 leading-relaxed mb-6">
                      {{ $step->description }}
                    </p>
                  </div>
                  <div class="flex flex-wrap gap-2 font-mono text-[11px] font-semibold text-zinc-600 dark:text-zinc-300 pt-5 border-t border-zinc-100 dark:border-zinc-800">
                    @foreach(($step->tags ?? []) as $tag)
                      <span class="px-2.5 py-1 rounded-lg bg-zinc-100 dark:bg-zinc-800">{{ $tag }}</span>
                    @endforeach
                  </div>
                </div>
              </div>
            @endif
          @endforeach
        </div>
      </div>

      <div class="mt-12 text-center reveal-on-scroll">
        <a href="{{ url('/#kontak') }}" class="group inline-flex items-center gap-2.5 px-7 py-3.5 rounded-full bg-zinc-950 text-white text-xs font-extrabold uppercase tracking-wider shadow-lg hover:bg-rose-600 transition">
          <span>Mulai Konsultasi 1:1</span>
          <i class="fa-solid fa-arrow-right transition-transform group-hover:translate-x-1"></i>
        </a>
      </div>
    </div>
  </section>
