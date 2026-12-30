<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

class AutoTranslator
{
    private const BACKOFF_KEY = 'tr_api_backoff_v1';

    private const INSTANT_EN = [
        'Beranda' => 'Home',
        'Tentang' => 'About',
        'Proyek' => 'Projects',
        'Keahlian' => 'Skills',
        'Jasa' => 'Services',
        'Cara Kerja' => 'Workflow',
        'Klien' => 'Clients',
        'Kontak' => 'Contact',
        'Hubungi Saya' => 'Contact Me',
        'Lihat Karya Saya' => 'View My Work',
        'Mulai Konsultasi' => 'Start Consultation',
        'Mulai Konsultasi 1:1' => 'Start 1:1 Consultation',
        'Ke Atas' => 'Back to Top',
        'Semua' => 'All',
        'Detail Proyek' => 'Project Details',
        'Halaman Detail' => 'Detail Page',
        'Konsultasi' => 'Consult',
        'Kirim Testimoni' => 'Submit Testimonial',
        'Project Selesai' => 'Projects Completed',
        'User Terlayani' => 'Users Served',
        'Kepuasan Klien' => 'Client Satisfaction',
        'Chat Langsung 1:1' => 'Direct 1:1 Chat',
        'Kirim Brief Proyek' => 'Send Project Brief',
        '1 Klien • 1 Fokus' => '1 Client • 1 Focus',
        '03 // Portofolio Karya' => '03 // Selected Works',
        'PROYEK PILIHAN YANG' => 'SELECTED PROJECTS',
        'TELAH DIBANGUN.' => 'BUILT WITH CARE.',
        '04 // Keahlian & Tech Stack' => '04 // Skills & Tech Stack',
        'TEKNOLOGI & ALAT YANG' => 'TECH & TOOLS',
        'SAYA KUASAI.' => 'I MASTER.',
        '05 // Layanan & Jasa' => '05 // Services',
        'SOLUSI WEB YANG' => 'WEB SOLUTIONS',
        'SIAP MEMBANTU BISNISMU.' => 'FOR YOUR BUSINESS.',
        'CARA KERJA SAYA —' => 'HOW I WORK —',
        '3 LANGKAH JELAS.' => '3 CLEAR STEPS.',
        '07 // Our Klien' => '07 // Our Clients',
        'DIPERCAYA OLEH' => 'TRUSTED BY',
        'KLIEN & PARTNER.' => 'CLIENTS & PARTNERS.',
        'MARI DISKUSIKAN' => "LET'S DISCUSS",
        'PROYEK ANDA.' => 'YOUR PROJECT.',
        'SIAP MEWUJUDKAN WEBSITE IMPIANMU?' => 'READY TO BUILD YOUR DREAM WEBSITE?',
    ];

    public static function t(?string $text, ?string $targetLocale = null): string
    {
        $text = (string) $text;
        $locale = $targetLocale ?: app()->getLocale();

        if (trim($text) === '' || $locale === 'id') {
            return $text;
        }

        if ($locale === 'en' && isset(self::INSTANT_EN[$text])) {
            return self::INSTANT_EN[$text];
        }

        $cacheKey = 'tr_' . $locale . '_' . md5($text);
        $cached = Cache::get($cacheKey);
        if (is_string($cached) && $cached !== '') {
            return $cached;
        }

        if (Cache::has(self::BACKOFF_KEY)) {
            return $text;
        }

        $translated = self::viaDeepL($text, $locale)
            ?? self::viaGoogleFree($text, $locale)
            ?? self::viaMyMemory($text, $locale);

        if (is_string($translated) && trim($translated) !== '') {
            Cache::forever($cacheKey, $translated);

            return $translated;
        }

        // Prevent repeated slow timeouts for 2 minutes if API is unreachable
        Cache::put(self::BACKOFF_KEY, true, 120);

        return $text;
    }

    public static function html(?string $html, ?string $targetLocale = null): string
    {
        $clean = HtmlSanitizer::cleanAbout($html);
        $locale = $targetLocale ?: app()->getLocale();

        if (trim($clean) === '' || $locale === 'id') {
            return $clean;
        }

        return self::t($clean, $locale);
    }

    private static function viaDeepL(string $text, string $locale): ?string
    {
        $apiKey = config('services.deepl.key') ?: env('DEEPL_API_KEY');
        if (! $apiKey) {
            return null;
        }

        try {
            $endpoint = str_ends_with($apiKey, ':fx')
                ? 'https://api-free.deepl.com/v2/translate'
                : 'https://api.deepl.com/v2/translate';

            $response = Http::timeout(2)
                ->withHeaders(['Authorization' => 'DeepL-Auth-Key ' . $apiKey])
                ->post($endpoint, [
                    'text' => [$text],
                    'source_lang' => 'ID',
                    'target_lang' => strtoupper($locale),
                    'tag_handling' => 'html',
                ]);

            if ($response->successful()) {
                return $response->json('translations.0.text');
            }
        } catch (Throwable) {
            // Fall through to next provider
        }

        return null;
    }

    private static function viaGoogleFree(string $text, string $locale): ?string
    {
        try {
            $response = Http::timeout(2)
                ->withHeaders(['User-Agent' => 'Mozilla/5.0'])
                ->get('https://translate.googleapis.com/translate_a/single', [
                    'client' => 'gtx',
                    'sl' => 'id',
                    'tl' => $locale,
                    'dt' => 't',
                    'q' => $text,
                ]);

            if ($response->successful()) {
                $segments = $response->json('0');
                if (is_array($segments)) {
                    $out = '';
                    foreach ($segments as $seg) {
                        if (isset($seg[0])) {
                            $out .= $seg[0];
                        }
                    }

                    return $out !== '' ? $out : null;
                }
            }
        } catch (Throwable) {
            // Fall through to next provider
        }

        return null;
    }

    private static function viaMyMemory(string $text, string $locale): ?string
    {
        try {
            $response = Http::timeout(2)->get('https://api.mymemory.translated.net/get', [
                'q' => $text,
                'langpair' => 'id|' . $locale,
            ]);

            if ($response->successful()) {
                $translated = $response->json('responseData.translatedText');
                if (is_string($translated) && $translated !== '' && ! str_contains(strtoupper($translated), 'MYMEMORY WARNING')) {
                    return $translated;
                }
            }
        } catch (Throwable) {
            // Graceful fallback
        }

        return null;
    }
}
