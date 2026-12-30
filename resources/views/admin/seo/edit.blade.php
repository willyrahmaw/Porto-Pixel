@extends('admin.layouts.app')

@section('title', 'Pengaturan SEO')

@section('content')
  <div class="mb-8">
    <span class="font-mono text-xs font-bold uppercase tracking-widest text-rose-600">// Modul SEO &amp; Meta Tags</span>
    <h1 class="font-display text-4xl uppercase tracking-tight mt-1">PENGATURAN SEO.</h1>
    <p class="text-sm text-zinc-600 mt-1">Atur judul pencarian Google, deskripsi, kata kunci, dan gambar share sosial media (Open Graph).</p>
  </div>

  <!-- Live Google Search Snippet Preview -->
  <div class="pixel-card relative rounded-2xl bg-white p-6 mb-8 max-w-4xl">
    <span class="font-mono text-[10px] font-bold uppercase tracking-widest text-zinc-400">Preview Hasil Pencarian Google</span>
    <div class="mt-3">
      <p class="text-xs text-zinc-600 font-mono">{{ url('/') }}</p>
      <p class="text-lg font-bold text-[#1a0dab] leading-snug mt-0.5">
        {{ $setting->seo_title ?: 'Willy Rahma Wijaya — Full Stack Developer & ML Enthusiast' }}
      </p>
      <p class="text-sm text-zinc-600 mt-1 leading-relaxed">
        {{ $setting->seo_description ?: 'Portofolio resmi Willy Rahma Wijaya — Full Stack Developer & Machine Learning Enthusiast asal Indonesia.' }}
      </p>
    </div>
  </div>

  <form method="POST" enctype="multipart/form-data" action="{{ route('admin.seo.update') }}" class="pixel-card relative rounded-2xl bg-white p-7 sm:p-9 max-w-4xl space-y-5">
    @csrf
    @method('PUT')

    <div>
      <label class="block font-mono text-xs font-bold uppercase mb-1.5">SEO Title (Disarankan 50–65 karakter)</label>
      <input type="text" name="seo_title" value="{{ old('seo_title', $setting->seo_title ?: 'Willy Rahma Wijaya — Full Stack Developer & ML Enthusiast') }}" required class="w-full px-4 py-2.5 rounded-xl border-2 border-zinc-200 focus:border-rose-600 focus:outline-none text-sm" />
    </div>

    <div>
      <label class="block font-mono text-xs font-bold uppercase mb-1.5">Meta Description (Disarankan 120–160 karakter)</label>
      <textarea name="seo_description" rows="3" required class="w-full px-4 py-2.5 rounded-xl border-2 border-zinc-200 focus:border-rose-600 focus:outline-none text-sm">{{ old('seo_description', $setting->seo_description ?: 'Portofolio resmi Willy Rahma Wijaya — Full Stack Developer & Machine Learning Enthusiast asal Indonesia. Jasa pembuatan website, maintenance, fix bug, dan pengembangan fitur dengan prinsip 1 Klien, 1 Fokus.') }}</textarea>
    </div>

    <div>
      <label class="block font-mono text-xs font-bold uppercase mb-1.5">Tag SEO / Meta Keywords (Ketik lalu tekan Enter atau koma)</label>
      <div id="seo-tags-box" class="flex flex-wrap items-center gap-2 p-3 rounded-xl border-2 border-zinc-200 focus-within:border-rose-600 bg-white">
        <div id="seo-tags-list" class="flex flex-wrap items-center gap-2"></div>
        <input id="seo-tag-input" type="text" placeholder="Tambah tag SEO..." class="flex-1 min-w-[160px] text-sm focus:outline-none py-1" />
      </div>
      <input type="hidden" id="seo-keywords-hidden" name="seo_keywords" value="{{ old('seo_keywords', $setting->seo_keywords ?: 'Willy Rahma Wijaya, Web Developer Indonesia, Full Stack Developer, Machine Learning Enthusiast, Jasa Pembuatan Website, Laravel Developer') }}" />
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
      <div>
        <label class="block font-mono text-xs font-bold uppercase mb-1.5">Robots Meta Tag</label>
        <select name="seo_robots" class="w-full px-4 py-2.5 rounded-xl border-2 border-zinc-200 focus:border-rose-600 focus:outline-none text-sm">
          @foreach(['index, follow' => 'index, follow (Izinkan Google Index)', 'noindex, nofollow' => 'noindex, nofollow (Sembunyikan)', 'index, nofollow' => 'index, nofollow', 'noindex, follow' => 'noindex, follow'] as $val => $label)
            <option value="{{ $val }}" @selected(old('seo_robots', $setting->seo_robots ?: 'index, follow') === $val)>{{ $label }}</option>
          @endforeach
        </select>
      </div>
      <div>
        <label class="block font-mono text-xs font-bold uppercase mb-1.5">Google Site Verification (Kode Content)</label>
        <input type="text" name="seo_google_verification" value="{{ old('seo_google_verification', $setting->seo_google_verification) }}" placeholder="contoh: abc123xyz..." class="w-full px-4 py-2.5 rounded-xl border-2 border-zinc-200 focus:border-rose-600 focus:outline-none text-sm" />
      </div>
    </div>

    <div>
      <label class="block font-mono text-xs font-bold uppercase mb-1.5">Custom Tag SEO / Script &lt;head&gt; (Opsional)</label>
      <textarea name="seo_head_tags" rows="3" placeholder='<meta name="bingbot" content="index, follow" />' class="w-full px-4 py-2.5 rounded-xl border-2 border-zinc-200 focus:border-rose-600 focus:outline-none font-mono text-xs">{{ old('seo_head_tags', $setting->seo_head_tags) }}</textarea>
      <p class="font-mono text-[11px] text-zinc-500 mt-1">Bisa diisi tag &lt;meta&gt; tambahan, Google Tag Manager, atau Google Analytics.</p>
    </div>

    <script>
      (function () {
        const hidden = document.getElementById('seo-keywords-hidden');
        const list = document.getElementById('seo-tags-list');
        const input = document.getElementById('seo-tag-input');
        let tags = (hidden.value || '').split(',').map(s => s.trim()).filter(Boolean);

        function render() {
          list.innerHTML = '';
          tags.forEach((tag, idx) => {
            const pill = document.createElement('span');
            pill.className = 'inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-rose-600/10 border border-rose-600/20 font-mono text-xs font-bold text-rose-700';
            pill.innerHTML = `<span>${tag.replace(/</g, '&lt;')}</span><button type="button" data-idx="${idx}" class="text-rose-600 hover:text-zinc-950 font-bold">&times;</button>`;
            pill.querySelector('button').addEventListener('click', () => {
              tags.splice(idx, 1);
              render();
            });
            list.appendChild(pill);
          });
          hidden.value = tags.join(', ');
        }

        function addTag(raw) {
          raw.split(',').map(s => s.trim()).filter(Boolean).forEach((t) => {
            if (!tags.includes(t)) tags.push(t);
          });
          render();
        }

        input.addEventListener('keydown', (e) => {
          if (e.key === 'Enter' || e.key === ',') {
            e.preventDefault();
            if (input.value.trim()) {
              addTag(input.value);
              input.value = '';
            }
          } else if (e.key === 'Backspace' && !input.value && tags.length) {
            tags.pop();
            render();
          }
        });

        input.addEventListener('blur', () => {
          if (input.value.trim()) {
            addTag(input.value);
            input.value = '';
          }
        });

        render();
      })();
    </script>

    <div>
      <label class="block font-mono text-xs font-bold uppercase mb-1.5">OG Image / Thumbnail Share (1200x630 disarankan)</label>
      <input type="file" name="seo_og_image_file" accept="image/png,image/jpeg,image/webp" class="w-full px-4 py-2.5 rounded-xl border-2 border-dashed border-zinc-300 focus:border-rose-600 focus:outline-none text-sm bg-zinc-50" />
      <p class="font-mono text-[11px] text-zinc-500 mt-1">
        Gambar saat ini:
        <a href="{{ $setting->seo_og_image ? asset('storage/' . $setting->seo_og_image) : asset('assets/images/hero-bg-pixel.jpg') }}" target="_blank" class="text-rose-600 underline">
          {{ $setting->seo_og_image ? 'storage/' . $setting->seo_og_image : 'assets/images/hero-bg-pixel.jpg (Default)' }}
        </a>
      </p>
    </div>

    <div class="flex flex-wrap items-center gap-3 pt-2">
      <button type="submit" class="px-6 py-3 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-extrabold uppercase tracking-wider shadow-[4px_4px_0_0_rgba(225,29,72,0.35)] transition">
        Simpan SEO &amp; Update Sitemap
      </button>
      <a href="{{ asset('sitemap.xml') }}" target="_blank" class="px-5 py-3 rounded-xl border-2 border-zinc-200 hover:border-zinc-950 font-mono text-xs font-bold uppercase transition">
        Lihat sitemap.xml &rarr;
      </a>
    </div>
  </form>
@endsection
