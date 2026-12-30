<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login Admin — Willy Rahma Wijaya</title>
  <link href="https://fonts.googleapis.com/css2?family=Anton&family=JetBrains+Mono:wght@500;700&family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet" />
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" />
</head>
<body class="bg-[#faf7f0] text-zinc-950 min-h-screen flex items-center justify-center p-5">
  <div class="pixel-card relative w-full max-w-md rounded-2xl bg-white p-8 sm:p-10">
    <div class="flex items-center gap-3 mb-6">
      <img src="{{ asset('assets/images/willy-pixel-cutout.png?v=2') }}" alt="Willy" class="pixel-art-img w-12 h-12 rounded-xl bg-rose-600 object-cover object-top" />
      <div>
        <h1 class="font-display text-3xl uppercase tracking-tight leading-none">ADMIN PORTAL</h1>
        <p class="font-mono text-[11px] text-rose-600 uppercase tracking-widest mt-1">Willy Rahma Wijaya</p>
      </div>
    </div>

    @if($errors->any())
      <div class="mb-5 p-3.5 rounded-xl bg-rose-600 text-white font-mono text-xs">
        {{ $errors->first() }}
      </div>
    @endif

    <form method="POST" action="{{ route('admin.login.post') }}" class="space-y-4">
      @csrf
      <div>
        <label class="block font-mono text-xs font-bold uppercase mb-1.5">Email</label>
        <input type="email" name="email" value="{{ old('email') }}" placeholder="email@domain.com" required autocomplete="email" class="w-full px-4 py-3 rounded-xl border-2 border-zinc-200 focus:border-rose-600 focus:outline-none text-sm" />
      </div>
      <div>
        <label class="block font-mono text-xs font-bold uppercase mb-1.5">Password</label>
        <input type="password" name="password" required class="w-full px-4 py-3 rounded-xl border-2 border-zinc-200 focus:border-rose-600 focus:outline-none text-sm" />
      </div>
      <label class="inline-flex items-center gap-2 text-xs text-zinc-600">
        <input type="checkbox" name="remember" class="rounded" />
        <span>Ingat saya</span>
      </label>
      <button type="submit" class="w-full py-3.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-extrabold uppercase tracking-wider shadow-[4px_4px_0_0_rgba(225,29,72,0.35)] transition">
        Masuk ke Portal
      </button>
    </form>

    <div class="mt-6 pt-5 border-t border-zinc-100 text-center">
      <a href="{{ route('home') }}" class="font-mono text-xs text-zinc-500 hover:text-rose-600">&larr; Kembali ke Portofolio</a>
    </div>
  </div>
</body>
</html>
