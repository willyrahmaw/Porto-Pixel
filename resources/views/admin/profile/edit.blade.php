@extends('admin.layouts.app')

@section('title', 'Akun & Keamanan')

@section('content')
  <div class="mb-8">
    <span class="font-mono text-xs font-bold uppercase tracking-widest text-rose-600">// Modul Akun Admin</span>
    <h1 class="font-display text-4xl uppercase tracking-tight mt-1">AKUN &amp; KEAMANAN.</h1>
    <p class="text-sm text-zinc-600 mt-1">Ubah nama, email login, dan password akun admin Anda.</p>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 max-w-5xl">
    <!-- Form Ubah Nama & Email -->
    <form method="POST" action="{{ route('admin.profile.update') }}" class="pixel-card relative rounded-2xl bg-white p-7 space-y-4">
      @csrf
      @method('PUT')
      <h2 class="font-display text-2xl uppercase">GANTI NAMA &amp; EMAIL</h2>

      <div>
        <label class="block font-mono text-xs font-bold uppercase mb-1.5">Nama</label>
        <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full px-4 py-2.5 rounded-xl border-2 border-zinc-200 focus:border-rose-600 focus:outline-none text-sm" />
      </div>

      <div>
        <label class="block font-mono text-xs font-bold uppercase mb-1.5">Email Login</label>
        <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full px-4 py-2.5 rounded-xl border-2 border-zinc-200 focus:border-rose-600 focus:outline-none text-sm" />
      </div>

      <div>
        <label class="block font-mono text-xs font-bold uppercase mb-1.5">Konfirmasi Password Saat Ini</label>
        <input type="password" name="current_password" required class="w-full px-4 py-2.5 rounded-xl border-2 border-zinc-200 focus:border-rose-600 focus:outline-none text-sm" />
      </div>

      <button type="submit" class="px-6 py-3 rounded-xl bg-zinc-950 hover:bg-rose-600 text-white text-xs font-extrabold uppercase tracking-wider transition">
        Simpan Email &amp; Nama
      </button>
    </form>

    <!-- Form Ganti Password -->
    <form method="POST" action="{{ route('admin.profile.password') }}" class="pixel-card relative rounded-2xl bg-white p-7 space-y-4">
      @csrf
      @method('PUT')
      <h2 class="font-display text-2xl uppercase">GANTI PASSWORD</h2>

      <div>
        <label class="block font-mono text-xs font-bold uppercase mb-1.5">Password Saat Ini</label>
        <input type="password" name="current_password" required class="w-full px-4 py-2.5 rounded-xl border-2 border-zinc-200 focus:border-rose-600 focus:outline-none text-sm" />
      </div>

      <div>
        <label class="block font-mono text-xs font-bold uppercase mb-1.5">Password Baru (Min. 8 karakter)</label>
        <input type="password" name="password" required class="w-full px-4 py-2.5 rounded-xl border-2 border-zinc-200 focus:border-rose-600 focus:outline-none text-sm" />
      </div>

      <div>
        <label class="block font-mono text-xs font-bold uppercase mb-1.5">Ulangi Password Baru</label>
        <input type="password" name="password_confirmation" required class="w-full px-4 py-2.5 rounded-xl border-2 border-zinc-200 focus:border-rose-600 focus:outline-none text-sm" />
      </div>

      <button type="submit" class="px-6 py-3 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-extrabold uppercase tracking-wider shadow-[4px_4px_0_0_rgba(225,29,72,0.35)] transition">
        Update Password
      </button>
    </form>
  </div>
@endsection
