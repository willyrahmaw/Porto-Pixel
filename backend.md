# AGENTS.md — Panduan Migrasi Backend Laravel & Modularisasi Menu

Dokumen ini menjadi panduan utama bagi agent/developer untuk membangun backend **Laravel 13 (PHP 8.3+)** bagi portofolio **Willy Rahma Wijaya** dengan tetap menggunakan **100% tampilan frontend yang sudah dibuat**.

---

## 1. Prinsip & Aturan Wajib

1. **Frontend Tetap Memakai Desain yang Sudah Dibuat**
   - Pertahankan tampilan visual, tipografi (`Anton`, `Instrument Serif`, `Plus Jakarta Sans`, `JetBrains Mono`), Font Awesome 6, struktur markup, serta seluruh gaya **Neo-Pixel Editorial** di `assets/css/style.css` dan interaktivitas di `assets/js/main.js`.
   - **Dilarang menambahkan color gradient** di CSS maupun class Tailwind (`bg-gradient-*`, `from-*`, `via-*`, `to-*`). Gunakan warna solid dan `.pixel-bg-blend` / `.pixel-bg-blend-top` (alpha mask transparansi) seperti pada versi statis.
   - Pertahankan fitur interaktif inti di `assets/js/main.js`:
     - Kaca pembesar Pixel Art (`#loupe-lens`) pada potret Hero (`#portrait-stage`).
     - Animasi ketik `#hero-typed-role` pada headline Hero.
     - Light/Dark Theme toggle (`#theme-toggle` + `localStorage`).
     - Filter proyek & modal detail proyek (`#project-modal`).
     - Jam WIB live (`#footer-wib-clock`) dan spotlight cursor wordmark (`#footer-wordmark`).

2. **Setiap Menu Berdiri Sendiri (Publik & Admin)**
   - Setiap menu navigasi harus memiliki **route, controller, view Blade, dan modul data sendiri** agar tidak menumpuk dalam satu halaman/controller raksasa.
   - Di area **Admin Portal**, halaman **Dashboard** hanya berisi **ringkasan statistik** (total proyek, jumlah keahlian, jumlah layanan, jumlah klien/testimoni, dan pintasan cepat). Pengelolaan konten masing-masing menu dipisah ke menu/halaman CRUD tersendiri.

---

## 2. Inventaris Aset Frontend Saat Ini

File sumber yang harus dipindahkan ke direktori `public/` Laravel (atau di-bundle via Vite sambil mempertahankan class & rule yang sama):

- `index.html` — Referensi markup seluruh section (`#hero`, `#tentang`, `#proyek`, `#keahlian`, `#jasa`, `#cara-kerja`, `#klien`, `#kontak`, `#main-footer`).
- `assets/css/style.css` — Custom CSS (`.pixel-card`, `.pixel-card-dark`, `.pixel-bg-blend`, `.pixel-bg-blend-top`, `.editorial-serif-hero`, `.loupe-lens`, `.stack-card`, `.footer-wordmark-text`).
- `assets/js/main.js` — Script interaktif Vanilla JS.
- `assets/images/`:
  - Background pixel-art section:
    - `hero-bg-pixel.jpg` (Hero `#hero`)
    - `about-bg-pixel.jpg` (Tentang `#tentang`)
    - `project-bg-pixel.jpg` (Proyek `#proyek`)
    - `clouds-bg-pixel.jpg` (Keahlian `#keahlian`, Cara Kerja `#cara-kerja`, Kontak `#kontak`)
    - `tech-bg-pixel.jpg` (Layanan & Jasa `#jasa`)
    - `klien-bg-pixel.jpg` (Our Klien `#klien`)
    - `footer-bg-pixel.jpg` (Footer `#main-footer`)
  - Potret & karakter pixel:
    - `willy-real-cutout.png` & `willy-pixel-cutout.png` (Hero portrait + Pixel Loupe)
    - `willy-pixel-arms.png` (Peeking behind `#jasa` grid)
    - `willy-pixel-thumbs.png` (Header `#klien`)
    - `willy-pixel-peace.png` (Footer CTA `#main-footer`)

---

## 3. Arsitektur Route & Controller (Setiap Menu Berdiri Sendiri)

### A. Route Publik (Frontend Blade)
Pecah `index.html` menjadi master layout + partial navbar/footer + halaman Blade per menu:

- `resources/views/layouts/app.blade.php`
  - Memuat `<head>` (Google Fonts, Tailwind, Font Awesome, `style.css`), `@include('partials.navbar')`, `@yield('content')`, `@include('partials.footer')`, dan `main.js`.
  - Pastikan navbar (`#main-navbar`) tetap mendukung perilaku tampil di halaman selain Hero (pada route selain `/`, navbar langsung terlihat tanpa harus menunggu scroll melewati Hero).

