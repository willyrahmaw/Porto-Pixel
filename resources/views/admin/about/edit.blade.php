@extends('admin.layouts.app')

@section('title', 'Tentang Saya')

@section('content')
  <div class="mb-8">
    <span class="font-mono text-xs font-bold uppercase tracking-widest text-rose-600">// Modul Tentang Saya</span>
    <h1 class="font-display text-4xl uppercase tracking-tight mt-1">EDIT TENTANG SAYA.</h1>
  </div>

  <form method="POST" action="{{ route('admin.about.update') }}" class="pixel-card relative rounded-2xl bg-white p-7 sm:p-9 max-w-4xl space-y-5">
    @csrf
    @method('PUT')

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
      <div>
        <label class="block font-mono text-xs font-bold uppercase mb-1.5">Eyebrow</label>
        <input type="text" name="eyebrow" value="{{ old('eyebrow', $about->eyebrow) }}" required class="w-full px-4 py-2.5 rounded-xl border-2 border-zinc-200 focus:border-rose-600 focus:outline-none text-sm" />
      </div>
      <div>
        <label class="block font-mono text-xs font-bold uppercase mb-1.5">Heading</label>
        <input type="text" name="heading" value="{{ old('heading', $about->heading) }}" required class="w-full px-4 py-2.5 rounded-xl border-2 border-zinc-200 focus:border-rose-600 focus:outline-none text-sm" />
      </div>
      <div>
        <label class="block font-mono text-xs font-bold uppercase mb-1.5">Heading Accent</label>
        <input type="text" name="heading_accent" value="{{ old('heading_accent', $about->heading_accent) }}" required class="w-full px-4 py-2.5 rounded-xl border-2 border-zinc-200 focus:border-rose-600 focus:outline-none text-sm" />
      </div>
    </div>

    <div>
      <div class="flex flex-wrap items-center justify-between gap-2 mb-1.5">
        <label class="block font-mono text-xs font-bold uppercase">Paragraf 1 (Support HTML: &lt;strong&gt;, &lt;em&gt;, &lt;u&gt;, &lt;br&gt;, &lt;a&gt;)</label>
        <div class="flex items-center gap-1.5 font-mono text-[11px]">
          <button type="button" onclick="wrapSelection('bio_p1', '<strong>', '</strong>')" class="px-2.5 py-1 rounded-lg bg-zinc-100 hover:bg-zinc-950 hover:text-white font-bold transition">B</button>
          <button type="button" onclick="wrapSelection('bio_p1', '<em>', '</em>')" class="px-2.5 py-1 rounded-lg bg-zinc-100 hover:bg-zinc-950 hover:text-white italic transition">I</button>
          <button type="button" onclick="wrapSelection('bio_p1', '<u>', '</u>')" class="px-2.5 py-1 rounded-lg bg-zinc-100 hover:bg-zinc-950 hover:text-white underline transition">U</button>
          <button type="button" onclick="wrapSelection('bio_p1', '<span class=\'text-rose-600 font-bold\'>', '</span>')" class="px-2.5 py-1 rounded-lg bg-rose-600/10 text-rose-600 hover:bg-rose-600 hover:text-white font-bold transition">Rose</button>
        </div>
      </div>
      <textarea id="bio_p1" name="bio_paragraph_1" rows="4" required class="w-full px-4 py-2.5 rounded-xl border-2 border-zinc-200 focus:border-rose-600 focus:outline-none text-sm">{{ old('bio_paragraph_1', $about->bio_paragraph_1) }}</textarea>
    </div>

    <div>
      <div class="flex flex-wrap items-center justify-between gap-2 mb-1.5">
        <label class="block font-mono text-xs font-bold uppercase">Paragraf 2 (Support HTML)</label>
        <div class="flex items-center gap-1.5 font-mono text-[11px]">
          <button type="button" onclick="wrapSelection('bio_p2', '<strong>', '</strong>')" class="px-2.5 py-1 rounded-lg bg-zinc-100 hover:bg-zinc-950 hover:text-white font-bold transition">B</button>
          <button type="button" onclick="wrapSelection('bio_p2', '<em>', '</em>')" class="px-2.5 py-1 rounded-lg bg-zinc-100 hover:bg-zinc-950 hover:text-white italic transition">I</button>
          <button type="button" onclick="wrapSelection('bio_p2', '<u>', '</u>')" class="px-2.5 py-1 rounded-lg bg-zinc-100 hover:bg-zinc-950 hover:text-white underline transition">U</button>
          <button type="button" onclick="wrapSelection('bio_p2', '<span class=\'text-rose-600 font-bold\'>', '</span>')" class="px-2.5 py-1 rounded-lg bg-rose-600/10 text-rose-600 hover:bg-rose-600 hover:text-white font-bold transition">Rose</button>
        </div>
      </div>
      <textarea id="bio_p2" name="bio_paragraph_2" rows="4" required class="w-full px-4 py-2.5 rounded-xl border-2 border-zinc-200 focus:border-rose-600 focus:outline-none text-sm">{{ old('bio_paragraph_2', $about->bio_paragraph_2) }}</textarea>
    </div>

    <script>
      function wrapSelection(id, openTag, closeTag) {
        const el = document.getElementById(id);
        if (!el) return;
        const start = el.selectionStart;
        const end = el.selectionEnd;
        const selected = el.value.substring(start, end) || 'teks';
        el.value = el.value.substring(0, start) + openTag + selected + closeTag + el.value.substring(end);
        el.focus();
        el.selectionStart = start + openTag.length;
        el.selectionEnd = start + openTag.length + selected.length;
      }
    </script>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
      <div>
        <label class="block font-mono text-xs font-bold uppercase mb-1.5">Project Selesai (Otomatis dari DB Proyek)</label>
        <input type="text" name="projects_count" value="{{ old('projects_count', $about->projects_count) }}" required class="w-full px-4 py-2.5 rounded-xl border-2 border-zinc-200 focus:border-rose-600 focus:outline-none text-sm bg-zinc-50" />
      </div>
      <div>
        <label class="block font-mono text-xs font-bold uppercase mb-1.5">User Terlayani</label>
        <input type="text" name="users_count" value="{{ old('users_count', $about->users_count) }}" required class="w-full px-4 py-2.5 rounded-xl border-2 border-zinc-200 focus:border-rose-600 focus:outline-none text-sm" />
      </div>
      <div>
        <label class="block font-mono text-xs font-bold uppercase mb-1.5">Kepuasan Klien</label>
        <input type="text" name="satisfaction_rate" value="{{ old('satisfaction_rate', $about->satisfaction_rate) }}" required class="w-full px-4 py-2.5 rounded-xl border-2 border-zinc-200 focus:border-rose-600 focus:outline-none text-sm" />
      </div>
    </div>

    <button type="submit" class="px-6 py-3 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-extrabold uppercase tracking-wider shadow-[4px_4px_0_0_rgba(225,29,72,0.35)] transition">
      Simpan Profil
    </button>
  </form>
@endsection
