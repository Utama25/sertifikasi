<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\KrsController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\MataKuliahController;
use App\Http\Controllers\TahunAkademikController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Auth (guest only)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware('auth')->group(function () {

    // ── Page routes (serve Blade views) ──────────────────────────────────────
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/mahasiswa',   [MahasiswaController::class,   'index'])->name('mahasiswa.index');
    Route::get('/dosen',       [DosenController::class,       'index'])->name('dosen.index');
    Route::get('/mata-kuliah', [MataKuliahController::class,  'index'])->name('mata-kuliah.index');
    Route::get('/tahun-akademik', [TahunAkademikController::class, 'index'])->name('tahun-akademik.index');

    Route::get('/krs',              [KrsController::class, 'index'])->name('krs.index');
    Route::get('/krs/create',       [KrsController::class, 'create'])->name('krs.create');
    Route::get('/krs/{id}/edit',    [KrsController::class, 'edit'])->name('krs.edit');
    Route::get('/krs/{id}',         [KrsController::class, 'show'])->name('krs.show');

    Route::middleware('admin')
         ->get('/users', [UserController::class, 'index'])->name('users.index');

    // ── Internal API routes (JSON, session-auth + CSRF) ──────────────────────
    Route::prefix('api/v1')->name('api.v1.')->group(function () {

        Route::get('dashboard', [\App\Http\Controllers\Api\DashboardController::class, 'index'])->name('dashboard');

        Route::apiResource('mahasiswa',     \App\Http\Controllers\Api\MahasiswaController::class);
        Route::apiResource('dosen',         \App\Http\Controllers\Api\DosenController::class);
        Route::apiResource('mata-kuliah',   \App\Http\Controllers\Api\MataKuliahController::class)
             ->parameters(['mata-kuliah' => 'mataKuliah']);
        Route::apiResource('tahun-akademik', \App\Http\Controllers\Api\TahunAkademikController::class)
             ->parameters(['tahun-akademik' => 'tahunAkademik']);
        Route::get('krs-form-data', [\App\Http\Controllers\Api\KrsController::class, 'formData'])->name('krs.formData');
        Route::apiResource('krs', \App\Http\Controllers\Api\KrsController::class)
             ->parameters(['krs' => 'krs']);

        Route::middleware('admin')
             ->apiResource('users', \App\Http\Controllers\Api\UserController::class);
    });
});
