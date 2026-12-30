  <!-- ======================================================================
       SECTION 2: ABOUT SECTION — CENTERED FULL TEXT (FULL STACK & ML ENTHUSIAST)
       ====================================================================== -->
  <section id="tentang" class="relative py-24 sm:py-32 lg:py-36 px-5 sm:px-8 overflow-hidden">
    <!-- Pixel-Art Clouds Background -->
    <div class="pixel-bg-blend absolute inset-0 pointer-events-none select-none z-0" aria-hidden="true">
      <img
        src="{{ asset('assets/images/about-bg-pixel.jpg') }}"
        alt=""
        class="pixel-art-img w-full h-full object-cover object-bottom dark:opacity-20 dark:contrast-125 transition-opacity duration-300"
      />
    </div>

    <div class="max-w-4xl mx-auto relative z-10 text-center reveal-on-scroll">
      <div class="inline-flex items-center gap-3 mb-5">
        <span class="w-8 h-[2px] bg-rose-600 rounded-full"></span>
        <span class="font-mono text-xs font-bold tracking-[0.22em] uppercase text-rose-600 dark:text-rose-400">
          {{ $about->eyebrow }}
        </span>
        <span class="w-8 h-[2px] bg-rose-600 rounded-full"></span>
      </div>

      <h2 class="font-display text-4xl sm:text-6xl lg:text-7xl uppercase tracking-tight text-zinc-950 dark:text-white leading-[0.95] mb-8">
        {{ $about->heading }}
        <span class="text-rose-600 dark:text-rose-500">{{ $about->heading_accent }}</span>
      </h2>

      @php
        $allowedTags = '<b><strong><i><em><u><br><p><span><a>';
      @endphp
      <div class="space-y-5 text-base sm:text-lg lg:text-xl text-zinc-600 leading-relaxed max-w-3xl mx-auto mb-12 [&_strong]:text-zinc-950 [&_strong]:font-bold [&_b]:text-zinc-950 [&_b]:font-bold [&_a]:text-rose-600 [&_a]:underline">
        <p>{!! strip_tags($about->bio_paragraph_1, $allowedTags) !!}</p>
        <p>{!! strip_tags($about->bio_paragraph_2, $allowedTags) !!}</p>
      </div>

      @php
        $realProjectCount = $projectCount ?? (isset($projects) ? $projects->count() : \App\Models\Project::where('is_published', true)->count());
      @endphp
      <div class="grid grid-cols-2 sm:grid-cols-3 gap-6 sm:gap-10 max-w-2xl mx-auto pt-10 border-t border-zinc-200 dark:border-zinc-800">
        <div class="flex flex-col items-center">
          <span class="count-up-stat font-display text-4xl sm:text-5xl lg:text-6xl text-zinc-950 dark:text-white leading-none" data-target="{{ $realProjectCount }}">
            {{ $realProjectCount }}
          </span>
          <span class="font-mono text-[11px] sm:text-xs font-bold uppercase tracking-[0.18em] text-zinc-500 dark:text-zinc-400 mt-2">
            Project Selesai
          </span>
        </div>

        <div class="flex flex-col items-center">
          <span class="count-up-stat font-display text-4xl sm:text-5xl lg:text-6xl text-zinc-950 dark:text-white leading-none" data-target="{{ $about->users_count }}">
            {{ $about->users_count }}
          </span>
          <span class="font-mono text-[11px] sm:text-xs font-bold uppercase tracking-[0.18em] text-zinc-500 dark:text-zinc-400 mt-2">
            User Terlayani
          </span>
        </div>

        <div class="col-span-2 sm:col-span-1 flex flex-col items-center">
          <span class="count-up-stat font-display text-4xl sm:text-5xl lg:text-6xl text-zinc-950 dark:text-white leading-none" data-target="{{ $about->satisfaction_rate }}">
            {{ $about->satisfaction_rate }}
          </span>
          <span class="font-mono text-[11px] sm:text-xs font-bold uppercase tracking-[0.18em] text-zinc-500 dark:text-zinc-400 mt-2">
            Kepuasan Klien
          </span>
        </div>
      </div>
    </div>
  </section>
