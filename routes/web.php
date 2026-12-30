<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\Admin\AboutController as AdminAboutController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BlockedIpController as AdminBlockedIpController;
use App\Http\Controllers\Admin\ClientController as AdminClientController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProfileController as AdminProfileController;
use App\Http\Controllers\Admin\ProjectController as AdminProjectController;
use App\Http\Controllers\Admin\SeoController as AdminSeoController;
use App\Http\Controllers\Admin\ServiceController as AdminServiceController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\Admin\SkillController as AdminSkillController;
use App\Http\Controllers\Admin\TestimonialController as AdminTestimonialController;
use App\Http\Controllers\Admin\VisitorController as AdminVisitorController;
use App\Http\Controllers\Admin\WorkflowController as AdminWorkflowController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SkillController;
use App\Http\Controllers\WorkflowController;
use App\Models\Project;
use Illuminate\Support\Facades\Route;

// Dynamic XML Sitemap for SEO
Route::get('/sitemap.xml', function () {
    $projects = Project::where('is_published', true)->orderBy('sort_order')->get();

    return response()
        ->view('sitemap', compact('projects'))
        ->header('Content-Type', 'application/xml');
})->name('sitemap');

// Language Switcher (ID <-> EN via Translation API + Cache)
Route::get('/lang/{locale}', function (string $locale) {
    if (in_array($locale, ['id', 'en'], true)) {
        session(['locale' => $locale]);
    }

    return redirect()->back(fallback: '/');
})->name('lang.switch');

// Public Standalone Menu Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/tentang', [AboutController::class, 'index'])->name('tentang');
Route::get('/proyek', [ProjectController::class, 'index'])->name('proyek');
Route::get('/proyek/{slug}', [ProjectController::class, 'show'])->name('proyek.show');
Route::get('/keahlian', [SkillController::class, 'index'])->name('keahlian');
Route::get('/jasa', [ServiceController::class, 'index'])->name('jasa');
Route::get('/cara-kerja', [WorkflowController::class, 'index'])->name('cara-kerja');
Route::get('/klien', [ClientController::class, 'index'])->name('klien');
Route::get('/kirim-testimoni', [ClientController::class, 'createTestimonial'])->name('testimoni.create.public');
Route::post('/kirim-testimoni', [ClientController::class, 'storeTestimonial'])
    ->middleware('throttle:1,1')
    ->name('testimoni.store.public');
Route::get('/kontak', [ContactController::class, 'index'])->name('kontak');

// Admin Auth Routes
Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1')
    ->name('admin.login.post');
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');

// Admin Modular Portal (Protected)
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/hero-settings', [AdminSettingController::class, 'edit'])->name('settings.edit');
    Route::put('/hero-settings', [AdminSettingController::class, 'update'])->name('settings.update');

    Route::get('/seo', [AdminSeoController::class, 'edit'])->name('seo.edit');
    Route::put('/seo', [AdminSeoController::class, 'update'])->name('seo.update');

    Route::get('/akun', [AdminProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/akun', [AdminProfileController::class, 'update'])->name('profile.update');
    Route::put('/akun/password', [AdminProfileController::class, 'updatePassword'])->name('profile.password');

    Route::get('/keamanan-ip', [AdminBlockedIpController::class, 'index'])->name('blocked-ips.index');
    Route::post('/keamanan-ip', [AdminBlockedIpController::class, 'store'])->name('blocked-ips.store');
    Route::delete('/keamanan-ip/{blockedIp}', [AdminBlockedIpController::class, 'destroy'])->name('blocked-ips.destroy');

    Route::get('/pengunjung', [AdminVisitorController::class, 'index'])->name('visitors.index');

    Route::get('/tentang', [AdminAboutController::class, 'edit'])->name('about.edit');
    Route::put('/tentang', [AdminAboutController::class, 'update'])->name('about.update');

    Route::resource('/proyek', AdminProjectController::class)->except(['show']);
    Route::delete('/proyek/{proyek}/gambar/{image}', [AdminProjectController::class, 'destroyImage'])->name('proyek.images.destroy');
    Route::resource('/keahlian', AdminSkillController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::resource('/jasa', AdminServiceController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::resource('/cara-kerja', AdminWorkflowController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::resource('/klien', AdminClientController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::resource('/testimoni', AdminTestimonialController::class)->only(['index', 'store', 'update', 'destroy']);
});
