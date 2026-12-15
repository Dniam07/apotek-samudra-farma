<?php

use App\Http\Controllers\Api\V1\ConsultationController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('v1')->name('api.v1.')->group(function () {
    // Domain Konsultasi Online (Deniar)
    Route::get('/consultation-services', [ConsultationController::class, 'services'])->name('consultation-services.index');
    Route::get('/red-flag-symptoms', [ConsultationController::class, 'redFlags'])->name('red-flag-symptoms.index');
    Route::get('/consultations', [ConsultationController::class, 'index'])->name('consultations.index');
    Route::get('/consultations/{code}', [ConsultationController::class, 'show'])->name('consultations.show');
});
