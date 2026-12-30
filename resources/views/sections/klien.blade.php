  <!-- ======================================================================
       SECTION 7: OUR KLIEN & TESTIMONI
       ====================================================================== -->
  <section id="klien" class="relative py-24 sm:py-32 px-5 sm:px-8 overflow-x-clip">
    <!-- Pixel-Art Collaboration & Workflow Background -->
    <div class="pixel-bg-blend absolute inset-0 pointer-events-none select-none z-0 overflow-hidden" aria-hidden="true">
      <img
        src="{{ asset('assets/images/klien-bg-pixel.jpg') }}"
        alt=""
        class="pixel-art-img w-full h-full object-cover object-bottom dark:opacity-20 dark:contrast-125 transition-opacity duration-300"
      />
    </div>

    <div class="max-w-7xl mx-auto relative z-10">
      <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12 reveal-on-scroll">
        <div>
          <div class="inline-flex items-center gap-3 mb-4">
            <span class="w-8 h-[2px] bg-rose-600 rounded-full"></span>
            <span class="font-mono text-xs font-bold tracking-[0.22em] uppercase text-rose-600 dark:text-rose-400">
              07 // Our Klien
            </span>
          </div>
          <h2 class="font-display text-4xl sm:text-5xl lg:text-6xl uppercase tracking-tight text-zinc-950 dark:text-white leading-[0.95]">
            DIPERCAYA OLEH
            <span class="text-rose-600 dark:text-rose-500">
              KLIEN &amp; PARTNER.
            </span>
          </h2>
        </div>
        <div class="flex items-end gap-4 md:justify-end">
          <p class="font-mono text-xs text-zinc-500 dark:text-zinc-400 max-w-xs md:text-right">
            // Kolaborasi bersama bisnis lokal, UMKM, hingga startup untuk membangun website yang berdampak.
          </p>
          <img
            src="{{ asset('assets/images/willy-pixel-thumbs.png?v=2') }}"
            alt="Willy Pixel Thumbs Up"
            class="pixel-art-img w-56 h-44 sm:w-72 sm:h-56 lg:w-80 lg:h-64 object-contain object-bottom shrink-0 drop-shadow-[4px_4px_0_rgba(9,9,11,0.18)]"
          />
        </div>
      </div>

      <div class="relative edge-fade-mask py-6 mb-14 border-y border-zinc-200 dark:border-zinc-800 overflow-hidden reveal-on-scroll">
        <div class="marquee-track-slow flex items-center gap-12 sm:gap-16 text-zinc-500 dark:text-zinc-400">
          <div class="flex items-center gap-12 sm:gap-16 shrink-0">
            @foreach($clients as $client)
              <div class="flex items-center gap-3 hover:text-zinc-950 dark:hover:text-white transition">
                <i class="{{ $client->icon_class }} text-2xl text-rose-500"></i>
                <span class="font-display text-xl sm:text-2xl uppercase tracking-wider whitespace-nowrap">{{ $client->name }}</span>
              </div>
            @endforeach
          </div>
          <div class="flex items-center gap-12 sm:gap-16 shrink-0" aria-hidden="true">
            @foreach($clients as $client)
              <div class="flex items-center gap-3 hover:text-zinc-950 dark:hover:text-white transition">
                <i class="{{ $client->icon_class }} text-2xl text-rose-500"></i>
                <span class="font-display text-xl sm:text-2xl uppercase tracking-wider whitespace-nowrap">{{ $client->name }}</span>
              </div>
            @endforeach
          </div>
        </div>
      </div>

      <!-- TESTIMONIAL SLIDER -->
      <div class="relative reveal-on-scroll">
        <div
          id="testimonial-slider"
          class="no-scrollbar flex gap-6 overflow-x-auto scroll-smooth snap-x snap-mandatory pb-3"
        >
          @foreach($testimonials as $testimonial)
            @php
              $isAnon = (bool) $testimonial->is_anonymous;
              $displayName = $isAnon ? 'Klien Anonim' : $testimonial->client_name;
              $displayMeta = $isAnon ? ($testimonial->role . ' • Identitas Dirahasiakan') : ($testimonial->role . ', ' . $testimonial->company);
              $initials = $isAnon ? '' : collect(explode(' ', $testimonial->client_name))
                ->map(fn($w) => strtoupper(substr($w, 0, 1)))
                ->take(2)
                ->implode('');
            @endphp
            <article class="testimonial-slide spotlight-card pixel-card relative w-full md:w-[calc(50%-0.75rem)] lg:w-[calc(33.333%-1rem)] shrink-0 snap-start p-7 rounded-2xl bg-white border border-zinc-200/90 flex flex-col justify-between">
              <div>
                <div class="flex items-center gap-1 text-amber-400 text-xs mb-4">
                  @for($i = 0; $i < $testimonial->rating; $i++)
                    <i class="fa-solid fa-star"></i>
                  @endfor
                </div>
                <p class="text-sm sm:text-base text-zinc-700 leading-relaxed mb-6">
                  &ldquo;{{ $testimonial->quote }}&rdquo;
                </p>
              </div>
              <div class="flex items-center gap-3 pt-4 border-t border-zinc-100">
                <div class="w-10 h-10 rounded-full {{ $isAnon ? 'bg-zinc-950' : 'bg-rose-600' }} text-white font-bold text-xs flex items-center justify-center shrink-0">
                  @if($isAnon)
                    <i class="fa-solid fa-user-secret text-sm"></i>
                  @else
                    {{ $initials }}
                  @endif
                </div>
                <div>
                  <p class="font-extrabold text-sm text-zinc-950 leading-tight">{{ $displayName }}</p>
                  <p class="font-mono text-[11px] text-zinc-500">{{ $displayMeta }}</p>
                </div>
              </div>
            </article>
          @endforeach
        </div>

        <!-- Slider Controls & Dots -->
        <div class="flex flex-wrap items-center justify-between gap-4 mt-6">
          <div id="testi-dots" class="flex items-center gap-2"></div>
          <div class="flex items-center gap-2.5">
            <button
              id="toggle-public-testi-form"
              type="button"
              onclick="document.getElementById('public-testi-form-wrap').classList.toggle('hidden')"
              class="px-4 h-11 rounded-xl bg-zinc-950 hover:bg-rose-600 text-white font-mono text-xs font-bold uppercase tracking-wider shadow-[3px_3px_0_0_rgba(9,9,11,0.18)] transition"
            >
              <i class="fa-solid fa-pen-to-square mr-1.5"></i>Kirim Testimoni
            </button>
            <button
              id="testi-prev"
              type="button"
              aria-label="Testimoni Sebelumnya"
              class="w-11 h-11 rounded-xl bg-white border-2 border-zinc-950/15 text-zinc-900 hover:bg-rose-600 hover:text-white hover:border-rose-600 shadow-[3px_3px_0_0_rgba(9,9,11,0.12)] flex items-center justify-center transition"
            >
              <i class="fa-solid fa-arrow-left text-xs"></i>
            </button>
            <button
              id="testi-next"
              type="button"
              aria-label="Testimoni Berikutnya"
              class="w-11 h-11 rounded-xl bg-white border-2 border-zinc-950/15 text-zinc-900 hover:bg-rose-600 hover:text-white hover:border-rose-600 shadow-[3px_3px_0_0_rgba(9,9,11,0.12)] flex items-center justify-center transition"
            >
              <i class="fa-solid fa-arrow-right text-xs"></i>
            </button>
          </div>
        </div>

        @if(session('testimonial_status'))
          <div class="mt-6 px-5 py-3.5 rounded-xl bg-emerald-500 text-white font-mono text-xs font-bold shadow-[4px_4px_0_0_rgba(16,185,129,0.3)]">
            <i class="fa-solid fa-check mr-2"></i>{{ session('testimonial_status') }}
          </div>
        @endif

        @if(session('testimonial_error'))
          <div class="mt-6 px-5 py-3.5 rounded-xl bg-rose-600 text-white font-mono text-xs font-bold shadow-[4px_4px_0_0_rgba(225,29,72,0.3)]">
            <i class="fa-solid fa-triangle-exclamation mr-2"></i>{{ session('testimonial_error') }}
          </div>
        @endif

        <!-- PUBLIC TESTIMONIAL SUBMISSION FORM (THROTTLED 1x / MINUTE) -->
        <div id="public-testi-form-wrap" class="{{ ($errors->hasAny(['client_name', 'role', 'company', 'rating', 'quote']) || session('testimonial_error')) ? '' : 'hidden' }} mt-8">
          <form method="POST" action="{{ route('testimoni.store.public') }}" class="pixel-card relative rounded-2xl bg-white p-6 sm:p-8 space-y-4">
            @csrf
            <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-zinc-100">
              <div>
                <span class="font-mono text-[10px] font-bold uppercase tracking-widest text-rose-600">// Form Publik Testimoni</span>
                <h3 class="font-display text-2xl uppercase text-zinc-950">BAGIKAN PENGALAMAN ANDA</h3>
              </div>
              <span class="font-mono text-[10px] font-bold uppercase px-2.5 py-1 rounded-lg bg-zinc-100 text-zinc-600">
                Limit: 1x Request / Menit
              </span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
              <div>
                <label class="block font-mono text-[11px] font-bold uppercase mb-1">Nama Anda</label>
                <input type="text" name="client_name" value="{{ old('client_name') }}" required placeholder="Budi Santoso" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-zinc-200 focus:border-rose-600 focus:outline-none text-sm" />
              </div>
              <div>
                <label class="block font-mono text-[11px] font-bold uppercase mb-1">Jabatan</label>
                <input type="text" name="role" value="{{ old('role') }}" required placeholder="Owner / Manager" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-zinc-200 focus:border-rose-600 focus:outline-none text-sm" />
              </div>
              <div>
                <label class="block font-mono text-[11px] font-bold uppercase mb-1">Bisnis / Instansi</label>
                <input type="text" name="company" value="{{ old('company') }}" required placeholder="Nama Usaha" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-zinc-200 focus:border-rose-600 focus:outline-none text-sm" />
              </div>
              <div>
                <label class="block font-mono text-[11px] font-bold uppercase mb-1">Rating</label>
                <select name="rating" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-zinc-200 focus:border-rose-600 focus:outline-none text-sm">
                  @for($r = 5; $r >= 1; $r--)
                    <option value="{{ $r }}" @selected((int) old('rating', 5) === $r)>{{ $r }} Bintang</option>
                  @endfor
                </select>
              </div>
            </div>

            <div>
              <label class="block font-mono text-[11px] font-bold uppercase mb-1">Testimoni Anda</label>
              <textarea name="quote" rows="3" required placeholder="Ceritakan pengalaman bekerja sama..." class="w-full px-3.5 py-2.5 rounded-xl border-2 border-zinc-200 focus:border-rose-600 focus:outline-none text-sm">{{ old('quote') }}</textarea>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-4 pt-1">
              <label class="inline-flex items-center gap-2 text-xs font-bold uppercase text-zinc-700 cursor-pointer">
                <input type="checkbox" name="is_anonymous" value="1" @checked(old('is_anonymous')) />
                <span>Tampilkan sebagai Klien Anonim</span>
              </label>

              <button type="submit" class="px-6 py-3 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-extrabold uppercase tracking-wider shadow-[4px_4px_0_0_rgba(225,29,72,0.35)] transition">
                Kirim Testimoni &rarr;
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </section>
