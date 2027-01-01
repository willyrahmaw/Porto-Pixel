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
              @foreach($project->images as $idx => $img)
                <button
                  type="button"
                  data-gallery-index="{{ $idx }}"
                  data-gallery-src="{{ asset('storage/' . $img->image_path) }}"
                  aria-label="Perbesar gambar {{ $idx + 1 }} dari {{ $project->title }}"
                  class="gallery-thumb-btn {{ $idx >= 4 ? 'hidden gallery-extra-item' : 'block' }} group relative w-full text-left rounded-xl border-2 border-zinc-200 overflow-hidden bg-zinc-50 hover:border-rose-600 transition cursor-zoom-in focus:outline-none focus:border-rose-600"
                >
                  <img src="{{ asset('storage/' . $img->image_path) }}" alt="{{ $project->title }}" class="w-full h-56 object-cover group-hover:scale-[1.03] transition-transform duration-300" />
                  <span class="absolute bottom-2.5 right-2.5 inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-zinc-950/75 text-white font-mono text-[10px] font-bold uppercase opacity-0 group-hover:opacity-100 transition-opacity">
                    <i class="fa-solid fa-expand"></i>
                    <span>Perbesar</span>
                  </span>
                </button>
              @endforeach
            </div>

            @if($project->images->count() > 4)
              <div class="mt-4 flex justify-center">
                <button
                  id="gallery-toggle-btn"
                  type="button"
                  data-extra-count="{{ $project->images->count() - 4 }}"
                  aria-expanded="false"
                  class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl border-2 border-zinc-950 bg-white hover:bg-rose-600 hover:text-white hover:border-rose-600 font-mono text-xs font-bold uppercase tracking-wider text-zinc-950 shadow-[3px_3px_0_0_#18181b] transition"
                >
                  <i id="gallery-toggle-icon" class="fa-solid fa-chevron-down"></i>
                  <span id="gallery-toggle-label">Tampilkan Semua (+{{ $project->images->count() - 4 }} Foto)</span>
                </button>
              </div>
            @endif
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

  @if($project->images->isNotEmpty())
    <div id="project-lightbox" class="fixed inset-0 z-[100] hidden items-center justify-center bg-zinc-950/90 backdrop-blur-sm p-4 sm:p-8" role="dialog" aria-modal="true" aria-label="Galeri Foto Proyek">
      <button id="lightbox-close" type="button" aria-label="Tutup modal" class="absolute top-4 right-4 sm:top-6 sm:right-6 z-20 w-11 h-11 rounded-xl bg-white text-zinc-950 border-2 border-zinc-950 shadow-[3px_3px_0_0_#e11d48] hover:bg-rose-600 hover:text-white flex items-center justify-center transition">
        <i class="fa-solid fa-xmark text-lg"></i>
      </button>

      @if($project->images->count() > 1)
        <button id="lightbox-prev" type="button" aria-label="Gambar sebelumnya" class="absolute left-3 sm:left-6 top-1/2 -translate-y-1/2 z-20 w-11 h-11 rounded-xl bg-white text-zinc-950 border-2 border-zinc-950 shadow-[3px_3px_0_0_#e11d48] hover:bg-rose-600 hover:text-white flex items-center justify-center transition">
          <i class="fa-solid fa-chevron-left"></i>
        </button>
        <button id="lightbox-next" type="button" aria-label="Gambar berikutnya" class="absolute right-3 sm:right-6 top-1/2 -translate-y-1/2 z-20 w-11 h-11 rounded-xl bg-white text-zinc-950 border-2 border-zinc-950 shadow-[3px_3px_0_0_#e11d48] hover:bg-rose-600 hover:text-white flex items-center justify-center transition">
          <i class="fa-solid fa-chevron-right"></i>
        </button>
      @endif

      <div id="lightbox-stage" class="relative max-w-5xl w-full flex flex-col items-center justify-center">
        <img id="lightbox-img" src="" alt="{{ $project->title }}" class="max-h-[82vh] max-w-full w-auto rounded-2xl border-2 border-white/20 shadow-2xl object-contain bg-zinc-900 select-none" />
        <div class="mt-3 inline-flex items-center gap-3 px-4 py-1.5 rounded-full bg-zinc-900/90 border border-white/15 font-mono text-xs font-bold text-white">
          <span class="truncate max-w-[220px] sm:max-w-md">{{ $project->title }}</span>
          <span class="text-rose-400" id="lightbox-counter">1 / {{ $project->images->count() }}</span>
        </div>
      </div>
    </div>

    <script>
      (function () {
        const modal = document.getElementById('project-lightbox');
        const imgEl = document.getElementById('lightbox-img');
        const counterEl = document.getElementById('lightbox-counter');
        const closeBtn = document.getElementById('lightbox-close');
        const prevBtn = document.getElementById('lightbox-prev');
        const nextBtn = document.getElementById('lightbox-next');
        const thumbs = Array.from(document.querySelectorAll('.gallery-thumb-btn'));

        if (!modal || !imgEl || !thumbs.length) return;

        const sources = thumbs.map((btn) => btn.getAttribute('data-gallery-src'));
        let current = 0;

        function render() {
          imgEl.src = sources[current];
          if (counterEl) {
            counterEl.textContent = (current + 1) + ' / ' + sources.length;
          }
        }

        function openAt(index) {
          current = (index + sources.length) % sources.length;
          render();
          modal.classList.remove('hidden');
          modal.classList.add('flex');
          document.body.style.overflow = 'hidden';
        }

        function closeModal() {
          modal.classList.add('hidden');
          modal.classList.remove('flex');
          document.body.style.overflow = '';
        }

        thumbs.forEach((btn, idx) => {
          btn.addEventListener('click', () => openAt(idx));
        });

        if (closeBtn) closeBtn.addEventListener('click', closeModal);
        if (prevBtn) prevBtn.addEventListener('click', (e) => { e.stopPropagation(); openAt(current - 1); });
        if (nextBtn) nextBtn.addEventListener('click', (e) => { e.stopPropagation(); openAt(current + 1); });

        modal.addEventListener('click', (e) => {
          if (e.target === modal || e.target.id === 'lightbox-stage') {
            closeModal();
          }
        });

        document.addEventListener('keydown', (e) => {
          if (modal.classList.contains('hidden')) return;
          if (e.key === 'Escape') closeModal();
          else if (e.key === 'ArrowLeft' && sources.length > 1) openAt(current - 1);
          else if (e.key === 'ArrowRight' && sources.length > 1) openAt(current + 1);
        });

        const toggleBtn = document.getElementById('gallery-toggle-btn');
        const toggleLabel = document.getElementById('gallery-toggle-label');
        const toggleIcon = document.getElementById('gallery-toggle-icon');
        const extraItems = Array.from(document.querySelectorAll('.gallery-extra-item'));

        if (toggleBtn && extraItems.length) {
          const extraCount = toggleBtn.getAttribute('data-extra-count') || extraItems.length;
          let expanded = false;

          toggleBtn.addEventListener('click', () => {
            expanded = !expanded;
            extraItems.forEach((item) => {
              item.classList.toggle('hidden', !expanded);
              item.classList.toggle('block', expanded);
            });
            toggleBtn.setAttribute('aria-expanded', expanded ? 'true' : 'false');
            if (toggleLabel) {
              toggleLabel.textContent = expanded
                ? 'Ringkas Galeri'
                : 'Tampilkan Semua (+' + extraCount + ' Foto)';
            }
            if (toggleIcon) {
              toggleIcon.className = expanded ? 'fa-solid fa-chevron-up' : 'fa-solid fa-chevron-down';
            }
          });
        }
      })();
    </script>
  @endif
@endsection
