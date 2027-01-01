@extends('admin.layouts.app')

@section('title', 'Hero & Kontak Settings')

@section('content')
  <div class="mb-8">
    <span class="font-mono text-xs font-bold uppercase tracking-widest text-rose-600">// Modul Hero &amp; Kontak</span>
    <h1 class="font-display text-4xl uppercase tracking-tight mt-1">PENGATURAN HERO &amp; KONTAK.</h1>
  </div>

  <form method="POST" action="{{ route('admin.settings.update') }}" class="pixel-card relative rounded-2xl bg-white p-7 sm:p-9 max-w-4xl space-y-5">
    @csrf
    @method('PUT')

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
      <div>
        <label class="block font-mono text-xs font-bold uppercase mb-1.5">Hero Greeting</label>
        <input type="text" name="hero_greeting" value="{{ old('hero_greeting', $setting->hero_greeting) }}" required class="w-full px-4 py-2.5 rounded-xl border-2 border-zinc-200 focus:border-rose-600 focus:outline-none text-sm" />
      </div>
      <div>
        <label class="block font-mono text-xs font-bold uppercase mb-1.5">Hero Intro Prefix</label>
        <input type="text" name="hero_intro_prefix" value="{{ old('hero_intro_prefix', $setting->hero_intro_prefix) }}" required class="w-full px-4 py-2.5 rounded-xl border-2 border-zinc-200 focus:border-rose-600 focus:outline-none text-sm" />
      </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
      <div>
        <label class="block font-mono text-xs font-bold uppercase mb-1.5">Typed Roles (pisahkan koma)</label>
        <input type="text" name="hero_typed_roles" value="{{ old('hero_typed_roles', implode(', ', $setting->hero_typed_roles ?? [])) }}" required class="w-full px-4 py-2.5 rounded-xl border-2 border-zinc-200 focus:border-rose-600 focus:outline-none text-sm" />
      </div>
      <div>
        <label class="block font-mono text-xs font-bold uppercase mb-1.5">Hero Location</label>
        <input type="text" name="hero_location" value="{{ old('hero_location', $setting->hero_location) }}" required class="w-full px-4 py-2.5 rounded-xl border-2 border-zinc-200 focus:border-rose-600 focus:outline-none text-sm" />
      </div>
    </div>

    <div>
      <label class="block font-mono text-xs font-bold uppercase mb-1.5">Teks Marquee Banner (pisahkan koma)</label>
      <input type="text" name="marquee_items" value="{{ old('marquee_items', implode(', ', $setting->marquee_items ?? ['WILLY RAHMA WIJAYA', 'CREATIVE WEB DEVELOPER', 'FRONTEND ARCHITECTURE', 'INTERACTIVE UI / UX', 'HIGH PERFORMANCE WEB'])) }}" required class="w-full px-4 py-2.5 rounded-xl border-2 border-zinc-200 focus:border-rose-600 focus:outline-none text-sm" />
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
      <div>
        <label class="block font-mono text-xs font-bold uppercase mb-1.5">WhatsApp 1 (628...)</label>
        <input type="text" name="whatsapp_number" value="{{ old('whatsapp_number', $setting->whatsapp_number) }}" required class="w-full px-4 py-2.5 rounded-xl border-2 border-zinc-200 focus:border-rose-600 focus:outline-none text-sm" />
      </div>
      <div>
        <label class="block font-mono text-xs font-bold uppercase mb-1.5">WhatsApp 2 (628... Opsional)</label>
        <input type="text" name="whatsapp_number_2" value="{{ old('whatsapp_number_2', $setting->whatsapp_number_2) }}" placeholder="628..." class="w-full px-4 py-2.5 rounded-xl border-2 border-zinc-200 focus:border-rose-600 focus:outline-none text-sm" />
      </div>
      <div>
        <label class="block font-mono text-xs font-bold uppercase mb-1.5">Email Kontak</label>
        <input type="email" name="contact_email" value="{{ old('contact_email', $setting->contact_email) }}" required class="w-full px-4 py-2.5 rounded-xl border-2 border-zinc-200 focus:border-rose-600 focus:outline-none text-sm" />
      </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
      <div>
        <label class="block font-mono text-xs font-bold uppercase mb-1.5">GitHub URL</label>
        <input type="url" name="github_url" value="{{ old('github_url', $setting->github_url) }}" required class="w-full px-4 py-2.5 rounded-xl border-2 border-zinc-200 focus:border-rose-600 focus:outline-none text-sm" />
      </div>
      <div>
        <label class="block font-mono text-xs font-bold uppercase mb-1.5">Instagram URL</label>
        <input type="url" name="instagram_url" value="{{ old('instagram_url', $setting->instagram_url) }}" required class="w-full px-4 py-2.5 rounded-xl border-2 border-zinc-200 focus:border-rose-600 focus:outline-none text-sm" />
      </div>
      <div>
        <label class="block font-mono text-xs font-bold uppercase mb-1.5">LinkedIn URL</label>
        <input type="url" name="linkedin_url" value="{{ old('linkedin_url', $setting->linkedin_url) }}" required class="w-full px-4 py-2.5 rounded-xl border-2 border-zinc-200 focus:border-rose-600 focus:outline-none text-sm" />
      </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
      <div>
        <label class="block font-mono text-xs font-bold uppercase mb-1.5">Footer CTA Title</label>
        <input type="text" name="footer_cta_title" value="{{ old('footer_cta_title', $setting->footer_cta_title) }}" required class="w-full px-4 py-2.5 rounded-xl border-2 border-zinc-200 focus:border-rose-600 focus:outline-none text-sm" />
      </div>
      <div>
        <label class="block font-mono text-xs font-bold uppercase mb-1.5">Copyright Text</label>
        <input type="text" name="copyright_text" value="{{ old('copyright_text', $setting->copyright_text) }}" required class="w-full px-4 py-2.5 rounded-xl border-2 border-zinc-200 focus:border-rose-600 focus:outline-none text-sm" />
      </div>
    </div>

    <button type="submit" class="px-6 py-3 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-extrabold uppercase tracking-wider shadow-[4px_4px_0_0_rgba(225,29,72,0.35)] transition">
      Simpan Pengaturan
    </button>
  </form>
@endsection
