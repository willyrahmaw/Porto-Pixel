@extends('layouts.app')

@section('title', 'Kirim Testimoni — Willy Rahma Wijaya')

@section('content')
  <section class="relative min-h-screen flex items-center pt-32 pb-24 sm:py-36 px-5 sm:px-8 overflow-x-clip">
    <div class="pixel-bg-blend absolute inset-0 pointer-events-none select-none z-0 overflow-hidden" aria-hidden="true">
      <img
        src="{{ asset('assets/images/klien-bg-pixel.jpg') }}"
        alt=""
        class="pixel-art-img w-full h-full object-cover object-bottom"
      />
    </div>

    <div class="max-w-3xl w-full mx-auto relative z-10">
      <a href="{{ url('/#klien') }}" class="inline-flex items-center gap-2 font-mono text-xs font-bold uppercase tracking-wider text-zinc-600 hover:text-rose-600 mb-6 transition">
        <i class="fa-solid fa-arrow-left"></i>
        <span>Kembali ke Portofolio</span>
      </a>

      @if(session('testimonial_status'))
        <div class="mb-6 px-5 py-4 rounded-xl bg-emerald-500 text-white font-mono text-xs font-bold shadow-[4px_4px_0_0_rgba(16,185,129,0.3)] flex flex-wrap items-center justify-between gap-3">
          <span><i class="fa-solid fa-check mr-2"></i>{{ session('testimonial_status') }}</span>
          <a href="{{ url('/#klien') }}" class="underline uppercase">Lihat di Slider &rarr;</a>
        </div>
      @endif

      @if(session('testimonial_error'))
        <div class="mb-6 px-5 py-4 rounded-xl bg-rose-600 text-white font-mono text-xs font-bold shadow-[4px_4px_0_0_rgba(225,29,72,0.3)]">
          <i class="fa-solid fa-triangle-exclamation mr-2"></i>{{ session('testimonial_error') }}
        </div>
      @endif

      @if($errors->any())
        <div class="mb-6 px-5 py-4 rounded-xl bg-rose-600 text-white font-mono text-xs space-y-1">
          @foreach($errors->all() as $error)
            <p>&bull; {{ $error }}</p>
          @endforeach
        </div>
      @endif

      <form method="POST" action="{{ route('testimoni.store.public') }}" class="pixel-card relative rounded-2xl bg-white p-7 sm:p-10 space-y-5">
        @csrf
        <input type="hidden" name="form_token" value="{{ $formToken }}" />
        <div class="hidden" aria-hidden="true">
          <label for="website_url">Website</label>
          <input id="website_url" type="text" name="website_url" tabindex="-1" autocomplete="off" />
        </div>
        <div class="pb-4 border-b border-zinc-100">
          <span class="font-mono text-[11px] font-bold uppercase tracking-widest text-rose-600">// Testimoni Klien</span>
          <h1 class="font-display text-4xl sm:text-5xl uppercase tracking-tight text-zinc-950 leading-[0.95] mt-1">
            BAGIKAN PENGALAMAN <span class="text-rose-600">ANDA.</span>
          </h1>
          <p class="text-sm text-zinc-600 mt-2">
            Ceritakan kesan Anda selama bekerja sama. Anda juga dapat memilih untuk tampil secara anonim.
          </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label class="block font-mono text-[11px] font-bold uppercase mb-1.5">Nama Anda</label>
            <input type="text" name="client_name" value="{{ old('client_name') }}" required placeholder="Budi Santoso" class="w-full px-4 py-2.5 rounded-xl border-2 border-zinc-200 focus:border-rose-600 focus:outline-none text-sm" />
          </div>
          <div>
            <label class="block font-mono text-[11px] font-bold uppercase mb-1.5">Jabatan</label>
            <input type="text" name="role" value="{{ old('role') }}" required placeholder="Owner / Manager" class="w-full px-4 py-2.5 rounded-xl border-2 border-zinc-200 focus:border-rose-600 focus:outline-none text-sm" />
          </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label class="block font-mono text-[11px] font-bold uppercase mb-1.5">Bisnis / Instansi</label>
            <input type="text" name="company" value="{{ old('company') }}" required placeholder="Nama Usaha" class="w-full px-4 py-2.5 rounded-xl border-2 border-zinc-200 focus:border-rose-600 focus:outline-none text-sm" />
          </div>
          <div>
            <label class="block font-mono text-[11px] font-bold uppercase mb-1.5">Rating</label>
            <select name="rating" class="w-full px-4 py-2.5 rounded-xl border-2 border-zinc-200 focus:border-rose-600 focus:outline-none text-sm">
              @for($r = 5; $r >= 1; $r--)
                <option value="{{ $r }}" @selected((int) old('rating', 5) === $r)>{{ $r }} Bintang</option>
              @endfor
            </select>
          </div>
        </div>

        <div>
          <label class="block font-mono text-[11px] font-bold uppercase mb-1.5">Testimoni Anda</label>
          <textarea name="quote" rows="4" required placeholder="Ceritakan pengalaman bekerja sama..." class="w-full px-4 py-2.5 rounded-xl border-2 border-zinc-200 focus:border-rose-600 focus:outline-none text-sm">{{ old('quote') }}</textarea>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-4 pt-2">
          <label class="inline-flex items-center gap-2 text-xs font-bold uppercase text-zinc-700 cursor-pointer">
            <input type="checkbox" name="is_anonymous" value="1" @checked(old('is_anonymous')) />
            <span>Tampilkan sebagai Klien Anonim</span>
          </label>

          <button type="submit" class="px-6 py-3.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-extrabold uppercase tracking-wider shadow-[4px_4px_0_0_rgba(225,29,72,0.35)] transition">
            Kirim Testimoni &rarr;
          </button>
        </div>
      </form>
    </div>
  </section>
@endsection
