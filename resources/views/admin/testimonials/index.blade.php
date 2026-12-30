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
    <div class="flex flex-col sm:flex-row gap-3 items-end">
      <div class="flex-1 w-full">
        <label class="block font-mono text-[11px] font-bold uppercase mb-1">Kutipan Testimoni</label>
        <textarea name="quote" rows="2" required class="w-full px-3 py-2 rounded-xl border-2 border-zinc-200 text-sm"></textarea>
      </div>
      <button type="submit" class="py-2.5 px-5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-extrabold uppercase shrink-0">+ Tambah</button>
    </div>
  </form>

  <div class="space-y-4">
    @foreach($testimonials as $testimonial)
      <div class="pixel-card relative rounded-2xl bg-white p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
          <p class="font-bold text-sm">{{ $testimonial->client_name }} &mdash; <span class="text-rose-600">{{ $testimonial->role }}, {{ $testimonial->company }}</span></p>
          <p class="text-xs text-zinc-600 mt-1">&ldquo;{{ $testimonial->quote }}&rdquo;</p>
        </div>
        <form method="POST" action="{{ route('admin.testimoni.destroy', $testimonial) }}" onsubmit="return confirm('Hapus testimoni ini?')">
          @csrf
          @method('DELETE')
          <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-600/10 text-rose-600 hover:bg-rose-600 hover:text-white text-xs font-bold uppercase transition">Hapus</button>
        </form>
      </div>
    @endforeach
  </div>
@endsection
