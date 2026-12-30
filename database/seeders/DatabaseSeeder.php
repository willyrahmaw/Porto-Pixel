<?php

namespace Database\Seeders;

use App\Models\AboutProfile;
use App\Models\Client;
use App\Models\Project;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\Skill;
use App\Models\Testimonial;
use App\Models\User;
use App\Models\WorkflowStep;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@willy.dev'],
            [
                'name' => 'Willy Rahma Wijaya',
                'password' => Hash::make('password'),
            ]
        );

        SiteSetting::updateOrCreate(
            ['id' => 1],
            [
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
            ]
        );

        AboutProfile::updateOrCreate(
            ['id' => 1],
            [
                'eyebrow' => '02 // Tentang Saya',
                'heading' => 'FULL STACK DEVELOPER &',
                'heading_accent' => 'ML ENTHUSIAST.',
                'bio_paragraph_1' => 'Halo! Saya Willy Rahma Wijaya, seorang Full Stack Developer dan Machine Learning Enthusiast asal Indonesia. Saya merancang serta membangun produk digital secara menyeluruh — mulai dari antarmuka frontend yang interaktif dan responsif, arsitektur backend & API yang skalabel, hingga pengelolaan database yang efisien.',
                'bio_paragraph_2' => 'Di luar pengembangan web, saya aktif mengeksplorasi Machine Learning & AI — memadukan model prediksi, pemrosesan data, dan automasi cerdas langsung ke dalam aplikasi web modern agar setiap sistem tidak hanya tampil solid, tetapi juga mampu memberikan nilai analitik dan pengalaman pengguna yang lebih adaptif.',
                'projects_count' => '24+',
                'users_count' => '12K+',
                'satisfaction_rate' => '99%',
            ]
        );

        $projects = [
            [
                'title' => 'Sistem Informasi Kasir & Inventori',
                'slug' => 'sistem-informasi-kasir-inventori',
                'category' => 'webapp',
                'badge_label' => 'Featured • Web App',
                'summary' => 'Aplikasi web kasir dan manajemen stok real-time dengan laporan penjualan otomatis, multi-role user, serta antarmuka cepat untuk operasional harian.',
                'description' => 'Aplikasi web kasir (POS) dan manajemen stok real-time dengan laporan penjualan otomatis, manajemen hak akses multi-role, cetak struk thermal, serta antarmuka cepat untuk operasional harian UMKM hingga retail.',
                'tech_stack' => ['Laravel', 'Tailwind CSS', 'MySQL', 'JavaScript'],
                'demo_url' => '#kontak',
                'repo_url' => 'https://github.com',
                'accent_color' => 'rose',
                'sort_order' => 1,
            ],
            [
                'title' => 'Website Company Profile & Katalog',
                'slug' => 'website-company-profile-katalog',
                'category' => 'company',
                'badge_label' => 'Company Profile',
                'summary' => 'Platform profil perusahaan modern dengan katalog produk terstruktur, integrasi WhatsApp langsung, dan optimasi SEO agar mudah ditemukan di Google.',
                'description' => 'Platform profil perusahaan modern dengan katalog produk terstruktur, panel admin CMS untuk update konten mandiri, integrasi tombol WhatsApp langsung, serta optimasi SEO teknis.',
                'tech_stack' => ['HTML5', 'Tailwind CSS', 'PHP', 'MySQL'],
                'demo_url' => '#kontak',
                'repo_url' => 'https://github.com',
                'accent_color' => 'orange',
                'sort_order' => 2,
            ],
            [
                'title' => 'Dashboard Analytics & Monitoring',
                'slug' => 'dashboard-analytics-monitoring',
                'category' => 'webapp',
                'badge_label' => 'Web App • Dashboard',
                'summary' => 'Panel analitik interaktif untuk memantau metrik performa, grafik penjualan, dan aktivitas pengguna secara real-time dengan dukungan dark mode.',
                'description' => 'Panel analitik interaktif untuk memantau metrik performa, grafik penjualan, ekspor laporan, dan aktivitas pengguna secara real-time dengan dukungan light/dark mode.',
                'tech_stack' => ['React', 'Node.js', 'REST API', 'Tailwind CSS'],
                'demo_url' => '#kontak',
                'repo_url' => 'https://github.com',
                'accent_color' => 'cyan',
                'sort_order' => 3,
            ],
            [
                'title' => 'Interactive Product Landing Page',
                'slug' => 'interactive-product-landing-page',
                'category' => 'landing',
                'badge_label' => 'Landing Page',
                'summary' => 'Halaman promosi produk berkecepatan tinggi dengan animasi scroll halus, desain responsif mobile-first, dan struktur konversi yang terarah.',
                'description' => 'Halaman promosi produk berkecepatan tinggi dengan animasi scroll halus, desain responsif mobile-first, dan struktur copywriting & CTA yang dioptimalkan untuk konversi.',
                'tech_stack' => ['HTML5', 'CSS3', 'JavaScript', 'Tailwind CSS'],
                'demo_url' => '#kontak',
                'repo_url' => 'https://github.com',
                'accent_color' => 'emerald',
                'sort_order' => 4,
            ],
        ];

        foreach ($projects as $project) {
            Project::updateOrCreate(['slug' => $project['slug']], $project);
        }

        $skills = [
            ['name' => 'HTML5', 'icon_class' => 'fa-brands fa-html5', 'icon_color' => '#E34F26'],
            ['name' => 'CSS3', 'icon_class' => 'fa-brands fa-css3-alt', 'icon_color' => '#1572B6'],
            ['name' => 'Tailwind CSS', 'icon_class' => 'fa-solid fa-wind', 'icon_color' => '#06B6D4'],
            ['name' => 'JavaScript', 'icon_class' => 'fa-brands fa-js', 'icon_color' => '#E5B800'],
            ['name' => 'React', 'icon_class' => 'fa-brands fa-react', 'icon_color' => '#06B6D4'],
            ['name' => 'PHP', 'icon_class' => 'fa-brands fa-php', 'icon_color' => '#777BB4'],
            ['name' => 'Laravel', 'icon_class' => 'fa-brands fa-laravel', 'icon_color' => '#FF2D20'],
            ['name' => 'Node.js', 'icon_class' => 'fa-brands fa-node-js', 'icon_color' => '#339933'],
            ['name' => 'Python', 'icon_class' => 'fa-brands fa-python', 'icon_color' => '#3776AB'],
            ['name' => 'MySQL', 'icon_class' => 'fa-solid fa-database', 'icon_color' => '#00758F'],
            ['name' => 'REST API', 'icon_class' => 'fa-solid fa-plug', 'icon_color' => '#e11d48'],
            ['name' => 'Git', 'icon_class' => 'fa-brands fa-git-alt', 'icon_color' => '#F05032'],
            ['name' => 'GitHub', 'icon_class' => 'fa-brands fa-github', 'icon_color' => '#18181b'],
            ['name' => 'VS Code', 'icon_class' => 'fa-solid fa-code', 'icon_color' => '#007ACC'],
            ['name' => 'Docker', 'icon_class' => 'fa-brands fa-docker', 'icon_color' => '#2496ED'],
            ['name' => 'Figma', 'icon_class' => 'fa-brands fa-figma', 'icon_color' => '#F24E1E'],
            ['name' => 'npm', 'icon_class' => 'fa-brands fa-npm', 'icon_color' => '#CB3837'],
            ['name' => 'Linux', 'icon_class' => 'fa-brands fa-linux', 'icon_color' => '#27272a'],
        ];

        foreach ($skills as $index => $skill) {
            Skill::updateOrCreate(
                ['name' => $skill['name']],
                array_merge($skill, ['sort_order' => $index + 1, 'is_active' => true])
            );
        }

        $services = [
            [
                'step_number' => '01',
                'badge' => 'Build',
                'title' => 'Pembuatan Website Baru',
                'description' => 'Membangun website dari nol sesuai kebutuhan—mulai dari landing page, company profile, hingga aplikasi web custom yang modern, cepat, dan responsif di semua perangkat.',
                'tags' => ['Custom UI', 'SEO Ready', 'Responsive'],
                'icon_class' => 'fa-solid fa-laptop-code',
                'accent_color' => 'rose',
                'sort_order' => 1,
            ],
            [
                'step_number' => '02',
                'badge' => 'Care',
                'title' => 'Maintenance Website',
                'description' => 'Perawatan website secara berkala agar tetap aman, cepat, dan selalu online—termasuk update sistem, optimasi performa, backup data rutin, serta pembaruan konten.',
                'tags' => ['Backup Rutin', 'Speed Tuning', 'Monitoring'],
                'icon_class' => 'fa-solid fa-shield-halved',
                'accent_color' => 'orange',
                'sort_order' => 2,
            ],
            [
                'step_number' => '03',
                'badge' => 'Debug',
                'title' => 'Fix Bug Web',
                'description' => 'Menelusuri dan memperbaiki berbagai masalah pada website yang sudah ada—mulai dari tampilan berantakan di mobile, error JavaScript, hingga bug logika backend & database.',
                'tags' => ['UI/CSS Fix', 'JS Error', 'Backend Debug'],
                'icon_class' => 'fa-solid fa-bug-slash',
                'accent_color' => 'cyan',
                'sort_order' => 3,
            ],
            [
                'step_number' => '04',
                'badge' => 'Scale',
                'title' => 'Penambahan & Pengembangan Fitur',
                'description' => 'Mengembangkan website yang sudah berjalan dengan modul baru, integrasi API pihak ketiga, sistem laporan, atau peningkatan alur kerja sesuai pertumbuhan bisnismu.',
                'tags' => ['New Module', 'API Integration', 'Upgrade'],
                'icon_class' => 'fa-solid fa-layer-group',
                'accent_color' => 'emerald',
                'sort_order' => 4,
            ],
        ];

        foreach ($services as $service) {
            Service::updateOrCreate(['step_number' => $service['step_number']], $service);
        }

        $workflowSteps = [
            [
                'step_number' => '01',
                'eyebrow' => '// Langkah Pertama',
                'title' => 'Diskusi & Pemetaan Kebutuhan',
                'description' => 'Kita bahas kebutuhan website Anda secara menyeluruh dari awal—mulai dari tujuan bisnis, target pengguna, konsep visual, hingga prioritas fitur dan estimasi waktu yang jelas.',
                'tags' => ['Analisis Kebutuhan', 'Wireframe & Konsep', 'Timeline Transparan'],
                'icon_class' => 'fa-solid fa-comments',
                'is_highlighted' => false,
                'sort_order' => 1,
            ],
            [
                'step_number' => '02',
                'eyebrow' => '// Prinsip Utama',
                'title' => 'Eksekusi 1 Klien, 1 Fokus',
                'description' => 'Proyek Anda saya kerjakan penuh perhatian tanpa terpecah dengan proyek lain. Setiap progres disampaikan berkala agar hasilnya rapi, cepat, dan sesuai ekspektasi.',
                'tags' => ['100% Fokus', 'Update Berkala', 'Clean & Responsive Code'],
                'icon_class' => 'fa-solid fa-crosshairs',
                'is_highlighted' => true,
                'sort_order' => 2,
            ],
            [
                'step_number' => '03',
                'eyebrow' => '// Jangka Panjang',
                'title' => 'Launch & Pendampingan Penuh',
                'description' => 'Bukan sekadar membangun lalu pergi—setelah website online dengan performa optimal, saya tetap siap mendampingi kapan pun Anda butuh maintenance, fix bug, atau fitur baru.',
                'tags' => ['Siap Maintenance', 'Fast Bug Fix', 'Pengembangan Fitur'],
                'icon_class' => 'fa-solid fa-handshake-angle',
                'is_highlighted' => false,
                'sort_order' => 3,
            ],
        ];

        foreach ($workflowSteps as $step) {
            WorkflowStep::updateOrCreate(['step_number' => $step['step_number']], $step);
        }

        $clients = [
            ['name' => 'Kopi Nusantara', 'icon_class' => 'fa-solid fa-mug-hot'],
            ['name' => 'Artha Studio', 'icon_class' => 'fa-solid fa-compass-drafting'],
            ['name' => 'Bintang Medika', 'icon_class' => 'fa-solid fa-heart-pulse'],
            ['name' => 'TeknoLoka', 'icon_class' => 'fa-solid fa-microchip'],
            ['name' => 'Surya Logistik', 'icon_class' => 'fa-solid fa-truck-fast'],
        ];

        foreach ($clients as $index => $client) {
            Client::updateOrCreate(
                ['name' => $client['name']],
                array_merge($client, ['sort_order' => $index + 1, 'is_active' => true])
            );
        }

        $testimonials = [
            [
                'client_name' => 'Budi Santoso',
                'role' => 'Owner',
                'company' => 'Kopi Nusantara',
                'quote' => 'Komunikasinya enak dan fokus banget. Website kasir & katalog kami selesai tepat waktu, tampilannya rapi di HP maupun laptop.',
                'rating' => 5,
                'sort_order' => 1,
            ],
            [
                'client_name' => 'Sinta Maharani',
                'role' => 'Lead',
                'company' => 'Artha Studio',
                'quote' => 'Bug yang bikin pusing berhari-hari langsung ketemu dan beres. Setelah launch pun masih dibantu maintenance saat ada update.',
                'rating' => 5,
                'sort_order' => 2,
            ],
            [
                'client_name' => 'Dimas Pratama',
                'role' => 'Manager',
                'company' => 'TeknoLoka',
                'quote' => 'Penambahan fitur baru berjalan mulus tanpa mengganggu sistem yang sudah jalan. Benar-benar terasa prinsip 1 Klien 1 Fokus-nya.',
                'rating' => 5,
                'sort_order' => 3,
            ],
        ];

        foreach ($testimonials as $testimonial) {
            Testimonial::updateOrCreate(
                ['client_name' => $testimonial['client_name'], 'company' => $testimonial['company']],
                $testimonial
            );
        }
    }
}
