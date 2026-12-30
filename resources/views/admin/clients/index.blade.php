@extends('admin.layouts.app')

@section('title', 'Kelola Klien')

@section('content')
  <div class="mb-8">
    <span class="font-mono text-xs font-bold uppercase tracking-widest text-rose-600">// Modul Klien</span>
    <h1 class="font-display text-4xl uppercase tracking-tight mt-1">PARTNER KLIEN.</h1>
    <p class="text-sm text-zinc-600 mt-1">Tambahkan partner klien beserta upload logo brand (PNG, JPG, WEBP, atau SVG) atau ikon Font Awesome.</p>
  </div>

  <form method="POST" enctype="multipart/form-data" action="{{ route('admin.klien.store') }}" class="pixel-card relative rounded-2xl bg-white p-6 mb-8 grid grid-cols-1 sm:grid-cols-5 gap-3 items-end">
    @csrf
    <div>
      <label class="block font-mono text-[11px] font-bold uppercase mb-1">Nama Klien</label>
      <input type="text" name="name" placeholder="Kopi Nusantara" required class="w-full px-3 py-2 rounded-xl border-2 border-zinc-200 text-sm" />
    </div>
    <div>
      <label class="block font-mono text-[11px] font-bold uppercase mb-1">Upload Logo Brand</label>
      <input type="file" name="logo" accept="image/png,image/jpeg,image/webp,image/svg+xml" class="w-full px-2.5 py-1.5 rounded-xl border-2 border-dashed border-zinc-300 text-xs bg-zinc-50" />
    </div>
    <div>
      <label class="block font-mono text-[11px] font-bold uppercase mb-1">Atau Icon (Opsional)</label>
      <input type="text" name="icon_class" placeholder="fa-solid fa-building" class="w-full px-3 py-2 rounded-xl border-2 border-zinc-200 text-sm" />
    </div>
    <div>
      <label class="block font-mono text-[11px] font-bold uppercase mb-1">Urutan</label>
      <input type="number" name="sort_order" value="{{ $clients->count() + 1 }}" required class="w-full px-3 py-2 rounded-xl border-2 border-zinc-200 text-sm" />
    </div>
    <button type="submit" class="py-2.5 px-4 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-extrabold uppercase">+ Tambah Klien</button>
  </form>

  <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    @foreach($clients as $client)
      <div class="pixel-card relative rounded-2xl bg-white p-5 space-y-4">
        <div class="flex items-center justify-between gap-4">
          <div class="flex items-center gap-3.5">
            @if($client->logo_path)
              <img src="{{ asset('storage/' . $client->logo_path) }}" alt="{{ $client->name }}" class="h-10 w-auto max-w-[100px] object-contain rounded-lg border border-zinc-200 p-1 bg-zinc-50" />
            @else
              <i class="{{ $client->icon_class }} text-2xl text-rose-600"></i>
            @endif
            <div>
              <p class="font-display text-xl uppercase leading-none">{{ $client->name }}</p>
              <span class="font-mono text-[10px] text-zinc-400">#{{ $client->sort_order }} &bull; {{ $client->logo_path ? 'Logo Brand' : 'Font Awesome' }}</span>
            </div>
          </div>

          <form method="POST" action="{{ route('admin.klien.destroy', $client) }}" onsubmit="return confirm('Hapus klien ini?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-600/10 text-rose-600 hover:bg-rose-600 hover:text-white text-xs font-bold uppercase transition">Hapus</button>
          </form>
        </div>

        <form method="POST" enctype="multipart/form-data" action="{{ route('admin.klien.update', $client) }}" class="pt-3 border-t border-zinc-100 flex flex-wrap items-center gap-2">
          @csrf
          @method('PUT')
          <input type="hidden" name="name" value="{{ $client->name }}" />
          <input type="hidden" name="icon_class" value="{{ $client->icon_class }}" />
          <input type="hidden" name="sort_order" value="{{ $client->sort_order }}" />
          <input type="hidden" name="is_active" value="{{ $client->is_active ? 1 : 0 }}" />
          <input type="file" name="logo" accept="image/png,image/jpeg,image/webp,image/svg+xml" required class="flex-1 min-w-[160px] text-xs px-2.5 py-1.5 rounded-lg border border-zinc-200 bg-zinc-50" />
          <button type="submit" class="px-3 py-1.5 rounded-lg bg-zinc-950 hover:bg-rose-600 text-white font-mono text-[11px] font-bold uppercase transition">
            Upload Logo
          </button>
        </form>
      </div>
    @endforeach
  </div>
@endsection
