<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>@yield('code') — @yield('title') | Willy Rahma Wijaya</title>
  <meta name="robots" content="noindex, nofollow" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Anton&family=JetBrains+Mono:wght@500;700&family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet" />
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
            display: ['"Anton"', 'Impact', 'sans-serif'],
            mono: ['"JetBrains Mono"', 'monospace'],
          }
        }
      }
    };
  </script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
  <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" />
</head>
<body class="font-sans bg-[#faf7f0] text-zinc-950 selection:bg-rose-600 selection:text-white min-h-screen flex flex-col justify-between py-8 sm:py-12 px-6 sm:px-12 relative overflow-hidden">

  <!-- Architectural Dot Matrix -->
  <div class="absolute inset-0 bg-editorial-grid pointer-events-none opacity-65 z-0" aria-hidden="true"></div>

  <!-- Top Bar -->
  <header class="relative z-10 w-full max-w-6xl mx-auto flex items-center justify-between font-mono text-[11px] font-bold uppercase tracking-[0.22em] text-zinc-500">
    <a href="{{ url('/') }}" class="inline-flex items-center gap-2 text-rose-600 hover:text-zinc-950 transition">
      <span class="w-2 h-2 rounded-full bg-rose-600 animate-pulse"></span>
      <span>WILLY.DEV</span>
    </a>
    <span>// HTTP @yield('code')</span>
  </header>

  <!-- Full-Screen Center Error Stage -->
  <main class="relative z-10 w-full max-w-4xl mx-auto text-center my-auto py-10 flex flex-col items-center">
    <div class="relative inline-flex items-end justify-center mb-4">
      <span class="font-display text-[7.5rem] sm:text-[11rem] lg:text-[13rem] leading-[0.82] tracking-tight text-rose-600 select-none">
        @yield('code')
      </span>
      <img
        src="@yield('image', asset('assets/images/willy-pixel-error.png'))"
        alt="Willy Pixel Error"
        class="pixel-art-img w-40 h-40 sm:w-52 sm:h-52 lg:w-60 lg:h-60 object-contain object-bottom -ml-4 sm:-ml-6 drop-shadow-[5px_5px_0_rgba(9,9,11,0.18)]"
      />
    </div>

    <span class="font-mono text-xs font-bold uppercase tracking-[0.22em] text-rose-600 mb-3">
      // @yield('eyebrow', 'System Notice')
    </span>

    <h1 class="font-display text-4xl sm:text-5xl lg:text-6xl uppercase tracking-tight text-zinc-950 leading-[0.95] mb-4">
      @yield('title')
    </h1>

    <p class="text-sm sm:text-base text-zinc-600 max-w-lg leading-relaxed mb-8">
      @yield('message')
    </p>

    <div class="flex flex-wrap items-center justify-center gap-3">
      <a href="{{ url('/') }}" class="group inline-flex items-center gap-2.5 px-6 py-3.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-extrabold uppercase tracking-wider shadow-[4px_4px_0_0_rgba(225,29,72,0.35)] hover:-translate-y-0.5 transition">
        <i class="fa-solid fa-house"></i>
        <span>Kembali ke Beranda</span>
      </a>
      <button type="button" onclick="window.history.back()" class="inline-flex items-center gap-2 px-5 py-3.5 rounded-xl bg-white hover:bg-zinc-950 hover:text-white border-2 border-zinc-950/15 text-xs font-mono font-bold uppercase tracking-wider shadow-[4px_4px_0_0_rgba(9,9,11,0.12)] transition">
        <i class="fa-solid fa-arrow-left"></i>
        <span>Halaman Sebelumnya</span>
      </button>
    </div>
  </main>

  <!-- Bottom Strip -->
  <footer class="relative z-10 w-full max-w-6xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-2 font-mono text-[11px] text-zinc-500">
    <span>Willy Rahma Wijaya &bull; Portfolio</span>
    <span>1 Klien &bull; 1 Fokus</span>
  </footer>

</body>
</html>
