<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $fillable = [
        'hero_greeting',
        'hero_intro_prefix',
        'hero_typed_roles',
        'hero_location',
        'marquee_items',
        'whatsapp_number',
        'whatsapp_number_2',
        'contact_email',
        'github_url',
        'instagram_url',
        'linkedin_url',
        'footer_cta_title',
        'copyright_text',
        'seo_title',
        'seo_description',
        'seo_keywords',
        'seo_og_image',
        'seo_robots',
        'seo_google_verification',
        'seo_head_tags',
    ];

    protected function casts(): array
    {
        return [
            'hero_typed_roles' => 'array',
            'marquee_items' => 'array',
        ];
    }

    public static function current(): self
    {
        return static::first() ?? new static([
            'hero_greeting' => 'Hey There!',
            'hero_intro_prefix' => "I'm Willy, a",
            'hero_typed_roles' => ['Web Developer', 'Full Stack Dev', 'ML Enthusiast'],
            'hero_location' => 'Based in Indonesia',
            'marquee_items' => ['WILLY RAHMA WIJAYA', 'CREATIVE WEB DEVELOPER', 'FRONTEND ARCHITECTURE', 'INTERACTIVE UI / UX', 'HIGH PERFORMANCE WEB'],
            'whatsapp_number' => '6281234567890',
            'contact_email' => 'willyrahma@example.com',
            'github_url' => 'https://github.com',
            'instagram_url' => 'https://instagram.com',
            'linkedin_url' => 'https://linkedin.com',
            'footer_cta_title' => 'SIAP MEWUJUDKAN WEBSITE IMPIANMU?',
            'copyright_text' => '© 2026 Willy Rahma Wijaya. All rights reserved.',
            'seo_title' => 'Willy Rahma Wijaya — Full Stack Developer & ML Enthusiast',
            'seo_description' => 'Portofolio resmi Willy Rahma Wijaya — Full Stack Developer & Machine Learning Enthusiast asal Indonesia. Jasa pembuatan website, maintenance, fix bug, dan pengembangan fitur dengan prinsip 1 Klien, 1 Fokus.',
            'seo_keywords' => 'Willy Rahma Wijaya, Web Developer Indonesia, Full Stack Developer, Machine Learning Enthusiast, Jasa Pembuatan Website, Laravel Developer',
            'seo_robots' => 'index, follow',
        ]);
    }
}
