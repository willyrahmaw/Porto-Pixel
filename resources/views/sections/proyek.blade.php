  <!-- ======================================================================
       SECTION 3: PORTFOLIO / PROYEK KARYA
       ====================================================================== -->
  <section id="proyek" class="relative py-24 sm:py-32 px-5 sm:px-8 overflow-x-clip">
    <!-- Pixel-Art Sakura Pavilion Background (Sticky Viewport-Framed) -->
    <div class="absolute inset-0 pointer-events-none select-none z-0 overflow-x-clip" aria-hidden="true">
      <div class="pixel-bg-blend sticky top-0 h-screen w-full overflow-hidden">
        <img
          src="{{ asset('assets/images/project-bg-pixel.jpg') }}"
          alt=""
          class="pixel-art-img w-full h-full object-cover object-bottom dark:opacity-20 dark:contrast-125 transition-opacity duration-300"
        />
      </div>
    </div>

    <div class="max-w-7xl mx-auto relative z-10">
      @if(!empty($isFullPage))
        <a href="{{ url('/#proyek') }}" class="inline-flex items-center gap-2 font-mono text-xs font-bold uppercase tracking-wider text-zinc-700 hover:text-rose-600 mb-6 transition">
          <i class="fa-solid fa-arrow-left"></i>
          <span>{{ tr('Kembali ke Beranda') }}</span>
        </a>
      @endif

      <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-12 reveal-on-scroll">
        <div>
          <div class="inline-flex items-center gap-3 mb-4">
            <span class="w-8 h-[2px] bg-rose-600 rounded-full"></span>
            <span class="font-mono text-xs font-bold tracking-[0.22em] uppercase text-rose-600">
              {{ tr('03 // Portofolio Karya') }}
            </span>
          </div>
          <h2 class="font-display text-4xl sm:text-5xl lg:text-6xl uppercase tracking-tight text-zinc-950 leading-[0.95]">
            {{ tr('PROYEK PILIHAN YANG') }}
            <span class="text-rose-600">
              {{ tr('TELAH DIBANGUN.') }}
            </span>
          </h2>
        </div>

        <div class="flex flex-wrap items-center gap-2" role="group" aria-label="Filter Proyek">
          <button type="button" data-filter="all" class="filter-btn active px-4 py-2 rounded-xl bg-white border border-zinc-200 text-xs font-bold text-zinc-700 hover:border-rose-500 transition">{{ tr('Semua') }}</button>
          <button type="button" data-filter="webapp" class="filter-btn px-4 py-2 rounded-xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 text-xs font-bold text-zinc-700 dark:text-zinc-300 hover:border-rose-500 transition">Web App</button>
          <button type="button" data-filter="company" class="filter-btn px-4 py-2 rounded-xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 text-xs font-bold text-zinc-700 dark:text-zinc-300 hover:border-rose-500 transition">Company Profile</button>
          <button type="button" data-filter="landing" class="filter-btn px-4 py-2 rounded-xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 text-xs font-bold text-zinc-700 dark:text-zinc-300 hover:border-rose-500 transition">Landing Page</button>
        </div>
      </div>

      <div id="projects-grid" class="relative {{ !empty($isFullPage) ? 'grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 pb-6' : 'space-y-8 lg:space-y-12 pb-6' }}">
        @php
          $accentMap = [
            'rose' => ['panel' => 'bg-rose-600', 'badge_bg' => 'bg-rose-500/10 border-rose-500/20 text-rose-600 dark:text-rose-400', 'hover' => 'group-hover:text-rose-600 dark:group-hover:text-rose-400', 'btn' => 'hover:bg-rose-600 dark:hover:bg-rose-500'],
            'orange' => ['panel' => 'bg-orange-600', 'badge_bg' => 'bg-orange-500/10 border-orange-500/20 text-orange-600 dark:text-orange-400', 'hover' => 'group-hover:text-orange-600 dark:group-hover:text-orange-400', 'btn' => 'hover:bg-orange-600 dark:hover:bg-orange-500'],
            'cyan' => ['panel' => 'bg-cyan-600', 'badge_bg' => 'bg-cyan-500/10 border-cyan-500/20 text-cyan-600 dark:text-cyan-400', 'hover' => 'group-hover:text-cyan-600 dark:group-hover:text-cyan-400', 'btn' => 'hover:bg-cyan-600 dark:hover:bg-cyan-500'],
            'emerald' => ['panel' => 'bg-emerald-600', 'badge_bg' => 'bg-emerald-500/10 border-emerald-500/20 text-emerald-600 dark:text-emerald-400', 'hover' => 'group-hover:text-emerald-600 dark:group-hover:text-emerald-400', 'btn' => 'hover:bg-emerald-600 dark:hover:bg-emerald-500'],
          ];
          $displayProjects = isset($limit) ? $projects->take($limit) : $projects;
        @endphp

        @foreach($displayProjects as $idx => $project)
          @php
            $accent = $accentMap[$project->accent_color] ?? $accentMap['rose'];
            $stackTop = 6.25 + ($idx * 1.25);
            $stackTopMobile = 5.25 + ($idx * 0.75);
            $numLabel = str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT);
          @endphp

          @if(!empty($isFullPage))
            <article
              class="project-card pixel-card group rounded-2xl bg-white dark:bg-zinc-900 border border-zinc-200/90 dark:border-zinc-800 overflow-hidden flex flex-col justify-between"
              data-category="{{ $project->category }}"
              data-title="{{ $project->title }}"
              data-tag="{{ $project->badge_label }}"
              data-desc="{{ $project->description }}"
              data-tech="{{ implode(', ', $project->tech_stack ?? []) }}"
              data-demo="{{ $project->demo_url === '#kontak' ? route('kontak') : ($project->demo_url ?: route('kontak')) }}"
              data-repo="{{ $project->repo_url ?: $siteSettings->github_url }}"
            >
              <a href="{{ route('proyek.show', $project->slug) }}" class="relative {{ $accent['panel'] }} h-44 flex items-center justify-center overflow-hidden p-4">
                @if($project->images->isNotEmpty())
                  <img src="{{ asset('storage/' . $project->images->first()->image_path) }}" alt="{{ $project->title }}" class="w-full h-full object-cover rounded-xl border border-white/25 group-hover:scale-[1.03] transition-transform duration-300" />
                @else
                  <div class="w-full h-full rounded-xl bg-white/10 backdrop-blur-md border border-white/20 p-4 flex flex-col justify-between">
                    <div class="flex items-center gap-1.5">
                      <span class="w-2 h-2 rounded-full bg-rose-200"></span>
                      <span class="w-2 h-2 rounded-full bg-amber-200"></span>
                      <span class="w-2 h-2 rounded-full bg-emerald-200"></span>
                      <span class="ml-auto font-mono text-[10px] text-white/75 uppercase truncate max-w-[140px]">{{ $project->slug }}</span>
                    </div>
                    <div class="space-y-2">
                      <div class="h-2.5 w-3/4 rounded bg-white/35"></div>
                      <div class="h-2 w-1/2 rounded bg-white/20"></div>
                    </div>
                  </div>
                @endif
              </a>

              <div class="p-5 sm:p-6 flex-1 flex flex-col justify-between">
                <div>
                  <div class="flex items-center justify-between gap-2 mb-3">
                    <span class="px-2.5 py-0.5 rounded-full border font-mono text-[10px] font-bold uppercase tracking-wider {{ $accent['badge_bg'] }}">
                      {{ $project->badge_label }}
                    </span>
                    <span class="font-mono text-xs text-zinc-400">{{ $numLabel }}</span>
                  </div>
                  <h3 class="font-display text-2xl uppercase tracking-tight text-zinc-950 mb-2 {{ $accent['hover'] }} transition line-clamp-2">
                    <a href="{{ route('proyek.show', $project->slug) }}">{{ tr($project->title) }}</a>
                  </h3>
                  <p class="text-xs sm:text-sm text-zinc-600 leading-relaxed mb-4 line-clamp-3">
                    {{ tr($project->summary) }}
                  </p>
                </div>

                <div>
                  @php $stackList = $project->tech_stack ?? []; @endphp
                  <div class="flex flex-wrap gap-1.5 mb-4">
                    @foreach(array_slice($stackList, 0, 4) as $tech)
                      <span class="px-2.5 py-0.5 rounded-md bg-zinc-100 dark:bg-zinc-800 font-mono text-[11px] font-semibold text-zinc-700 dark:text-zinc-300">{{ $tech }}</span>
                    @endforeach
                    @if(count($stackList) > 4)
                      <span class="px-2 py-0.5 rounded-md bg-zinc-100 font-mono text-[11px] font-semibold text-zinc-500">+{{ count($stackList) - 4 }}</span>
                    @endif
                  </div>

                  <div class="flex flex-wrap items-center gap-2">
                    <button type="button" class="open-project-modal inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-zinc-950 text-white text-[11px] font-extrabold uppercase tracking-wider {{ $accent['btn'] }} transition">
                      <span>{{ tr('Detail') }}</span>
                      <i class="fa-solid fa-arrow-up-right-from-square"></i>
                    </button>
                    <a href="{{ route('proyek.show', $project->slug) }}" class="px-3.5 py-2 rounded-xl border border-zinc-200 font-mono text-[11px] font-bold uppercase text-zinc-700 hover:border-rose-500 transition">
                      {{ tr('Buka') }}
                    </a>
                    <a href="{{ $project->repo_url ?: $siteSettings->github_url }}" target="_blank" rel="noopener noreferrer" class="ml-auto w-9 h-9 rounded-xl bg-zinc-100 dark:bg-zinc-800 flex items-center justify-center text-zinc-700 dark:text-zinc-300 hover:bg-zinc-950 hover:text-white transition" aria-label="GitHub">
                      <i class="fa-brands fa-github text-sm"></i>
                    </a>
                  </div>
                </div>
              </div>
            </article>
          @else
          <article
            style="--stack-top: {{ $stackTop }}rem; --stack-top-mobile: {{ $stackTopMobile }}rem; z-index: {{ ($idx + 1) * 10 }};"
            class="project-card stack-card pixel-card group rounded-2xl bg-white dark:bg-zinc-900 border border-zinc-200/90 dark:border-zinc-800 overflow-hidden grid grid-cols-1 lg:grid-cols-12"
            data-category="{{ $project->category }}"
            data-title="{{ $project->title }}"
            data-tag="{{ $project->badge_label }}"
            data-desc="{{ $project->description }}"
            data-tech="{{ implode(', ', $project->tech_stack ?? []) }}"
            data-demo="{{ $project->demo_url === '#kontak' ? route('kontak') : ($project->demo_url ?: route('kontak')) }}"
            data-repo="{{ $project->repo_url ?: $siteSettings->github_url }}"
          >
            <div class="lg:col-span-6 p-7 sm:p-10 flex flex-col justify-between order-2 lg:order-1">
              <div>
                <div class="flex items-center justify-between gap-3 mb-5">
                  <span class="px-3 py-1 rounded-full border font-mono text-[11px] font-bold uppercase tracking-wider {{ $accent['badge_bg'] }}">
                    {{ $project->badge_label }}
                  </span>
                  <span class="font-mono text-xs text-zinc-400">{{ $numLabel }}</span>
                </div>
                <h3 class="font-display text-3xl sm:text-4xl uppercase tracking-tight text-zinc-950 mb-3 {{ $accent['hover'] }} transition">
                  <a href="{{ route('proyek.show', $project->slug) }}">{{ tr($project->title) }}</a>
                </h3>
                <p class="text-sm sm:text-base text-zinc-600 leading-relaxed mb-6">
                  {{ tr($project->summary) }}
                </p>
              </div>

              <div>
                <div class="flex flex-wrap gap-2 mb-6">
                  @foreach(($project->tech_stack ?? []) as $tech)
                    <span class="px-3 py-1 rounded-lg bg-zinc-100 dark:bg-zinc-800 font-mono text-xs font-semibold text-zinc-700 dark:text-zinc-300">{{ $tech }}</span>
                  @endforeach
                </div>
                <div class="flex flex-wrap items-center gap-3">
                  <button type="button" class="open-project-modal inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-zinc-950 text-white text-xs font-extrabold uppercase tracking-wider {{ $accent['btn'] }} transition">
                    <span>{{ tr('Detail Proyek') }}</span>
                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                  </button>
                  <a href="{{ route('proyek.show', $project->slug) }}" class="px-4 py-2.5 rounded-xl border border-zinc-200 font-mono text-xs font-bold uppercase text-zinc-700 hover:border-rose-500 transition">
                    {{ tr('Halaman Detail') }}
                  </a>
                  <a href="{{ $project->repo_url ?: $siteSettings->github_url }}" target="_blank" rel="noopener noreferrer" class="w-10 h-10 rounded-xl bg-zinc-100 dark:bg-zinc-800 flex items-center justify-center text-zinc-700 dark:text-zinc-300 hover:bg-zinc-950 hover:text-white dark:hover:bg-white dark:hover:text-zinc-950 transition" aria-label="GitHub">
                    <i class="fa-brands fa-github text-base"></i>
                  </a>
                </div>
              </div>
            </div>

            <div class="lg:col-span-6 relative {{ $accent['panel'] }} p-8 sm:p-10 flex items-center justify-center overflow-hidden order-1 lg:order-2 min-h-[240px]">
              @if($project->images->isNotEmpty())
                <div class="relative z-10 w-full max-w-md rounded-2xl overflow-hidden border-2 border-white/30 shadow-2xl transform group-hover:scale-[1.03] transition-transform duration-300 bg-zinc-950">
                  <img src="{{ asset('storage/' . $project->images->first()->image_path) }}" alt="{{ $project->title }}" class="w-full h-56 sm:h-64 object-cover" />
                </div>
              @else
                <div class="relative z-10 w-full max-w-sm rounded-2xl bg-white/10 backdrop-blur-md border border-white/15 p-5 shadow-2xl transform group-hover:scale-[1.03] transition-transform duration-300">
                  <div class="flex items-center gap-1.5 mb-4">
                    <span class="w-2.5 h-2.5 rounded-full bg-rose-200"></span>
                    <span class="w-2.5 h-2.5 rounded-full bg-amber-200"></span>
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-200"></span>
                    <span class="ml-auto font-mono text-[10px] text-white/75 uppercase">{{ $project->slug }}</span>
                  </div>
                  <div class="space-y-2.5">
                    <div class="h-3 w-3/4 rounded bg-white/30"></div>
                    <div class="h-2.5 w-1/2 rounded bg-white/15"></div>
                    <div class="grid grid-cols-3 gap-2 pt-2">
                      <div class="h-12 rounded-xl bg-white/10 p-2.5 flex flex-col justify-between">
                        <span class="w-8 h-1.5 rounded bg-white/30"></span>
                        <span class="w-12 h-2.5 rounded bg-white/70"></span>
                      </div>
                      <div class="h-12 rounded-xl bg-white/10 p-2.5 flex flex-col justify-between">
                        <span class="w-8 h-1.5 rounded bg-white/30"></span>
                        <span class="w-10 h-2.5 rounded bg-white/80"></span>
                      </div>
                      <div class="h-12 rounded-xl bg-white/10 p-2.5 flex flex-col justify-between">
                        <span class="w-8 h-1.5 rounded bg-white/30"></span>
                        <span class="w-11 h-2.5 rounded bg-white/70"></span>
                      </div>
                    </div>
                  </div>
                </div>
              @endif
            </div>
          </article>
          @endif
        @endforeach
      </div>

      @if(isset($limit) && $projects->count() > $limit)
        <div class="mt-10 flex justify-center">
          <a
            href="{{ route('proyek') }}"
            class="inline-flex items-center gap-3 px-7 py-4 rounded-2xl bg-zinc-950 hover:bg-rose-600 text-white font-mono text-xs sm:text-sm font-extrabold uppercase tracking-wider border-2 border-zinc-950 shadow-[5px_5px_0_0_#e11d48] hover:shadow-[6px_6px_0_0_#09090b] hover:-translate-y-0.5 transition-all"
          >
            <span>{{ tr('Lihat Semua Proyek') }} (+{{ $projects->count() - $limit }})</span>
            <i class="fa-solid fa-arrow-right"></i>
          </a>
        </div>
      @endif
    </div>
  </section>

  <!-- PROJECT DETAIL MODAL -->
  <div id="project-modal" class="fixed inset-0 z-[100] hidden items-center justify-center p-4 sm:p-6 bg-zinc-950/75 backdrop-blur-md" role="dialog" aria-modal="true" aria-labelledby="modal-title">
    <div class="relative w-full max-w-xl rounded-[2rem] bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 p-7 sm:p-9 shadow-2xl">
      <button id="close-project-modal" type="button" class="absolute top-5 right-5 w-10 h-10 rounded-full bg-zinc-100 dark:bg-zinc-800 text-zinc-700 dark:text-zinc-300 hover:bg-rose-600 hover:text-white flex items-center justify-center transition" aria-label="Tutup Modal">
        <i class="fa-solid fa-xmark"></i>
      </button>

      <span id="modal-tag" class="inline-block px-3 py-1 rounded-full bg-rose-500/10 border border-rose-500/20 font-mono text-[11px] font-bold uppercase tracking-wider text-rose-600 dark:text-rose-400 mb-4"></span>
      <h3 id="modal-title" class="font-display text-3xl sm:text-4xl uppercase tracking-tight text-zinc-950 dark:text-white mb-4"></h3>
      <p id="modal-desc" class="text-sm sm:text-base text-zinc-600 dark:text-zinc-300 leading-relaxed mb-6"></p>

      <div class="mb-7">
        <span class="block font-mono text-[11px] font-bold uppercase tracking-wider text-zinc-400 mb-2">Tech Stack</span>
        <div id="modal-tech" class="flex flex-wrap gap-2"></div>
      </div>

      <div class="flex flex-wrap items-center gap-3">
        <a id="modal-demo" href="{{ route('kontak') }}" class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-extrabold uppercase tracking-wider transition">
          <span>Diskusi Proyek Serupa</span>
          <i class="fa-solid fa-arrow-right"></i>
        </a>
        <a id="modal-repo" href="{{ $siteSettings->github_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 px-5 py-3 rounded-xl border border-zinc-300 dark:border-zinc-700 text-xs font-bold uppercase tracking-wider text-zinc-800 dark:text-zinc-200 hover:border-zinc-950 dark:hover:border-white transition">
          <i class="fa-brands fa-github"></i>
          <span>Lihat Repo</span>
        </a>
      </div>
    </div>
  </div>
