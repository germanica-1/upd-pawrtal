<?php

use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HealthRecordController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\PetController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReportTypeController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VetClinicController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::middleware('auth')->group(function () {
    // Admin only: delete records and manage system data
    Route::middleware('role:Admin')->group(function () {
        Route::resource('animals', PetController::class)->only(['destroy']);
        Route::resource('reports', ReportController::class)->only(['destroy']);
        Route::resource('health-records', HealthRecordController::class)->only(['destroy']);
        Route::resource('users', UserController::class);
        Route::resource('roles', RoleController::class);
        Route::resource('locations', LocationController::class);
        Route::resource('report-types', ReportTypeController::class);
        Route::resource('vet-clinics', VetClinicController::class);
    });

    // Admin + Volunteer (organization representatives): manage animal info and validate reports
    Route::middleware('role:Admin,Volunteer')->group(function () {
        Route::resource('animals', PetController::class)->only(['create', 'store', 'edit', 'update']);
        Route::resource('reports', ReportController::class)->only(['edit', 'update']);
        Route::resource('health-records', HealthRecordController::class)->except(['destroy']);
        Route::get('/analytics', [AnalyticsController::class, 'index'])->name('analytics.index');
        Route::get('/analytics/export', [AnalyticsController::class, 'export'])->name('analytics.export');
    });

    // Everyone logged in (including Viewers): browse animals and submit reports
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::resource('animals', PetController::class)->only(['index', 'show']);
    Route::resource('reports', ReportController::class)->only(['index', 'create', 'store', 'show']);

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
