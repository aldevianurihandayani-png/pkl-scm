<?php

use App\Models\CompanyProfile;
use App\Models\Service;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\RegistrationController;
use App\Http\Controllers\Admin\AdminManagementController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\CompanyProfileController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\AdminNotificationController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\BusinessUnitController;
use App\Http\Controllers\TestimonialController;
use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\ServiceRequestController;



// ==========================================
// WEBSITE PUBLIK SCM
// ==========================================

// Halaman Beranda
Route::get('/', function () {
    $businessUnits = \App\Models\BusinessUnit::where('is_active', true)
        ->orderBy('sort_order', 'asc')
        ->get();

    $testimonials = \App\Models\Testimonial::where('is_active', true)
        ->orderBy('sort_order', 'asc')
        ->get();

    // Mengambil maksimal 3 layanan unggulan untuk Beranda
    $services = Service::with('media')
        ->where('is_active', true)
        ->where('is_featured', true)
        ->orderBy('sort_order', 'asc')
        ->take(3)
        ->get();

    // Mengambil layanan aktif yang ditampilkan di Footer
    $footerServices = Service::where('is_active', true)
        ->where('show_in_footer', true)
        ->orderBy('sort_order', 'asc')
        ->get();

    return view('beranda', compact(
        'businessUnits',
        'testimonials',
        'services',
        'footerServices'
    ));
})->name('beranda');


Route::get('/layanan', function () {
    $services = Service::with(['media', 'scopes'])
        ->where('is_active', true)
        ->orderBy('sort_order', 'asc')
        ->get();

    $footerServices = Service::where('is_active', true)
        ->where('show_in_footer', true)
        ->orderBy('sort_order', 'asc')
        ->get();

    return view('layanan', compact('services', 'footerServices'));
})->name('services.public');


// Halaman Portofolio
Route::get('/portofolio', function () {
    $portfolios = \App\Models\Portfolio::where('is_active', true)
        ->latest()
        ->get();

    return view('portofolio', compact('portfolios'));
})->name('portofolio');


// Halaman Tentang Kami
Route::get('/tentang-kami', function () {
    $companyProfile = CompanyProfile::first();

    return view('tentang', compact('companyProfile'));
})->name('tentang');


// Menyimpan pesan konsultasi dari halaman publik
Route::post('/konsultasi', [ContactMessageController::class, 'store'])
    ->name('contact-messages.store');



// ==========================================
// HALAMAN UTAMA SISTEM SCM
// ==========================================

Route::get('/sistem', function () {
    return view('sistem');
})->name('sistem');


// ==========================================
// REGISTRASI AKUN INTERNAL SCM
// ==========================================

Route::get('/register', [RegistrationController::class, 'showRegister'])
    ->name('register');

Route::post('/register', [RegistrationController::class, 'register'])
    ->name('register.submit');


// ==========================================
// ADMIN PANEL SCM
// ==========================================

