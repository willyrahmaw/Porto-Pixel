<?php

namespace App\Providers;

use App\Models\SiteSetting;
use App\Models\VisitorLog;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Throwable;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        require_once app_path('Support/helpers.php');
    }

    public function boot(): void
    {
        View::composer('*', function ($view) {
            try {
                $settings = Schema::hasTable('site_settings')
                    ? SiteSetting::current()
                    : new SiteSetting([
                        'hero_greeting' => 'Hey There!',
                        'hero_intro_prefix' => "I'm Willy, a",
                        'hero_typed_roles' => ['Web Developer', 'Full Stack Dev', 'ML Enthusiast'],
                        'hero_location' => 'Based in Indonesia',
                        'whatsapp_number' => '6281234567890',
                        'contact_email' => 'willyrahma@example.com',
                        'github_url' => 'https://github.com',
                        'instagram_url' => 'https://instagram.com',
                        'linkedin_url' => 'https://linkedin.com',
                        'footer_cta_title' => 'SIAP MEWUJUDKAN WEBSITE IMPIANMU?',
                        'copyright_text' => '© 2026 Willy Rahma Wijaya. All rights reserved.',
                    ]);
            } catch (Throwable) {
                $settings = new SiteSetting();
            }

            try {
                $visitorSummary = Schema::hasTable('visitor_logs')
                    ? VisitorLog::summary()
                    : ['today_unique' => 0, 'total_unique' => 0, 'total_hits' => 0];
            } catch (Throwable) {
                $visitorSummary = ['today_unique' => 0, 'total_unique' => 0, 'total_hits' => 0];
            }

            $view->with('siteSettings', $settings)
                ->with('visitorSummary', $visitorSummary);
        });
    }
}
