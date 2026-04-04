<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GuruDashboardController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\StudentPreferenceController;
use App\Http\Controllers\TeacherProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

Route::middleware(['auth'])->group(function () {

    // Dashboard admin
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Cari guru (siswa)
    Route::get('/cari-guru', [StudentController::class, 'index'])->name('cari.guru');

    // Preferensi siswa
    Route::get('/preferensi', [StudentPreferenceController::class, 'create'])->name('preferensi.create');
    Route::post('/preferensi', [StudentPreferenceController::class, 'store'])->name('preferensi.store');
    Route::get('/preferensi/edit', [StudentPreferenceController::class, 'edit'])->name('preferensi.edit');
    Route::put('/preferensi', [StudentPreferenceController::class, 'update'])->name('preferensi.update');

    // Dashboard guru
    Route::get('/guru/dashboard', [GuruDashboardController::class, 'index'])->name('guru.dashboard');

    // Profil guru
    Route::get('/guru/profil', [TeacherProfileController::class, 'create'])->name('guru.profil.create');
    Route::post('/guru/profil', [TeacherProfileController::class, 'store'])->name('guru.profil.store');
    Route::get('/guru/profil/edit', [TeacherProfileController::class, 'edit'])->name('guru.profil.edit');
    Route::put('/guru/profil', [TeacherProfileController::class, 'update'])->name('guru.profil.update');

    // Manajemen user (admin)
    Route::resource('users', UserController::class);
});

require __DIR__ . '/auth.php';