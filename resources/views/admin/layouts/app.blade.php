<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>@yield('title', 'Admin Portal') — Willy Rahma Wijaya</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Anton&family=JetBrains+Mono:wght@500;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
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
<body class="font-sans bg-[#faf7f0] text-zinc-950 min-h-screen flex">

  <!-- Modular Left Sidebar -->
  <aside class="w-64 bg-zinc-950 text-white shrink-0 hidden lg:flex flex-col justify-between p-6 border-r-2 border-zinc-800">
    <div>
      <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 mb-8">
        <img src="{{ asset('assets/images/willy-pixel-cutout.png?v=2') }}" alt="Willy" class="pixel-art-img w-10 h-10 rounded-lg bg-rose-600 object-cover object-top" />
        <div>
          <p class="font-display text-xl tracking-wide leading-none">WILLY CMS</p>
          <span class="font-mono text-[10px] text-rose-400 uppercase tracking-widest">Laravel 13 Portal</span>
        </div>
      </a>

      <nav class="space-y-1.5 text-xs font-bold uppercase tracking-wider">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('admin.dashboard') ? 'bg-rose-600 text-white' : 'text-zinc-400 hover:bg-white/5 hover:text-white' }} transition">
          <i class="fa-solid fa-gauge w-4"></i><span>Dashboard</span>
        </a>
        <a href="{{ route('admin.settings.edit') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('admin.settings.*') ? 'bg-rose-600 text-white' : 'text-zinc-400 hover:bg-white/5 hover:text-white' }} transition">
          <i class="fa-solid fa-sliders w-4"></i><span>Hero &amp; Kontak</span>
        </a>
        <a href="{{ route('admin.about.edit') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('admin.about.*') ? 'bg-rose-600 text-white' : 'text-zinc-400 hover:bg-white/5 hover:text-white' }} transition">
          <i class="fa-solid fa-user w-4"></i><span>Tentang Saya</span>
        </a>
        <a href="{{ route('admin.proyek.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('admin.proyek.*') ? 'bg-rose-600 text-white' : 'text-zinc-400 hover:bg-white/5 hover:text-white' }} transition">
          <i class="fa-solid fa-folder-open w-4"></i><span>Proyek</span>
        </a>
        <a href="{{ route('admin.keahlian.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('admin.keahlian.*') ? 'bg-rose-600 text-white' : 'text-zinc-400 hover:bg-white/5 hover:text-white' }} transition">
          <i class="fa-solid fa-microchip w-4"></i><span>Keahlian</span>
        </a>
        <a href="{{ route('admin.jasa.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('admin.jasa.*') ? 'bg-rose-600 text-white' : 'text-zinc-400 hover:bg-white/5 hover:text-white' }} transition">
          <i class="fa-solid fa-briefcase w-4"></i><span>Layanan &amp; Jasa</span>
        </a>
        <a href="{{ route('admin.cara-kerja.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('admin.cara-kerja.*') ? 'bg-rose-600 text-white' : 'text-zinc-400 hover:bg-white/5 hover:text-white' }} transition">
          <i class="fa-solid fa-list-check w-4"></i><span>Cara Kerja</span>
        </a>
        <a href="{{ route('admin.klien.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('admin.klien.*') ? 'bg-rose-600 text-white' : 'text-zinc-400 hover:bg-white/5 hover:text-white' }} transition">
          <i class="fa-solid fa-handshake w-4"></i><span>Klien</span>
        </a>
        <a href="{{ route('admin.testimoni.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('admin.testimoni.*') ? 'bg-rose-600 text-white' : 'text-zinc-400 hover:bg-white/5 hover:text-white' }} transition">
          <i class="fa-solid fa-quote-left w-4"></i><span>Testimoni</span>
        </a>
        <a href="{{ route('admin.seo.edit') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('admin.seo.*') ? 'bg-rose-600 text-white' : 'text-zinc-400 hover:bg-white/5 hover:text-white' }} transition">
          <i class="fa-solid fa-magnifying-glass-chart w-4"></i><span>SEO &amp; Meta</span>
        </a>
        <a href="{{ route('admin.profile.edit') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('admin.profile.*') ? 'bg-rose-600 text-white' : 'text-zinc-400 hover:bg-white/5 hover:text-white' }} transition">
          <i class="fa-solid fa-shield-halved w-4"></i><span>Akun &amp; Password</span>
        </a>
        <a href="{{ route('admin.blocked-ips.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('admin.blocked-ips.*') ? 'bg-rose-600 text-white' : 'text-zinc-400 hover:bg-white/5 hover:text-white' }} transition">
          <i class="fa-solid fa-ban w-4"></i><span>Keamanan IP</span>
        </a>
        <a href="{{ route('admin.visitors.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('admin.visitors.*') ? 'bg-rose-600 text-white' : 'text-zinc-400 hover:bg-white/5 hover:text-white' }} transition">
          <i class="fa-solid fa-chart-line w-4"></i><span>Pengunjung</span>
        </a>
      </nav>
    </div>

    <div class="space-y-2 pt-6 border-t border-white/10">
      <a href="{{ route('home') }}" target="_blank" class="flex items-center justify-center gap-2 w-full py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-xs font-bold uppercase tracking-wider transition">
        <i class="fa-solid fa-arrow-up-right-from-square"></i><span>Lihat Situs</span>
      </a>
      <form method="POST" action="{{ route('admin.logout') }}">
        @csrf
        <button type="submit" class="flex items-center justify-center gap-2 w-full py-2.5 rounded-xl bg-rose-600/20 hover:bg-rose-600 text-rose-300 hover:text-white text-xs font-bold uppercase tracking-wider transition">
          <i class="fa-solid fa-right-from-bracket"></i><span>Logout</span>
        </button>
      </form>
    </div>
  </aside>

  <!-- Main Content -->
  <div class="flex-1 min-w-0 p-5 sm:p-8 lg:p-10">
    <!-- Mobile Top Bar -->
    <div class="lg:hidden flex flex-wrap items-center justify-between gap-3 mb-6 pb-4 border-b border-zinc-200">
      <a href="{{ route('admin.dashboard') }}" class="font-display text-2xl uppercase">WILLY CMS</a>
      <div class="flex flex-wrap gap-2 text-xs font-bold">
        <a href="{{ route('admin.dashboard') }}" class="px-3 py-1.5 rounded-lg bg-zinc-950 text-white">Dashboard</a>
        <a href="{{ route('admin.proyek.index') }}" class="px-3 py-1.5 rounded-lg bg-white border border-zinc-300">Proyek</a>
        <a href="{{ route('admin.keahlian.index') }}" class="px-3 py-1.5 rounded-lg bg-white border border-zinc-300">Keahlian</a>
        <a href="{{ route('admin.jasa.index') }}" class="px-3 py-1.5 rounded-lg bg-white border border-zinc-300">Jasa</a>
        <a href="{{ route('home') }}" class="px-3 py-1.5 rounded-lg bg-rose-600 text-white">Situs</a>
      </div>
    </div>

    @if(session('status'))
      <div class="mb-6 px-5 py-3.5 rounded-xl bg-emerald-500 text-white font-mono text-xs font-bold shadow-[4px_4px_0_0_rgba(16,185,129,0.3)]">
        <i class="fa-solid fa-check mr-2"></i>{{ session('status') }}
      </div>
    @endif

    @if($errors->any())
      <div class="mb-6 px-5 py-3.5 rounded-xl bg-rose-600 text-white font-mono text-xs space-y-1">
        @foreach($errors->all() as $error)
          <p>&bull; {{ $error }}</p>
        @endforeach
      </div>
    @endif

    @yield('content')
  </div>
</body>
</html>
