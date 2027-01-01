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
  <link rel="stylesheet" href="{{ asset('assets/css/style.css?v=2') }}" />

  <!-- Preload Critical Hero Images for Instant First Paint -->
  <link rel="preload" as="image" href="{{ asset('assets/images/hero-bg-pixel.jpg') }}" fetchpriority="high" />
  <link rel="preload" as="image" href="{{ asset('assets/images/willy-pixel-cutout.png?v=2') }}" fetchpriority="high" />
  <link rel="preload" as="image" href="{{ asset('assets/images/willy-real-cutout.png?v=2') }}" />
</head>
<body class="font-sans bg-[#faf7f0] text-zinc-950 selection:bg-rose-600 selection:text-white overflow-x-hidden">

  <!-- TOP PIXEL SCROLL PROGRESS BAR -->
  <div id="scroll-progress" class="fixed top-0 left-0 z-[150] h-[3px] w-0 bg-rose-600 pointer-events-none transition-[width] duration-75" aria-hidden="true"></div>

  <!-- SKELETON LOADING SCREEN (HERO-SHAPED, SOLID SHIMMER WITHOUT GRADIENTS) -->
  <div
    id="page-loader"
    class="fixed inset-0 z-[200] bg-[#faf7f0] flex flex-col items-center justify-between pt-8 sm:pt-12 px-5 transition-opacity duration-300 overflow-hidden"
    aria-hidden="true"
  >
    <!-- Top Skeleton Headline + CTA Pills -->
    <div class="w-full max-w-3xl mx-auto flex flex-col items-center animate-pulse">
      <div class="h-10 sm:h-12 w-48 sm:w-64 rounded-xl bg-zinc-200 mb-3"></div>
      <div class="h-11 sm:h-14 w-72 sm:w-[28rem] rounded-xl bg-zinc-200/90 mb-3"></div>
      <div class="h-10 sm:h-12 w-56 sm:w-72 rounded-xl bg-zinc-200 mb-6"></div>

      <div class="flex items-center justify-center gap-2.5">
        <div class="h-11 w-40 rounded-full bg-rose-600/25"></div>
        <div class="h-11 w-11 rounded-full bg-rose-600/25"></div>
        <div class="hidden sm:block h-5 w-[1px] bg-zinc-200 mx-0.5"></div>
        <div class="h-11 w-11 rounded-full bg-zinc-200"></div>
        <div class="h-11 w-11 rounded-full bg-zinc-200"></div>
        <div class="h-11 w-11 rounded-full bg-zinc-200"></div>
      </div>
    </div>

    <!-- Flanking Tech Stack Skeletons -->
    <div class="hidden md:flex w-full max-w-7xl mx-auto justify-between px-6 lg:px-12 my-auto animate-pulse">
      <div class="space-y-2.5">
        <div class="flex gap-3">
          <div class="w-8 h-8 rounded-lg bg-zinc-200"></div>
          <div class="w-8 h-8 rounded-lg bg-zinc-200"></div>
          <div class="w-8 h-8 rounded-lg bg-zinc-200"></div>
          <div class="w-8 h-8 rounded-lg bg-zinc-200"></div>
        </div>
        <div class="h-2.5 w-24 rounded bg-zinc-200"></div>
      </div>
      <div class="space-y-2.5 flex flex-col items-end">
        <div class="flex gap-3">
          <div class="w-8 h-8 rounded-lg bg-zinc-200"></div>
          <div class="w-8 h-8 rounded-lg bg-zinc-200"></div>
          <div class="w-8 h-8 rounded-lg bg-zinc-200"></div>
          <div class="w-8 h-8 rounded-lg bg-zinc-200"></div>
        </div>
        <div class="h-2.5 w-24 rounded bg-zinc-200"></div>
      </div>
    </div>

    <!-- Bottom-Center Portrait Silhouette Skeleton -->
    <div class="w-full flex justify-center items-end animate-pulse">
      <div class="w-[78vw] max-w-[360px] sm:max-w-[440px] lg:max-w-[520px] h-[38vh] sm:h-[44vh] rounded-t-[4rem] bg-zinc-200/80"></div>
    </div>
  </div>

  @include('partials.navbar')

  <main>
    @yield('content')
  </main>

  @include('partials.footer')

  <script src="{{ asset('assets/js/main.js') }}"></script>
  <script>
    (function () {
      const bar = document.getElementById('scroll-progress');
      if (!bar) return;
      let ticking = false;
      function updateBar() {
        const doc = document.documentElement;
        const max = doc.scrollHeight - doc.clientHeight;
        const pct = max > 0 ? Math.min(100, Math.max(0, (window.scrollY / max) * 100)) : 0;
        bar.style.width = pct.toFixed(2) + '%';
        ticking = false;
      }
      window.addEventListener('scroll', () => {
        if (!ticking) {
          ticking = true;
          requestAnimationFrame(updateBar);
        }
      }, { passive: true });
      updateBar();
    })();
  </script>
  @stack('scripts')
</body>
</html>
