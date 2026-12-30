<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  @php
    $defaultSeoTitle = $siteSettings->seo_title ?: 'Willy Rahma Wijaya — Full Stack Developer & ML Enthusiast';
    $defaultSeoDesc = $siteSettings->seo_description ?: 'Portofolio resmi Willy Rahma Wijaya — Full Stack Developer & Machine Learning Enthusiast asal Indonesia.';
    $defaultSeoKeywords = $siteSettings->seo_keywords ?: 'Willy Rahma Wijaya, Web Developer Indonesia, Full Stack Developer, Machine Learning Enthusiast, Jasa Pembuatan Website, Laravel Developer';
    $defaultOgImage = $siteSettings->seo_og_image ? asset('storage/' . $siteSettings->seo_og_image) : asset('assets/images/hero-bg-pixel.jpg');
  @endphp
  <title>@yield('title', $defaultSeoTitle)</title>
  <meta name="description" content="@yield('meta_description', $defaultSeoDesc)" />
  <meta name="keywords" content="@yield('meta_keywords', $defaultSeoKeywords)" />
  <meta name="author" content="Willy Rahma Wijaya" />
  <meta name="robots" content="{{ $siteSettings->seo_robots ?: 'index, follow' }}" />
  @if(!empty($siteSettings->seo_google_verification))
    <meta name="google-site-verification" content="{{ $siteSettings->seo_google_verification }}" />
  @endif
  <meta name="theme-color" content="#e11d48" />
  <link rel="canonical" href="{{ url()->current() }}" />

  <!-- Open Graph / Social Sharing -->
  <meta property="og:type" content="@yield('og_type', 'website')" />
  <meta property="og:locale" content="id_ID" />
  <meta property="og:site_name" content="Willy Rahma Wijaya" />
  <meta property="og:title" content="@yield('title', $defaultSeoTitle)" />
  <meta property="og:description" content="@yield('meta_description', $defaultSeoDesc)" />
  <meta property="og:url" content="{{ url()->current() }}" />
  <meta property="og:image" content="@yield('og_image', $defaultOgImage)" />

  <!-- Twitter Card -->
  <meta name="twitter:card" content="summary_large_image" />
  <meta name="twitter:title" content="@yield('title', $defaultSeoTitle)" />
  <meta name="twitter:description" content="@yield('meta_description', $defaultSeoDesc)" />
  <meta name="twitter:image" content="@yield('og_image', $defaultOgImage)" />

  @php
    $schemaData = [
      '@context' => 'https://schema.org',
      '@type' => 'Person',
      'name' => 'Willy Rahma Wijaya',
      'jobTitle' => 'Full Stack Developer & Machine Learning Enthusiast',
      'url' => url('/'),
      'image' => asset('assets/images/willy-real-cutout.png?v=2'),
      'email' => 'mailto:' . $siteSettings->contact_email,
      'sameAs' => array_values(array_filter([
        $siteSettings->github_url,
        $siteSettings->linkedin_url,
        $siteSettings->instagram_url,
      ])),
    ];
  @endphp
  <script type="application/ld+json">{!! json_encode($schemaData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>

  @if(!empty($siteSettings->seo_head_tags))
    {!! $siteSettings->seo_head_tags !!}
  @endif

  <!-- Google Fonts: Anton, Instrument Serif, Plus Jakarta Sans & JetBrains Mono -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Anton&family=Instrument+Serif:ital@0;1&family=JetBrains+Mono:wght@500;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />

  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      darkMode: 'class',
      theme: {
        extend: {
          fontFamily: {
            sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
            serif: ['"Instrument Serif"', 'Georgia', 'serif'],
            display: ['"Anton"', 'Impact', 'sans-serif'],
            mono: ['"JetBrains Mono"', 'monospace'],
          }
        }
      }
    };
  </script>

  <!-- Font Awesome 6 Free CDN -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />

  <!-- Custom Neo-Pixel Editorial Styles -->
  <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" />

  <!-- Preload Critical Hero Images for Instant First Paint -->
  <link rel="preload" as="image" href="{{ asset('assets/images/hero-bg-pixel.jpg') }}" fetchpriority="high" />
  <link rel="preload" as="image" href="{{ asset('assets/images/willy-pixel-cutout.png?v=2') }}" fetchpriority="high" />
  <link rel="preload" as="image" href="{{ asset('assets/images/willy-real-cutout.png?v=2') }}" />
</head>
<body class="font-sans bg-[#faf7f0] text-zinc-950 selection:bg-rose-600 selection:text-white overflow-x-hidden">

  <!-- FULL-SCREEN NEO-PIXEL EDITORIAL LOADING SCREEN -->
  <div
    id="page-loader"
    class="fixed inset-0 z-[200] bg-[#faf7f0] flex flex-col items-center justify-between py-10 sm:py-14 px-6 sm:px-12 transition-all duration-500 overflow-hidden"
    aria-hidden="true"
  >
    <!-- Subtle Dot Matrix -->
    <div class="absolute inset-0 bg-editorial-grid pointer-events-none opacity-60"></div>

    <!-- Top Status Bar -->
    <div class="relative z-10 w-full max-w-6xl flex items-center justify-between font-mono text-[11px] font-bold uppercase tracking-[0.22em] text-zinc-500">
      <span class="inline-flex items-center gap-2 text-rose-600">
        <span class="w-2 h-2 rounded-full bg-rose-600 animate-pulse"></span>
        <span>WILLY.DEV</span>
      </span>
      <span>// LOADING PORTFOLIO</span>
    </div>

    <!-- Center Stage: Large Hopping Pixel Willy + Monumental Name -->
    <div class="relative z-10 flex flex-col items-center text-center my-auto">
      <img
        src="{{ asset('assets/images/willy-pixel-cutout.png?v=2') }}"
        alt="Willy Pixel Loader"
        class="pixel-art-img w-40 h-40 sm:w-52 sm:h-52 object-contain object-bottom loader-pixel-hop mb-5 drop-shadow-[5px_5px_0_rgba(225,29,72,0.28)]"
      />
      <p class="font-display text-5xl sm:text-7xl lg:text-8xl uppercase tracking-tight text-zinc-950 leading-[0.9]">
        WILLY RAHMA <span class="text-rose-600">WIJAYA</span>
      </p>
      <p class="font-mono text-xs sm:text-sm font-bold uppercase tracking-[0.25em] text-zinc-500 mt-3">
        Full Stack Developer &bull; ML Enthusiast
      </p>
    </div>

    <!-- Bottom Full-Width Editorial Progress Bar -->
    <div class="relative z-10 w-full max-w-6xl">
      <div class="flex items-end justify-between mb-2.5 font-mono text-xs font-bold uppercase tracking-widest">
        <span class="text-zinc-500">Readying Pixels &amp; Assets</span>
        <span id="loader-percent" class="font-display text-3xl sm:text-4xl text-rose-600 leading-none">0%</span>
      </div>
      <div class="w-full h-3 rounded-full bg-zinc-200 overflow-hidden">
        <div id="loader-bar" class="h-full bg-rose-600 transition-all duration-150" style="width: 12%;"></div>
      </div>
    </div>
  </div>

  @include('partials.navbar')

  <main>
    @yield('content')
  </main>

  @include('partials.footer')

  <script src="{{ asset('assets/js/main.js') }}"></script>
  @stack('scripts')
</body>
</html>
