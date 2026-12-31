@extends('admin.layouts.app')

@section('title', $project->exists ? 'Edit Proyek' : 'Tambah Proyek')

@section('content')
  <div class="mb-8">
    <a href="{{ route('admin.proyek.index') }}" class="font-mono text-xs font-bold uppercase text-zinc-500 hover:text-rose-600">&larr; Kembali</a>
    <h1 class="font-display text-4xl uppercase tracking-tight mt-2">{{ $project->exists ? 'EDIT PROYEK.' : 'TAMBAH PROYEK.' }}</h1>
  </div>

  <form method="POST" enctype="multipart/form-data" action="{{ $project->exists ? route('admin.proyek.update', $project) : route('admin.proyek.store') }}" class="pixel-card relative rounded-2xl bg-white p-7 sm:p-9 max-w-4xl space-y-5">
    @csrf
    @if($project->exists) @method('PUT') @endif

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
      <div>
        <label class="block font-mono text-xs font-bold uppercase mb-1.5">Judul Proyek</label>
        <input type="text" name="title" value="{{ old('title', $project->title) }}" required class="w-full px-4 py-2.5 rounded-xl border-2 border-zinc-200 focus:border-rose-600 focus:outline-none text-sm" />
      </div>
      <div>
        <label class="block font-mono text-xs font-bold uppercase mb-1.5">Slug (opsional)</label>
        <input type="text" name="slug" value="{{ old('slug', $project->slug) }}" class="w-full px-4 py-2.5 rounded-xl border-2 border-zinc-200 focus:border-rose-600 focus:outline-none text-sm" />
      </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
      <div>
        <label class="block font-mono text-xs font-bold uppercase mb-1.5">Kategori</label>
        <select name="category" class="w-full px-4 py-2.5 rounded-xl border-2 border-zinc-200 focus:border-rose-600 focus:outline-none text-sm">
          @foreach(['webapp' => 'Web App', 'company' => 'Company Profile', 'landing' => 'Landing Page'] as $val => $label)
            <option value="{{ $val }}" @selected(old('category', $project->category) === $val)>{{ $label }}</option>
          @endforeach
        </select>
      </div>
      <div>
        <label class="block font-mono text-xs font-bold uppercase mb-1.5">Badge Label</label>
        <input type="text" name="badge_label" value="{{ old('badge_label', $project->badge_label) }}" required class="w-full px-4 py-2.5 rounded-xl border-2 border-zinc-200 focus:border-rose-600 focus:outline-none text-sm" />
      </div>
      <div>
        <label class="block font-mono text-xs font-bold uppercase mb-1.5">Accent Color</label>
        <select name="accent_color" class="w-full px-4 py-2.5 rounded-xl border-2 border-zinc-200 focus:border-rose-600 focus:outline-none text-sm">
          @foreach(['rose', 'orange', 'cyan', 'emerald'] as $color)
            <option value="{{ $color }}" @selected(old('accent_color', $project->accent_color) === $color)>{{ ucfirst($color) }}</option>
          @endforeach
        </select>
      </div>
    </div>

    <div>
      <label class="block font-mono text-xs font-bold uppercase mb-1.5">Deskripsi Proyek (Ringkasan Card dibuat otomatis)</label>
      <textarea name="description" rows="4" required class="w-full px-4 py-2.5 rounded-xl border-2 border-zinc-200 focus:border-rose-600 focus:outline-none text-sm">{{ old('description', $project->description) }}</textarea>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
      <div class="sm:col-span-2">
        <label class="block font-mono text-xs font-bold uppercase mb-1.5">Tech Stack (pisahkan koma)</label>
        <input type="text" name="tech_stack" value="{{ old('tech_stack', implode(', ', $project->tech_stack ?? [])) }}" required class="w-full px-4 py-2.5 rounded-xl border-2 border-zinc-200 focus:border-rose-600 focus:outline-none text-sm" />
      </div>
      <div>
        <label class="block font-mono text-xs font-bold uppercase mb-1.5">Urutan</label>
        <input type="number" name="sort_order" value="{{ old('sort_order', $project->sort_order) }}" required class="w-full px-4 py-2.5 rounded-xl border-2 border-zinc-200 focus:border-rose-600 focus:outline-none text-sm" />
      </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
      <div>
        <label class="block font-mono text-xs font-bold uppercase mb-1.5">Demo URL</label>
        <input type="text" name="demo_url" value="{{ old('demo_url', $project->demo_url) }}" class="w-full px-4 py-2.5 rounded-xl border-2 border-zinc-200 focus:border-rose-600 focus:outline-none text-sm" />
      </div>
      <div>
        <label class="block font-mono text-xs font-bold uppercase mb-1.5">Repository URL</label>
        <input type="text" name="repo_url" value="{{ old('repo_url', $project->repo_url) }}" class="w-full px-4 py-2.5 rounded-xl border-2 border-zinc-200 focus:border-rose-600 focus:outline-none text-sm" />
      </div>
    </div>

    <div>
      <label class="block font-mono text-xs font-bold uppercase mb-1.5">Upload Gambar Proyek (Bisa Pilih Banyak)</label>
      <input id="project-images-input" type="file" name="images[]" multiple accept="image/png,image/jpeg,image/webp" class="w-full px-4 py-2.5 rounded-xl border-2 border-dashed border-zinc-300 focus:border-rose-600 focus:outline-none text-sm bg-zinc-50" />
      <p class="font-mono text-[11px] text-zinc-500 mt-1">Format: JPG, PNG, WEBP. Gambar otomatis dikompres &amp; di-resize (maks. 1600px) sebelum dikirim agar upload ringan dan cepat.</p>
      <p id="images-compress-status" class="hidden font-mono text-[11px] mt-1.5"></p>
    </div>

    <label class="inline-flex items-center gap-2 text-xs font-bold uppercase">
      <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $project->is_published)) />
      <span>Tampilkan di Portofolio</span>
    </label>

    <div>
      <button id="project-submit-btn" type="submit" class="px-6 py-3 rounded-xl bg-rose-600 hover:bg-rose-700 disabled:opacity-50 disabled:cursor-not-allowed text-white text-xs font-extrabold uppercase tracking-wider shadow-[4px_4px_0_0_rgba(225,29,72,0.35)] transition">
        Simpan Proyek
      </button>
    </div>
  </form>

  @if($project->exists && $project->images->isNotEmpty())
    <div class="pixel-card relative rounded-2xl bg-white p-7 sm:p-9 max-w-4xl mt-8">
      <div class="flex items-center justify-between gap-4 mb-5">
        <div>
          <span class="font-mono text-[11px] font-bold uppercase tracking-widest text-rose-600">// Galeri Proyek</span>
          <h2 class="font-display text-2xl uppercase mt-0.5">GAMBAR TERUNGGAH ({{ $project->images->count() }})</h2>
        </div>
      </div>

      <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
        @foreach($project->images as $img)
          <div class="relative rounded-xl border-2 border-zinc-200 overflow-hidden bg-zinc-50 group">
            <img src="{{ asset('storage/' . $img->image_path) }}" alt="{{ $project->title }}" class="w-full h-36 object-cover" />
            <form method="POST" action="{{ route('admin.proyek.images.destroy', [$project, $img]) }}" onsubmit="return confirm('Hapus gambar ini?')" class="p-2 bg-white border-t border-zinc-200 flex justify-end">
              @csrf
              @method('DELETE')
              <button type="submit" class="px-3 py-1 rounded-lg bg-rose-600/10 text-rose-600 hover:bg-rose-600 hover:text-white font-mono text-[11px] font-bold uppercase transition">
                Hapus
              </button>
            </form>
          </div>
        @endforeach
      </div>
    </div>
  @endif

  <script>
    (function () {
      const input = document.getElementById('project-images-input');
      const statusEl = document.getElementById('images-compress-status');
      const submitBtn = document.getElementById('project-submit-btn');
      if (!input || !statusEl || !submitBtn) return;

      const MAX_DIM = 1600;
      const QUALITY = 0.82;
      const SERVER_SAFE_BYTES = 11 * 1024 * 1024; // Di bawah limit ModSecurity 12.5MB

      function formatBytes(bytes) {
        if (bytes < 1024) return bytes + ' B';
        if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
        return (bytes / (1024 * 1024)).toFixed(2) + ' MB';
      }

      function compressImage(file) {
        return new Promise((resolve) => {
          const url = URL.createObjectURL(file);
          const img = new Image();
          img.onload = function () {
            URL.revokeObjectURL(url);
            let w = img.naturalWidth || img.width;
            let h = img.naturalHeight || img.height;
            if (w > MAX_DIM || h > MAX_DIM) {
              const ratio = Math.min(MAX_DIM / w, MAX_DIM / h);
              w = Math.round(w * ratio);
              h = Math.round(h * ratio);
            }
            const canvas = document.createElement('canvas');
            canvas.width = w;
            canvas.height = h;
            const ctx = canvas.getContext('2d');
            ctx.drawImage(img, 0, 0, w, h);

            canvas.toBlob((blob) => {
              if (!blob) {
                resolve(file);
                return;
              }
              const baseName = file.name.replace(/\.[^.]+$/, '');
              const ext = blob.type === 'image/webp' ? 'webp' : 'jpg';
              const compressed = new File([blob], baseName + '.' + ext, {
                type: blob.type,
                lastModified: Date.now(),
              });
              resolve(compressed.size < file.size ? compressed : file);
            }, 'image/webp', QUALITY);
          };
          img.onerror = function () {
            URL.revokeObjectURL(url);
            resolve(file);
          };
          img.src = url;
        });
      }

      input.addEventListener('change', async function () {
        const files = Array.from(input.files || []);
        if (!files.length) {
          statusEl.classList.add('hidden');
          return;
        }

        submitBtn.disabled = true;
        statusEl.className = 'font-mono text-[11px] mt-1.5 text-amber-600 font-bold';
        statusEl.textContent = 'Mengompres ' + files.length + ' gambar...';

        const originalTotal = files.reduce((sum, f) => sum + f.size, 0);
        const dt = new DataTransfer();

        for (const file of files) {
          const out = await compressImage(file);
          dt.items.add(out);
        }

        input.files = dt.files;
        const compressedTotal = Array.from(dt.files).reduce((sum, f) => sum + f.size, 0);
        const savedPct = originalTotal > 0 ? Math.max(0, Math.round((1 - compressedTotal / originalTotal) * 100)) : 0;

        if (compressedTotal > SERVER_SAFE_BYTES) {
          statusEl.className = 'font-mono text-[11px] mt-1.5 text-rose-600 font-bold';
          statusEl.textContent = 'Total setelah kompres masih ' + formatBytes(compressedTotal) + ' (> 11 MB). Kurangi jumlah file per upload agar tidak ditolak server.';
        } else {
          statusEl.className = 'font-mono text-[11px] mt-1.5 text-emerald-600 font-bold';
          statusEl.textContent = files.length + ' gambar siap upload: ' + formatBytes(originalTotal) + ' -> ' + formatBytes(compressedTotal) + ' (hemat ' + savedPct + '%)';
        }

        submitBtn.disabled = false;
      });
    })();
  </script>
@endsection