| Menu | Route | Controller | View Blade |
| :--- | :--- | :--- | :--- |
| **Beranda / Hero** | `GET /` | `HomeController@index` | `pages/home.blade.php` |
| **Tentang** | `GET /tentang` | `AboutController@index` | `pages/tentang.blade.php` |
| **Proyek** | `GET /proyek` & `GET /proyek/{slug}` | `ProjectController@index`, `show` | `pages/proyek.blade.php` |
| **Keahlian** | `GET /keahlian` | `SkillController@index` | `pages/keahlian.blade.php` |
| **Jasa** | `GET /jasa` | `ServiceController@index` | `pages/jasa.blade.php` |
| **Cara Kerja** | `GET /cara-kerja` | `WorkflowController@index` | `pages/cara-kerja.blade.php` |
| **Klien** | `GET /klien` | `ClientController@index` | `pages/klien.blade.php` |
| **Kontak** | `GET /kontak` | `ContactController@index` | `pages/kontak.blade.php` |

> **Catatan**: Link pada Navbar & Footer diarahkan ke `route('home')`, `route('tentang')`, `route('proyek')`, `route('keahlian')`, `route('jasa')`, `route('cara-kerja')`, `route('klien')`, dan `route('kontak')` (bukan `#anchor` tunggal lagi), dengan active state (`text-rose-600`) berdasarkan `request()->routeIs(...)`.

### B. Route Admin Portal (`/admin`)
Gunakan autentikasi Laravel (Breeze / session auth bawaan). Setiap menu memiliki halaman & controller CRUD masing-masing:

- `GET /admin` -> `Admin\DashboardController@index` (**hanya ringkasan statistik & quick links**, bukan form semua menu).
- `GET/PUT /admin/hero-settings` -> `Admin\SettingController` (Hero copy, typed roles, WhatsApp, email, GitHub, Instagram, LinkedIn).
- `GET/PUT /admin/tentang` -> `Admin\AboutController` (Headline, 2 paragraf bio Full Stack & ML Enthusiast, metrik `24+`, `12K+`, `99%`).
- `Resource /admin/proyek` -> `Admin\ProjectController` (CRUD proyek, kategori `webapp|company|landing`, tech stack, URL demo & repo).
- `Resource /admin/keahlian` -> `Admin\SkillController` (CRUD teknologi & tools: nama, icon Font Awesome, warna ikon, urutan).
- `Resource /admin/jasa` -> `Admin\ServiceController` (CRUD 4 layanan utama, badge, deskripsi, tags).
- `Resource /admin/cara-kerja` -> `Admin\WorkflowController` (CRUD langkah `1 Klien, 1 Fokus`).
- `Resource /admin/klien` -> `Admin\ClientController` & `Admin\TestimonialController` (CRUD logo klien & testimoni).

---

## 4. Skema Database & Migration

Buat migration dan Eloquent Model terpisah per entitas:

1. **`site_settings`**: `id`, `hero_greeting`, `hero_intro_prefix`, `hero_typed_roles` (JSON), `hero_location`, `whatsapp_number`, `contact_email`, `github_url`, `instagram_url`, `linkedin_url`, `footer_cta_title`, `copyright_text`, `timestamps`.
2. **`about_profiles`**: `id`, `eyebrow`, `heading`, `bio_paragraph_1`, `bio_paragraph_2`, `projects_count`, `users_count`, `satisfaction_rate`, `timestamps`.
3. **`projects`**: `id`, `title`, `slug` (unique), `category` (`webapp`, `company`, `landing`), `badge_label`, `summary`, `description`, `tech_stack` (JSON), `demo_url`, `repo_url`, `accent_color`, `sort_order`, `is_published`, `timestamps`.
4. **`skills`**: `id`, `name`, `icon_class`, `icon_color`, `sort_order`, `is_active`, `timestamps`.
5. **`services`**: `id`, `step_number`, `badge`, `title`, `description`, `tags` (JSON), `icon_class`, `accent_color`, `sort_order`, `is_active`, `timestamps`.
6. **`workflow_steps`**: `id`, `step_number`, `eyebrow`, `title`, `description`, `tags` (JSON), `icon_class`, `is_highlighted` (boolean), `sort_order`, `timestamps`.
7. **`clients`**: `id`, `name`, `icon_class`, `sort_order`, `is_active`, `timestamps`.
8. **`testimonials`**: `id`, `client_name`, `role`, `company`, `quote`, `rating`, `sort_order`, `is_published`, `timestamps`.

Buat `DatabaseSeeder` yang mengisi seluruh tabel di atas dengan **data awal persis seperti konten yang saat ini ada di `index.html`** sehingga tampilan langsung lengkap setelah `php artisan migrate --seed`.

---

## 5. Checklist Implementasi & Verifikasi untuk Agent

1. Inisialisasi project Laravel terbaru (`composer create-project laravel/laravel`) atau integrasikan ke workspace target tanpa menghilangkan aset gambar di `public/assets/images/`.
2. Buat seluruh migration, model, factory/seeder, dan jalankan `php artisan migrate --seed`.
3. Pecah markup `index.html` menjadi `layouts/app.blade.php`, partials (`navbar`, `footer`), dan 8 view halaman mandiri per menu.
4. Pastikan `#main-navbar` terlihat langsung pada halaman non-Hero (`/tentang`, `/proyek`, `/keahlian`, `/jasa`, `/cara-kerja`, `/klien`, `/kontak`) dan tetap auto-reveal pada halaman `/` (Hero).
5. Pastikan seluruh route publik dan admin mengembalikan HTTP 200 (atau 302 auth redirect untuk `/admin`), Light Mode & Dark Mode berfungsi, serta tidak ada broken asset path (`404`) maupun error console JS.
