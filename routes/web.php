<?php

use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MedicineController as AdminMedicineController;
use App\Http\Controllers\Admin\StaffController;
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
// =========================================================================
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Domain CRUD Obat (Agdita) — Dilindungi middleware auth & role:admin
    Route::middleware(['auth', 'role:admin'])->group(function () {
        Route::get('/obat', [AdminMedicineController::class, 'index'])->name('medicines.index');
        Route::get('/obat/tambah', [AdminMedicineController::class, 'create'])->name('medicines.create');
        Route::post('/obat', [AdminMedicineController::class, 'store'])->name('medicines.store');
        Route::get('/obat/{medicine}/edit', [AdminMedicineController::class, 'edit'])->name('medicines.edit');
        Route::put('/obat/{medicine}', [AdminMedicineController::class, 'update'])->name('medicines.update');
        Route::delete('/obat/{medicine}', [AdminMedicineController::class, 'destroy'])->name('medicines.destroy');
    });

    Route::get('/staf', [StaffController::class, 'index'])->name('staff.index');
    Route::get('/artikel', [AdminArticleController::class, 'index'])->name('articles.index');
});

Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
// =========================================================================
// 5. REST API Publik Obat (Agdita)
// =========================================================================
Route::prefix('api/v1')->group(function () {
    Route::get('/medicines', [\App\Http\Controllers\Api\MedicineApiController::class, 'index']);
    Route::get('/medicines/{slug}', [\App\Http\Controllers\Api\MedicineApiController::class, 'show']);
});