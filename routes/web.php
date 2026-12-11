<?php

use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MedicineController as AdminMedicineController;
use App\Http\Controllers\Admin\StaffController;
use App\Http\Controllers\Api\StaffApiController;
use App\Http\Controllers\Apoteker\ConsultationController as ApotekerConsultationController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ConsultationController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MedicineController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// =========================================================================
// 1. Publik & Pasien
// =========================================================================
Route::get('/', [HomeController::class, 'index'])->name('home');

// Domain Obat (Agdita)
Route::get('/obat', [MedicineController::class, 'index'])->name('medicines.index');
Route::get('/obat/{slug}', [MedicineController::class, 'show'])->name('medicines.show');

// Domain Konsultasi Online — Request-Response + Gateway Screening (Deniar)
Route::get('/konsultasi', [ConsultationController::class, 'create'])->name('consultations.create');
Route::get('/konsultasi/riwayat', [ConsultationController::class, 'index'])->name('consultations.index');
Route::get('/konsultasi/{code}', [ConsultationController::class, 'show'])->name('consultations.show');

// Domain Artikel Kesehatan (Ryan)
Route::get('/artikel', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/artikel/{slug}', [ArticleController::class, 'show'])->name('articles.show');

// =========================================================================
// 2. Autentikasi (Deniar)
// =========================================================================
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// =========================================================================
// 3. Panel Apoteker (Deniar) — Terbuka sementara di branch hardcoded-ui-w-route
//    Nanti tambahkan ->middleware(['auth', 'role:apoteker']) saat integrasi DB
// =========================================================================
Route::prefix('apoteker')->name('apoteker.')->group(function () {
    Route::get('/konsultasi', [ApotekerConsultationController::class, 'index'])->name('consultations.index');
    Route::get('/konsultasi/{code}', [ApotekerConsultationController::class, 'show'])->name('consultations.show');
});

// =========================================================================
// 4. Panel Admin & Profil (Deniar, Hanief, Agdita, Ryan)
//    Nanti tambahkan ->middleware(['auth', 'role:admin']) saat integrasi DB
// =========================================================================
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/obat', [AdminMedicineController::class, 'index'])->name('medicines.index');
    Route::middleware(['auth', 'role:admin'])->prefix('staf')->name('staff.')->group(function () {
        Route::get('/', [StaffController::class, 'index'])->name('index');
        Route::get('/tambah', [StaffController::class, 'create'])->name('create');
        Route::post('/', [StaffController::class, 'store'])->name('store');
        Route::get('/{staff}/edit', [StaffController::class, 'edit'])->name('edit');
        Route::put('/{staff}', [StaffController::class, 'update'])->name('update');
        Route::delete('/{staff}', [StaffController::class, 'destroy'])->name('destroy');
    });
    Route::get('/artikel', [AdminArticleController::class, 'index'])->name('articles.index');
});

Route::middleware(['auth', 'role:admin,apoteker,pasien'])->prefix('profil')->name('profile.')->group(function () {
    Route::get('/', [ProfileController::class, 'edit'])->name('edit');
    Route::put('/', [ProfileController::class, 'update'])->name('update');
    Route::put('/password', [ProfileController::class, 'updatePassword'])->name('password.update');
});

// =========================================================================
// 5. REST API Modul Staf (Hanief)
// =========================================================================
Route::middleware(['auth', 'role:admin'])->prefix('api/staf')->name('api.staff.')->group(function () {
    Route::get('/', [StaffApiController::class, 'index'])->name('index');
    Route::get('/{staff}', [StaffApiController::class, 'show'])->name('show');
});
