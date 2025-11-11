<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DispensationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// == RUTE PUBLIK (Form dan Pengecekan Status) ==
Route::get('/', [DispensationController::class, 'create'])->name('dispensation.create');
Route::post('/dispensation', [DispensationController::class, 'store'])->name('dispensation.store');

// Rute BARU untuk mengecek status menggunakan token
Route::post('/track', [DispensationController::class, 'track'])->name('dispensation.track');

// Rute BARU untuk download PDF secara aman (menggunakan token)
Route::get('/dispensation/download/{token}', [DispensationController::class, 'downloadPdf'])
    ->name('dispensation.download');


// == RUTE STAF (Dashboard & Aksi) ==
// Semua rute di grup ini memerlukan login
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DispensationController::class, 'dashboard'])->name('dashboard');

    // Rute Aksi (Approve & Reject) - Dilindungi oleh middleware peran
    Route::patch('/dispensation/{dispensation}/approve', [DispensationController::class, 'approve'])
        ->middleware('check.role:wali_kelas,guru_piket')
        ->name('dispensation.approve');
        
    Route::patch('/dispensation/{dispensation}/reject', [DispensationController::class, 'reject'])
        ->middleware('check.role:wali_kelas,guru_piket')
        ->name('dispensation.reject');

    // Rute Manajemen Pengguna (Hanya Admin)
    Route::middleware(['check.role:admin'])->group(function () {
        Route::resource('users', UserController::class);
        Route::get('/dispensation/logs', [DispensationController::class, 'logs'])->name('dispensation.logs');
    });
});


// Rute Profil Bawaan Breeze
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Rute Otentikasi Bawaan Breeze
require __DIR__.'/auth.php';

