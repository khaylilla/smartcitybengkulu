<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\DimensiController;
use App\Http\Controllers\UserDimensiController;
use App\Http\Controllers\UserLayananController;
use App\Http\Controllers\Auth\LoginController; // Pastikan Controller ini ada
use App\Http\Controllers\SearchController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\TentangController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\BadanController;
use Illuminate\Support\Facades\Route;

// Halaman Beranda
Route::get('/', [HomeController::class, 'index'])->name('home');

// Halaman Utama Dimensi (Daftar 6 Pilar)
// Menggunakan controller frontend khusus (UserDimensiController)
Route::get('/dimensi', [UserDimensiController::class, 'index'])->name('dimensi');

// Halaman Detail Dimensi (Governance, Economy, dll)
// Menggunakan controller frontend (UserDimensiController) agar konten diambil dari DB
Route::get('/dimensi/{id}', [UserDimensiController::class, 'show'])->name('dimensi.detail');

// 5. Halaman Layanan Publik (frontend controller)
Route::get('/layanan', [UserLayananController::class, 'index'])->name('layanan');

// 6. Route Placeholder (Optional - Untuk Galeri & Berita jika file sudah siap)
use App\Http\Controllers\UserGaleriController;
use App\Http\Controllers\UserBeritaController;

Route::get('/galeri', [UserGaleriController::class, 'index'])->name('galeri');

Route::get('/berita', [UserBeritaController::class, 'index'])->name('berita');
// Redirect route for external berita links with view tracking
Route::get('/berita/redirect/{id}', [UserBeritaController::class, 'redirect'])->name('berita.redirect');

// Redirect route for layanan with view tracking
Route::get('/layanan/redirect/{id}', [LayananController::class, 'redirect'])->name('layanan.redirect');

// Simple search route
Route::get('/search', [SearchController::class, 'index'])->name('search');

// Rute untuk menampilkan halaman Login
Route::get('/login', function () {
    return view('admin.login'); // Sesuaikan dengan lokasi file blade kamu
})->name('login');

// Route Login
Route::post('/login-proses', [LoginController::class, 'login'])->name('login.post');

// Route Logout
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Route Dashboard (Halaman tujuan) — use controller for dynamic data
use App\Http\Controllers\Admin\DashboardController;
Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

Route::get('/admin/activity', [ActivityLogController::class, 'index'])->name('admin.activity');
// ======================
// FRONTEND (ABOUT)
// ======================
Route::get('/about', [AboutController::class, 'index'])->name('about');


// ======================
// ADMIN (MANAJEMEN TENTANG)
// ======================
Route::get('/admin/manajemen-tentang', [TentangController::class, 'admin'])
    ->name('admin.tentang');


// ======================
// SIMPAN DATA
// ======================
Route::post('/admin/tentang/save', [TentangController::class, 'save']);

