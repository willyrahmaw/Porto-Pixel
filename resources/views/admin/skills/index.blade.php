@extends('admin.layouts.app')

@section('title', 'Kelola Keahlian')

@section('content')
  <div class="mb-8">
    <span class="font-mono text-xs font-bold uppercase tracking-widest text-rose-600">// Modul Keahlian</span>
    <h1 class="font-display text-4xl uppercase tracking-tight mt-1">TEKNOLOGI &amp; TOOLS.</h1>
  </div>

  <form method="POST" action="{{ route('admin.keahlian.store') }}" class="pixel-card relative rounded-2xl bg-white p-6 mb-8 grid grid-cols-1 sm:grid-cols-5 gap-3 items-end">
    @csrf
    <div>
      <label class="block font-mono text-[11px] font-bold uppercase mb-1">Nama</label>
      <input type="text" name="name" placeholder="Laravel" required class="w-full px-3 py-2 rounded-xl border-2 border-zinc-200 text-sm" />
    </div>
    <div>
      <label class="block font-mono text-[11px] font-bold uppercase mb-1">Icon Class (FA)</label>
      <input type="text" name="icon_class" placeholder="fa-brands fa-laravel" required class="w-full px-3 py-2 rounded-xl border-2 border-zinc-200 text-sm" />
    </div>
    <div>
      <label class="block font-mono text-[11px] font-bold uppercase mb-1">Warna Hex</label>
      <input type="text" name="icon_color" value="#e11d48" required class="w-full px-3 py-2 rounded-xl border-2 border-zinc-200 text-sm" />
    </div>
    <div>
      <label class="block font-mono text-[11px] font-bold uppercase mb-1">Urutan</label>
      <input type="number" name="sort_order" value="{{ $skills->count() + 1 }}" required class="w-full px-3 py-2 rounded-xl border-2 border-zinc-200 text-sm" />
    </div>
    <button type="submit" class="py-2.5 px-4 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-extrabold uppercase">+ Tambah</button>
  </form>

  <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    @foreach($skills as $skill)
      <div class="pixel-card relative rounded-2xl bg-white p-5 flex items-center justify-between gap-4">
        <div class="flex items-center gap-3">
          <i class="{{ $skill->icon_class }} text-2xl" style="color: {{ $skill->icon_color }};"></i>
          <div>
            <p class="font-display text-xl uppercase leading-none">{{ $skill->name }}</p>
            <span class="font-mono text-[10px] text-zinc-400">#{{ $skill->sort_order }} &bull; {{ $skill->icon_class }}</span>
          </div>
        </div>
        <form method="POST" action="{{ route('admin.keahlian.destroy', $skill) }}" onsubmit="return confirm('Hapus keahlian ini?')">
          @csrf
          @method('DELETE')
          <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-600/10 text-rose-600 hover:bg-rose-600 hover:text-white text-xs font-bold uppercase transition">Hapus</button>
        </form>
      </div>
    @endforeach
  </div>
@endsection
