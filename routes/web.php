<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Pemohon\DashboardController as PemohonDashboardController;
use App\Http\Controllers\Penilai\DashboardController as PenilaiDashboardController;

use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Pemohon\DocumentRequestController;
use App\Http\Controllers\Penilai\ApprovalController;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::middleware('role:admin')->group(function () {
        Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])
            ->name('admin.dashboard');
            
        Route::resource('projects', ProjectController::class);            

        Route::resource('user', UserController::class);            
    });

    Route::middleware('role:pemohon')->group(function () {
        Route::get('/pemohon/dashboard', [PemohonDashboardController::class, 'index'])
            ->name('pemohon.dashboard');

        Route::resource('document-requests', DocumentRequestController::class);

        Route::post(
            'document-requests/{documentRequest}/submit',
            [DocumentRequestController::class,'submit']
        )->name('document-requests.submit');

        Route::get(
            '/document-requests/{documentRequest}/history',
            [DocumentRequestController::class, 'history']
        )->name('document-requests.history');        

        Route::delete(
            '/document-files/{documentFile}',
            [DocumentRequestController::class, 'destroyFile']
        )->name('document-files.destroy');        
            
    });

Route::middleware('role:penilai')->group(function () {

    Route::get(
        '/penilai/dashboard',
        [PenilaiDashboardController::class, 'index']
    )->name('penilai.dashboard');

    // =========================
    // APPROVAL
    // =========================

    Route::get(
        '/approval',
        [ApprovalController::class, 'index']
    )->name('approval.index');

    // HARUS sebelum /approval/{documentRequest}
    Route::get(
        '/approval/history',
        [ApprovalController::class, 'history']
    )->name('approval.history');

    Route::get(
        '/approval/{documentRequest}',
        [ApprovalController::class, 'show']
    )->name('approval.show');

    Route::post(
        '/approval/{documentRequest}/approve',
        [ApprovalController::class, 'approve']
    )->name('approval.approve');

    Route::post(
        '/approval/{documentRequest}/revision',
        [ApprovalController::class, 'revision']
    )->name('approval.revision');

    Route::post(
        '/approval/{documentRequest}/reject',
        [ApprovalController::class, 'reject']
    )->name('approval.reject');

});
});

require __DIR__.'/auth.php';
