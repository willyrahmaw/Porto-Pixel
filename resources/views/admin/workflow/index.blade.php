@extends('admin.layouts.app')

@section('title', 'Kelola Cara Kerja')

@section('content')
  <div class="mb-8">
    <span class="font-mono text-xs font-bold uppercase tracking-widest text-rose-600">// Modul Cara Kerja</span>
    <h1 class="font-display text-4xl uppercase tracking-tight mt-1">1 KLIEN, 1 FOKUS.</h1>
  </div>

  <div class="space-y-5">
    @foreach($steps as $step)
      <form method="POST" action="{{ route('admin.cara-kerja.update', $step) }}" class="pixel-card relative rounded-2xl bg-white p-6 space-y-4">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
          <div>
            <label class="block font-mono text-[11px] font-bold uppercase mb-1">Nomor</label>
            <input type="text" name="step_number" value="{{ $step->step_number }}" required class="w-full px-3 py-2 rounded-xl border-2 border-zinc-200 text-sm" />
          </div>
          <div>
            <label class="block font-mono text-[11px] font-bold uppercase mb-1">Eyebrow</label>
            <input type="text" name="eyebrow" value="{{ $step->eyebrow }}" required class="w-full px-3 py-2 rounded-xl border-2 border-zinc-200 text-sm" />
          </div>
          <div>
            <label class="block font-mono text-[11px] font-bold uppercase mb-1">Icon Class</label>
            <input type="text" name="icon_class" value="{{ $step->icon_class }}" required class="w-full px-3 py-2 rounded-xl border-2 border-zinc-200 text-sm" />
          </div>
          <div>
            <label class="block font-mono text-[11px] font-bold uppercase mb-1">Urutan</label>
            <input type="number" name="sort_order" value="{{ $step->sort_order }}" required class="w-full px-3 py-2 rounded-xl border-2 border-zinc-200 text-sm" />
          </div>
        </div>
        <div>
          <label class="block font-mono text-[11px] font-bold uppercase mb-1">Judul Langkah</label>
          <input type="text" name="title" value="{{ $step->title }}" required class="w-full px-3 py-2 rounded-xl border-2 border-zinc-200 text-sm" />
        </div>
        <div>
          <label class="block font-mono text-[11px] font-bold uppercase mb-1">Deskripsi</label>
          <textarea name="description" rows="2" required class="w-full px-3 py-2 rounded-xl border-2 border-zinc-200 text-sm">{{ $step->description }}</textarea>
        </div>
        <div class="flex flex-wrap items-center justify-between gap-4">
          <div class="flex-1 min-w-[220px]">
            <label class="block font-mono text-[11px] font-bold uppercase mb-1">Tags (pisahkan koma)</label>
            <input type="text" name="tags" value="{{ implode(', ', $step->tags ?? []) }}" required class="w-full px-3 py-2 rounded-xl border-2 border-zinc-200 text-sm" />
          </div>
          <label class="inline-flex items-center gap-2 text-xs font-bold uppercase pt-5">
            <input type="checkbox" name="is_highlighted" value="1" @checked($step->is_highlighted) />
            <span>Highlight Utama</span>
          </label>
          <button type="submit" class="mt-5 px-5 py-2.5 rounded-xl bg-zinc-950 hover:bg-rose-600 text-white text-xs font-extrabold uppercase transition">Simpan</button>
        </div>
      </form>
    @endforeach
  </div>
@endsection
