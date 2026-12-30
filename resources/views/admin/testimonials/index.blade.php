@extends('admin.layouts.app')

@section('title', 'Kelola Testimoni')

@section('content')
  <div class="mb-8">
    <span class="font-mono text-xs font-bold uppercase tracking-widest text-rose-600">// Modul Testimoni</span>
    <h1 class="font-display text-4xl uppercase tracking-tight mt-1">TESTIMONI KLIEN.</h1>
  </div>

  <form method="POST" action="{{ route('admin.testimoni.store') }}" class="pixel-card relative rounded-2xl bg-white p-6 mb-8 space-y-4">
    @csrf
    <div class="grid grid-cols-1 sm:grid-cols-5 gap-3">
      <div>
        <label class="block font-mono text-[11px] font-bold uppercase mb-1">Nama</label>
        <input type="text" name="client_name" required class="w-full px-3 py-2 rounded-xl border-2 border-zinc-200 text-sm" />
      </div>
      <div>
        <label class="block font-mono text-[11px] font-bold uppercase mb-1">Jabatan</label>
        <input type="text" name="role" required class="w-full px-3 py-2 rounded-xl border-2 border-zinc-200 text-sm" />
      </div>
      <div>
        <label class="block font-mono text-[11px] font-bold uppercase mb-1">Perusahaan</label>
        <input type="text" name="company" required class="w-full px-3 py-2 rounded-xl border-2 border-zinc-200 text-sm" />
      </div>
      <div>
        <label class="block font-mono text-[11px] font-bold uppercase mb-1">Rating (1-5)</label>
        <input type="number" name="rating" min="1" max="5" value="5" required class="w-full px-3 py-2 rounded-xl border-2 border-zinc-200 text-sm" />
      </div>
      <div>
        <label class="block font-mono text-[11px] font-bold uppercase mb-1">Urutan</label>
        <input type="number" name="sort_order" value="{{ $testimonials->count() + 1 }}" required class="w-full px-3 py-2 rounded-xl border-2 border-zinc-200 text-sm" />
      </div>
    </div>
    <div class="flex flex-col sm:flex-row gap-4 items-end">
      <div class="flex-1 w-full">
        <label class="block font-mono text-[11px] font-bold uppercase mb-1">Kutipan Testimoni</label>
        <textarea name="quote" rows="2" required class="w-full px-3 py-2 rounded-xl border-2 border-zinc-200 text-sm"></textarea>
      </div>
      <label class="inline-flex items-center gap-2 text-xs font-bold uppercase pb-2.5 shrink-0">
        <input type="checkbox" name="is_anonymous" value="1" />
        <span>Tampilkan Anonim</span>
      </label>
      <button type="submit" class="py-2.5 px-5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-extrabold uppercase shrink-0">+ Tambah</button>
    </div>
  </form>

  <div class="space-y-4">
    @foreach($testimonials as $testimonial)
      <div class="pixel-card relative rounded-2xl bg-white p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
          <p class="font-bold text-sm">
            {{ $testimonial->client_name }} &mdash; <span class="text-rose-600">{{ $testimonial->role }}, {{ $testimonial->company }}</span>
            @if($testimonial->is_anonymous)
              <span class="ml-2 px-2 py-0.5 rounded bg-zinc-950 text-white font-mono text-[10px] uppercase">Anonim di Web</span>
            @endif
          </p>
          <p class="text-xs text-zinc-600 mt-1">&ldquo;{{ $testimonial->quote }}&rdquo;</p>
        </div>
        <div class="flex items-center gap-2 shrink-0">
          <form method="POST" action="{{ route('admin.testimoni.update', $testimonial) }}">
            @csrf
            @method('PUT')
            <input type="hidden" name="client_name" value="{{ $testimonial->client_name }}" />
            <input type="hidden" name="role" value="{{ $testimonial->role }}" />
            <input type="hidden" name="company" value="{{ $testimonial->company }}" />
            <input type="hidden" name="quote" value="{{ $testimonial->quote }}" />
            <input type="hidden" name="rating" value="{{ $testimonial->rating }}" />
            <input type="hidden" name="sort_order" value="{{ $testimonial->sort_order }}" />
            <input type="hidden" name="is_published" value="{{ $testimonial->is_published ? 1 : 0 }}" />
            @if(!$testimonial->is_anonymous)
              <input type="hidden" name="is_anonymous" value="1" />
            @endif
            <button type="submit" class="px-3 py-1.5 rounded-lg bg-zinc-100 hover:bg-zinc-950 hover:text-white text-zinc-700 text-xs font-bold uppercase transition">
              {{ $testimonial->is_anonymous ? 'Tampilkan Nama' : 'Jadikan Anonim' }}
            </button>
          </form>
          <form method="POST" action="{{ route('admin.testimoni.destroy', $testimonial) }}" onsubmit="return confirm('Hapus testimoni ini?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-600/10 text-rose-600 hover:bg-rose-600 hover:text-white text-xs font-bold uppercase transition">Hapus</button>
          </form>
        </div>
      </div>
    @endforeach
  </div>
@endsection
