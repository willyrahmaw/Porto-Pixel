@extends('admin.layouts.app')

@section('title', 'Kelola Layanan & Jasa')

@section('content')
  <div class="mb-8">
    <span class="font-mono text-xs font-bold uppercase tracking-widest text-rose-600">// Modul Layanan &amp; Jasa</span>
    <h1 class="font-display text-4xl uppercase tracking-tight mt-1">LAYANAN &amp; JASA.</h1>
  </div>

  <div class="space-y-5">
    @foreach($services as $service)
      <form method="POST" action="{{ route('admin.jasa.update', $service) }}" class="pixel-card relative rounded-2xl bg-white p-6 space-y-4">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
          <div>
            <label class="block font-mono text-[11px] font-bold uppercase mb-1">Nomor</label>
            <input type="text" name="step_number" value="{{ $service->step_number }}" required class="w-full px-3 py-2 rounded-xl border-2 border-zinc-200 text-sm" />
          </div>
          <div>
            <label class="block font-mono text-[11px] font-bold uppercase mb-1">Badge</label>
            <input type="text" name="badge" value="{{ $service->badge }}" required class="w-full px-3 py-2 rounded-xl border-2 border-zinc-200 text-sm" />
          </div>
          <div>
            <label class="block font-mono text-[11px] font-bold uppercase mb-1">Icon Class</label>
            <input type="text" name="icon_class" value="{{ $service->icon_class }}" required class="w-full px-3 py-2 rounded-xl border-2 border-zinc-200 text-sm" />
          </div>
          <div>
            <label class="block font-mono text-[11px] font-bold uppercase mb-1">Accent</label>
            <select name="accent_color" class="w-full px-3 py-2 rounded-xl border-2 border-zinc-200 text-sm">
              @foreach(['rose', 'orange', 'cyan', 'emerald'] as $c)
                <option value="{{ $c }}" @selected($service->accent_color === $c)>{{ ucfirst($c) }}</option>
              @endforeach
            </select>
          </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
          <div class="sm:col-span-2">
            <label class="block font-mono text-[11px] font-bold uppercase mb-1">Judul Layanan</label>
            <input type="text" name="title" value="{{ $service->title }}" required class="w-full px-3 py-2 rounded-xl border-2 border-zinc-200 text-sm" />
          </div>
          <div>
            <label class="block font-mono text-[11px] font-bold uppercase mb-1">Urutan</label>
            <input type="number" name="sort_order" value="{{ $service->sort_order }}" required class="w-full px-3 py-2 rounded-xl border-2 border-zinc-200 text-sm" />
          </div>
        </div>
        <div>
          <label class="block font-mono text-[11px] font-bold uppercase mb-1">Deskripsi</label>
          <textarea name="description" rows="2" required class="w-full px-3 py-2 rounded-xl border-2 border-zinc-200 text-sm">{{ $service->description }}</textarea>
        </div>
        <div class="flex flex-wrap items-center justify-between gap-4">
          <div class="flex-1 min-w-[220px]">
            <label class="block font-mono text-[11px] font-bold uppercase mb-1">Tags (pisahkan koma)</label>
            <input type="text" name="tags" value="{{ implode(', ', $service->tags ?? []) }}" required class="w-full px-3 py-2 rounded-xl border-2 border-zinc-200 text-sm" />
          </div>
          <label class="inline-flex items-center gap-2 text-xs font-bold uppercase pt-5">
            <input type="checkbox" name="is_active" value="1" @checked($service->is_active) />
            <span>Aktif</span>
          </label>
          <button type="submit" class="mt-5 px-5 py-2.5 rounded-xl bg-zinc-950 hover:bg-rose-600 text-white text-xs font-extrabold uppercase transition">Simpan</button>
        </div>
      </form>
    @endforeach
  </div>
@endsection
