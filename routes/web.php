<?php

use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MedicineController as AdminMedicineController;
use App\Http\Controllers\Admin\StaffController;
use App\Http\Controllers\Api\MedicineApiController;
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

// Domain Konsultasi Online (Deniar)
Route::get('/konsultasi', [ConsultationController::class, 'create'])->name('consultations.create');
Route::middleware(['auth', 'role:pasien'])->group(function () {
    Route::post('/konsultasi', [ConsultationController::class, 'store'])->name('consultations.store');
    Route::get('/konsultasi/riwayat', [ConsultationController::class, 'index'])->name('consultations.index');
    Route::get('/konsultasi/{code}/edit', [ConsultationController::class, 'edit'])->name('consultations.edit');
    Route::put('/konsultasi/{code}', [ConsultationController::class, 'update'])->name('consultations.update');
    Route::delete('/konsultasi/{code}', [ConsultationController::class, 'destroy'])->name('consultations.destroy');
});
Route::get('/konsultasi/{code}', [ConsultationController::class, 'show'])
    ->middleware(['auth', 'role:admin,apoteker,pasien'])
    ->name('consultations.show');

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
// 3. Panel Apoteker (Deniar)
// =========================================================================
Route::prefix('apoteker')
    ->name('apoteker.')
    ->middleware(['auth', 'role:apoteker,admin'])
    ->group(function () {
        Route::get('/konsultasi', [ApotekerConsultationController::class, 'index'])->name('consultations.index');
        Route::get('/konsultasi/{code}', [ApotekerConsultationController::class, 'show'])->name('consultations.show');
        Route::post('/konsultasi/{code}/tanggapi', [ApotekerConsultationController::class, 'respond'])->name('consultations.respond');
        Route::delete('/konsultasi/{code}', [ApotekerConsultationController::class, 'destroy'])->name('consultations.destroy');
    });

// =========================================================================
// 4. Panel Admin & Profil (Deniar, Hanief, Agdita, Ryan)
// =========================================================================
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])
        ->middleware(['auth', 'role:admin,apoteker'])
        ->name('dashboard');

    Route::middleware(['auth', 'role:admin'])->group(function () {
        // Domain CRUD Obat (Agdita)
        Route::get('/obat', [AdminMedicineController::class, 'index'])->name('medicines.index');
        Route::get('/obat/tambah', [AdminMedicineController::class, 'create'])->name('medicines.create');
        Route::post('/obat', [AdminMedicineController::class, 'store'])->name('medicines.store');
        Route::get('/obat/{medicine}/edit', [AdminMedicineController::class, 'edit'])->name('medicines.edit');
        Route::put('/obat/{medicine}', [AdminMedicineController::class, 'update'])->name('medicines.update');
        Route::delete('/obat/{medicine}', [AdminMedicineController::class, 'destroy'])->name('medicines.destroy');

        // Domain CRUD Staf (Hanief)
        Route::prefix('staf')->name('staff.')->group(function () {
            Route::get('/', [StaffController::class, 'index'])->name('index');
            Route::get('/tambah', [StaffController::class, 'create'])->name('create');
            Route::post('/', [StaffController::class, 'store'])->name('store');
            Route::get('/{staff}/edit', [StaffController::class, 'edit'])->name('edit');
            Route::put('/{staff}', [StaffController::class, 'update'])->name('update');
            Route::delete('/{staff}', [StaffController::class, 'destroy'])->name('destroy');
        });

        // Domain CRUD Artikel (Ryan)
        Route::get('/artikel', [AdminArticleController::class, 'index'])->name('articles.index');
        Route::post('/artikel', [AdminArticleController::class, 'store'])->name('articles.store');
        Route::put('/artikel/{article}', [AdminArticleController::class, 'update'])->name('articles.update');
        Route::delete('/artikel/{article}', [AdminArticleController::class, 'destroy'])->name('articles.destroy');
    });
});

Route::middleware(['auth', 'role:admin,apoteker,pasien'])->prefix('profil')->name('profile.')->group(function () {
    Route::get('/', [ProfileController::class, 'edit'])->name('edit');
    Route::put('/', [ProfileController::class, 'update'])->name('update');
    Route::put('/password', [ProfileController::class, 'updatePassword'])->name('password.update');
});

// =========================================================================
// 5. REST API Modul Staf (Hanief) & Obat (Agdita)
// =========================================================================
Route::middleware(['auth', 'role:admin'])->prefix('api/staf')->name('api.staff.')->group(function () {
    Route::get('/', [StaffApiController::class, 'index'])->name('index');
    Route::get('/{staff}', [StaffApiController::class, 'show'])->name('show');
});

Route::prefix('api/v1')->group(function () {
    Route::get('/medicines', [MedicineApiController::class, 'index']);
    Route::get('/medicines/{slug}', [MedicineApiController::class, 'show']);
});