Route::prefix('admin')->name('admin.')->group(function () {

    // Halaman login
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    // Proses login
    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.submit');

    // Halaman yang membutuhkan login
    Route::middleware('auth')->group(function () {

        // Dashboard Super Admin
        Route::get('/dashboard', function () {
            if (!auth()->user()->isSuperAdmin()) {
                abort(403, 'Kamu tidak memiliki akses ke halaman ini.');
            }

            return view('admin.dashboard');
        })->name('dashboard');

        // Dashboard Admin
        Route::get('/dashboard-admin', function (AdminDashboardController $controller) {
            if (!auth()->user()->isAdmin()) {
                abort(403, 'Kamu tidak memiliki akses ke halaman ini.');
            }

            return $controller->index();
        })->name('dashboard-admin');


        // ==========================================
        // MANAJEMEN LAYANAN
        // ==========================================

        // Route Layanan Super Admin
        Route::resource('/layanan', ServiceController::class)
            ->except(['show'])
            ->names('services');

        // Route Layanan Admin
        Route::resource('/layanan-admin', ServiceController::class)
            ->except(['show'])
            ->names('services-admin');


        // ==========================================
        // PROFIL PERUSAHAAN
        // ==========================================

        Route::get('/profil-perusahaan', [CompanyProfileController::class, 'edit'])
            ->name('company-profile.edit');

        Route::put('/profil-perusahaan', [CompanyProfileController::class, 'update'])
            ->name('company-profile.update');


        // ==========================================
        // MANAJEMEN PORTOFOLIO
        // ==========================================

        // Route Portofolio Super Admin
        Route::resource('/portofolio', PortfolioController::class)
            ->except(['show'])
            ->names('portfolios')
            ->parameters(['portofolio' => 'portfolio']);

        // Route Portofolio Admin
        Route::resource('/portofolio-admin', PortfolioController::class)
            ->except(['show'])
            ->names('portfolios-admin')
            ->parameters(['portofolio-admin' => 'portfolio']);


        // ==========================================
        // MANAJEMEN KLIEN / UNIT BISNIS
        // ==========================================

        Route::resource('/unit-bisnis', BusinessUnitController::class)
            ->except(['show'])
            ->names('business-units')
            ->parameters(['unit-bisnis' => 'businessUnit']);


        // ==========================================
        // MANAJEMEN TESTIMONI
        // ==========================================

        Route::resource('/testimoni', TestimonialController::class)
            ->except(['show'])
            ->names('testimonials')
            ->parameters(['testimoni' => 'testimonial']);


        // ==========================================
        // MANAJEMEN PESAN MASUK
        // ==========================================

        Route::get('/pesan-masuk', [ContactMessageController::class, 'index'])
            ->name('contact-messages.index');

        Route::get('/pesan-masuk/{contactMessage}', [ContactMessageController::class, 'show'])
            ->name('contact-messages.show');

        Route::patch('/pesan-masuk/{contactMessage}/status', [ContactMessageController::class, 'updateStatus'])
            ->name('contact-messages.update-status');

        Route::delete('/pesan-masuk/{contactMessage}', [ContactMessageController::class, 'destroy'])
            ->name('contact-messages.destroy');


        // ==========================================
        // MANAJEMEN PERMINTAAN LAYANAN
        // ==========================================

        Route::get('/permintaan-layanan', [ServiceRequestController::class, 'index'])
            ->name('service-requests.index');

        Route::post('/permintaan-layanan/{contactMessage}', [ServiceRequestController::class, 'store'])
            ->name('service-requests.store');

        Route::get('/permintaan-layanan/{serviceRequest}', [ServiceRequestController::class, 'show'])
            ->name('service-requests.show');

        Route::put('/permintaan-layanan/{serviceRequest}', [ServiceRequestController::class, 'update'])
            ->name('service-requests.update');

        Route::delete('/permintaan-layanan/{serviceRequest}', [ServiceRequestController::class, 'destroy'])
            ->name('service-requests.destroy');


        // ==========================================
        // PENGATURAN ADMIN
        // ==========================================

        Route::get('/pengaturan', [SettingController::class, 'index'])
            ->name('settings.index');

        Route::put('/pengaturan/profil', [SettingController::class, 'updateProfile'])
            ->name('settings.update-profile');

        Route::put('/pengaturan/password', [SettingController::class, 'updatePassword'])
            ->name('settings.update-password');

        Route::put('/pengaturan/notifikasi', [SettingController::class, 'updateNotifications'])
            ->name('settings.update-notifications');


        // ==========================================
        // NOTIFIKASI ADMIN
        // ==========================================

        Route::get('/notifikasi', [AdminNotificationController::class, 'index'])
            ->name('notifications.index');

        Route::get('/notifikasi/{notification}/baca', [AdminNotificationController::class, 'read'])
            ->name('notifications.read');

        Route::patch('/notifikasi/baca-semua', [AdminNotificationController::class, 'readAll'])
            ->name('notifications.read-all');


        // ==========================================
        // MANAJEMEN ADMIN
        // ==========================================

        Route::get('/manajemen-admin', [AdminManagementController::class, 'index'])
            ->name('admin.index');

        Route::get('/manajemen-admin/tambah', [AdminManagementController::class, 'create'])
            ->name('admin.create');

        Route::post('/manajemen-admin', [AdminManagementController::class, 'store'])
            ->name('admin.store');

        Route::get('/manajemen-admin/{id}/edit', [AdminManagementController::class, 'edit'])
            ->name('admin.edit');

        Route::put('/manajemen-admin/{id}', [AdminManagementController::class, 'update'])
            ->name('admin.update');

        Route::delete('/manajemen-admin/{id}', [AdminManagementController::class, 'destroy'])
            ->name('admin.destroy');

        Route::post('/manajemen-admin/{id}/approve', [AdminManagementController::class, 'approve'])
            ->name('admin.approve');

        Route::post('/manajemen-admin/{id}/reject', [AdminManagementController::class, 'reject'])
            ->name('admin.reject');


        // ==========================================
        // LOGOUT
        // ==========================================

        Route::post('/logout', [AuthController::class, 'logout'])
            ->name('logout');

    });

});