// DELETE endpoints for individual relasi (admin)
Route::delete('/admin/tentang/misi/{id}', [TentangController::class, 'destroyMisi']);
Route::delete('/admin/tentang/nilai/{id}', [TentangController::class, 'destroyNilai']);
Route::delete('/admin/tentang/program/{id}', [TentangController::class, 'destroyProgram']);

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dimensi', [DimensiController::class, 'index'])->name('dimensi');
    Route::post('/dimensi/store', [DimensiController::class, 'store'])->name('dimensi.store');
    // Graceful redirect for accidental GET requests to the store endpoint
    Route::get('/dimensi/store', function () {
        return redirect()->route('admin.dimensi');
    });
    Route::delete('/dimensi/{id}', [DimensiController::class, 'destroy'])->name('dimensi.delete');
    // Admin routes for Layanan
    Route::get('/layanan', [LayananController::class, 'index'])->name('layanan');
    Route::post('/layanan/store', [LayananController::class, 'store'])->name('layanan.store');
    Route::delete('/layanan/{id}', [LayananController::class, 'destroy'])->name('layanan.delete');
    // Admin OPD management page
    Route::get('/opd', [BadanController::class, 'index'])->name('opd');
    Route::post('/opd/store', [BadanController::class, 'store'])->name('opd.store');
    Route::delete('/opd/{id}', [BadanController::class, 'destroy'])->name('opd.delete');
    // Admin Berita management page (pass total views)
    Route::get('/berita', [\App\Http\Controllers\BeritaController::class, 'adminIndex'])->name('berita');

    // Monitoring Sosmed page (separate blade)
    Route::get('/berita/monitoring-sosmed', function () {
        return view('admin.monitoringsosmed');
    })->name('berita.monitoring-sosmed');

    // Optional: manual refresh endpoint for admin
    Route::get('/refresh-trending', [\App\Http\Controllers\BeritaController::class, 'refreshTrending'])->name('berita.refresh');
    // Berita CRUD endpoints
    Route::get('/berita/list', [\App\Http\Controllers\BeritaController::class, 'index'])->name('berita.list');
    Route::post('/berita/store', [\App\Http\Controllers\BeritaController::class, 'store'])->name('berita.store');
    Route::post('/berita/{id}/update', [\App\Http\Controllers\BeritaController::class, 'update'])->name('berita.update');
    Route::delete('/berita/{id}', [\App\Http\Controllers\BeritaController::class, 'destroy'])->name('berita.delete');
    // Social monitoring (trending) endpoints
    Route::get('/berita/trending/list', [\App\Http\Controllers\SocialMonitorController::class, 'index'])->name('berita.trending.list');
    Route::post('/berita/trending/refresh', [\App\Http\Controllers\SocialMonitorController::class, 'refresh'])->name('berita.trending.refresh');
    Route::post('/berita/trending/live', [\App\Http\Controllers\SocialMonitorController::class, 'live'])->name('berita.trending.live');
    // Media source management (CRUD)
    Route::get('/berita/mediasources', [\App\Http\Controllers\MediaSourceController::class, 'index'])->name('berita.mediasources.list');
    Route::post('/berita/mediasources', [\App\Http\Controllers\MediaSourceController::class, 'store'])->name('berita.mediasources.store');
    Route::post('/berita/mediasources/{id}', [\App\Http\Controllers\MediaSourceController::class, 'update'])->name('berita.mediasources.update');
    Route::delete('/berita/mediasources/{id}', [\App\Http\Controllers\MediaSourceController::class, 'destroy'])->name('berita.mediasources.delete');

    Route::get('/galeri', function () {
        return view('admin.manajemengaleri'); // Sesuaikan dengan lokasi file blade kamu
    })->name('galeri');
    // Admin Chatbot management page — arahkan ke view manajemenchatbot
    Route::get('/chatbot', function () {
        return view('admin.manajemenchatbot');
    })->name('chatbot');
    // Admin User Activity Log page
    Route::get('/useractivitylog', function () {
        return view('admin.useractivitylog');
    })->name('useractivitylog');
    // Galeri CRUD endpoints
    Route::post('/galeri/store', [\App\Http\Controllers\GaleriController::class, 'store'])->name('galeri.store');
    Route::post('/galeri/{id}/update', [\App\Http\Controllers\GaleriController::class, 'update'])->name('galeri.update');
    Route::delete('/galeri/{id}', [\App\Http\Controllers\GaleriController::class, 'destroy'])->name('galeri.delete');
    Route::get('/galeri/list', [\App\Http\Controllers\GaleriController::class, 'index'])->name('galeri.list');
    Route::get('/galeri/live', [\App\Http\Controllers\GaleriController::class, 'live'])->name('galeri.live');
});

// Public routes for layanan (if needed) kept separate above — admin routes now defined inside admin group

// ----------------------
// Socialite (Google, Facebook) and Chat file-based routes
// ----------------------
use App\Http\Controllers\Auth\SocialAuthController;
use App\Http\Controllers\ChatController;

Route::get('/social-login', function () {
    return view('auth.social_login');
})->name('social.login');

Route::get('/auth/redirect/{provider}', [SocialAuthController::class, 'redirect'])->name('social.redirect');
Route::get('/auth/callback/{provider}', [SocialAuthController::class, 'callback'])->name('social.callback');

// Friendly provider routes required by frontend
Route::get('/auth/{provider}', [SocialAuthController::class, 'redirect'])->where('provider', 'google|facebook');
Route::get('/auth/{provider}/callback', [SocialAuthController::class, 'callback'])->where('provider', 'google|facebook');

// Return current authenticated user (used by frontend getUserId())
use Illuminate\Support\Facades\Auth as FacadesAuth;
Route::get('/api/user', function () {
    if (!FacadesAuth::check()) return response()->json(null);
    $u = FacadesAuth::user();
    return response()->json($u->only(['id', 'username', 'email']));
});

// Chatbot query route moved from routes/api.php to use web session middleware
Route::middleware('auth')->post('/chatbot/query', [ChatbotController::class, 'query']);

// Chat save endpoint (append only)
Route::middleware('auth')->post('/chat/save', [ChatController::class, 'save'])->name('chat.save');

Route::middleware('auth')->group(function () {
    Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');
    Route::post('/chat', [ChatController::class, 'send'])->name('chat.send');
    Route::get('/chat/history', [ChatController::class, 'history'])->name('chat.history');
});

// Temporary debug routes for Instagram RapidAPI calls
Route::get('/debug/instagram/{id}', [\App\Http\Controllers\SocialMonitorController::class, 'debugInstagram']);
Route::get('/debug/instagram-alt/{id}', [\App\Http\Controllers\SocialMonitorController::class, 'debugInstagramAlt']);