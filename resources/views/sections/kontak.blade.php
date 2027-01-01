  <!-- ======================================================================
       SECTION 8: KONTAK — NEO-PIXEL STUDIO WINDOW SPLIT (WA & EMAIL)
       ====================================================================== -->
  <section id="kontak" class="relative py-24 sm:py-32 px-5 sm:px-8 overflow-x-clip">
    <!-- Pixel-Art Clouds Background -->
    <div class="pixel-bg-blend absolute inset-0 pointer-events-none select-none z-0 overflow-hidden" aria-hidden="true">
      <img
        src="{{ asset('assets/images/clouds-bg-pixel.jpg') }}"
        alt=""
        class="pixel-art-img w-full h-full object-cover object-bottom dark:opacity-20 dark:contrast-125 transition-opacity duration-300"
      />
    </div>

    <div class="max-w-5xl w-full mx-auto relative z-10 reveal-on-scroll">
      <div class="pixel-card-dark rounded-2xl bg-zinc-950 dark:bg-zinc-900 overflow-hidden">
        <div class="flex items-center justify-between px-5 sm:px-8 py-3.5 bg-zinc-900 dark:bg-zinc-950 border-b-2 border-white/10">
          <div class="flex items-center gap-3">
            <div class="flex items-center gap-1.5" aria-hidden="true">
              <span class="w-2.5 h-2.5 bg-rose-600 inline-block"></span>
              <span class="w-2.5 h-2.5 bg-amber-400 inline-block"></span>
              <span class="w-2.5 h-2.5 bg-emerald-500 inline-block"></span>
            </div>
            <span class="font-mono text-[11px] font-bold uppercase tracking-[0.2em] text-zinc-300">
              08 // Kontak &mdash; Direct Dispatch
            </span>
          </div>

          <div class="inline-flex items-center gap-2 font-mono text-[10px] sm:text-[11px] font-bold uppercase tracking-widest text-emerald-400">
            <span class="relative flex h-2 w-2">
              <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
              <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
            </span>
            <span>Available 1:1</span>
          </div>
        </div>

        <div class="p-7 sm:p-12 lg:p-14 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center">
          <div class="lg:col-span-7 text-left">
            <h2 class="font-display text-4xl sm:text-5xl lg:text-6xl uppercase tracking-tight text-white leading-[0.95] mb-4">
              {{ tr('MARI DISKUSIKAN') }}
              <span class="block text-rose-500">{{ tr('PROYEK ANDA.') }}</span>
            </h2>

            <p class="text-sm sm:text-base text-zinc-400 max-w-lg leading-relaxed mb-7">
              {{ tr('Butuh website baru, maintenance rutin, perbaikan bug, atau pengembangan fitur? Langsung terhubung dengan saya melalui WhatsApp atau Email.') }}
            </p>

            <div class="inline-flex items-center gap-3.5 px-4 py-2.5 rounded-xl bg-white/5 border border-white/10">
              <div class="w-10 h-10 rounded-lg bg-rose-600 overflow-hidden shrink-0">
                <img
                  src="{{ asset('assets/images/willy-pixel-cutout.png?v=2') }}"
                  alt="Willy Pixel Avatar"
                  class="pixel-art-img w-full h-full object-cover object-top"
                />
              </div>
              <div class="leading-tight">
                <p class="font-bold text-xs sm:text-sm text-white">Willy Rahma Wijaya</p>
                <p class="font-mono text-[10px] sm:text-[11px] text-zinc-400 mt-0.5">
                  Fast Response &bull; 1 Klien, 1 Fokus
                </p>
              </div>
            </div>
          </div>

          <div class="lg:col-span-5 flex flex-col gap-4">
            <a
              href="https://wa.me/{{ $siteSettings->whatsapp_number }}?text=Halo%20Willy%2C%20saya%20ingin%20konsultasi%20mengenai%20website."
              target="_blank"
              rel="noopener noreferrer"
              class="group flex items-center justify-between gap-4 p-5 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-zinc-950 border-2 border-emerald-400 shadow-[4px_4px_0_0_rgba(16,185,129,0.35)] hover:shadow-[6px_6px_0_0_#10b981] hover:-translate-y-0.5 transition-all duration-200"
            >
              <div class="flex items-center gap-4">
                <span class="w-11 h-11 rounded-lg bg-zinc-950/15 flex items-center justify-center shrink-0">
                  <i class="fa-brands fa-whatsapp text-2xl"></i>
                </span>
                <div class="text-left">
                  <span class="block font-display text-2xl uppercase tracking-wide leading-none">WhatsApp</span>
                  <span class="block font-mono text-[11px] font-bold uppercase tracking-wider opacity-80 mt-1">{{ tr('Chat Langsung 1:1') }}</span>
                </div>
              </div>
              <i class="fa-solid fa-arrow-up-right-from-square text-sm transition-transform group-hover:translate-x-0.5 group-hover:-translate-y-0.5"></i>
            </a>

            @if(!empty($siteSettings->whatsapp_number_2))
              <a
                href="https://wa.me/{{ $siteSettings->whatsapp_number_2 }}?text=Halo%20Willy%2C%20saya%20ingin%20konsultasi%20mengenai%20website."
                target="_blank"
                rel="noopener noreferrer"
                class="group flex items-center justify-between gap-4 p-5 rounded-xl bg-emerald-500/15 hover:bg-emerald-500 text-emerald-400 hover:text-zinc-950 border-2 border-emerald-500/60 hover:border-emerald-400 shadow-[4px_4px_0_0_rgba(16,185,129,0.25)] hover:shadow-[6px_6px_0_0_#10b981] hover:-translate-y-0.5 transition-all duration-200"
              >
                <div class="flex items-center gap-4">
                  <span class="w-11 h-11 rounded-lg bg-emerald-500/20 group-hover:bg-zinc-950/15 flex items-center justify-center shrink-0">
                    <i class="fa-brands fa-whatsapp text-2xl"></i>
                  </span>
                  <div class="text-left">
                    <span class="block font-display text-2xl uppercase tracking-wide leading-none">WhatsApp 2</span>
                    <span class="block font-mono text-[11px] font-bold uppercase tracking-wider opacity-80 mt-1">{{ tr('Nomor Alternatif') }}</span>
                  </div>
                </div>
                <i class="fa-solid fa-arrow-up-right-from-square text-sm transition-transform group-hover:translate-x-0.5 group-hover:-translate-y-0.5"></i>
              </a>
            @endif

            <a
              href="mailto:{{ $siteSettings->contact_email }}?subject=Konsultasi%20Website%20-%20Willy%20Rahma%20Wijaya"
              class="group flex items-center justify-between gap-4 p-5 rounded-xl bg-rose-600 hover:bg-rose-500 text-white border-2 border-rose-500 shadow-[4px_4px_0_0_rgba(225,29,72,0.4)] hover:shadow-[6px_6px_0_0_#e11d48] hover:-translate-y-0.5 transition-all duration-200"
            >
              <div class="flex items-center gap-4">
                <span class="w-11 h-11 rounded-lg bg-black/20 flex items-center justify-center shrink-0">
                  <i class="fa-regular fa-envelope text-xl"></i>
                </span>
                <div class="text-left">
                  <span class="block font-display text-2xl uppercase tracking-wide leading-none">Email</span>
                  <span class="block font-mono text-[11px] font-bold uppercase tracking-wider text-white/85 mt-1">{{ tr('Kirim Brief Proyek') }}</span>
                </div>
              </div>
              <i class="fa-solid fa-arrow-up-right-from-square text-sm transition-transform group-hover:translate-x-0.5 group-hover:-translate-y-0.5"></i>
            </a>
          </div>
        </div>
      </div>
    </div>
  </section>
