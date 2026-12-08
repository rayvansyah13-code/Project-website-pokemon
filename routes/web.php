<?php

use App\Http\Controllers\AdminCompanyProfileController;
use App\Http\Controllers\AdminGalleryController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminProjectController;
use App\Http\Controllers\AdminArticleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

// HALAMAN UTAMA
Route::get('/', function () {
    return view('page.home');
});

// HALAMAN ABOUT
Route::get('/about', [MahasiswaController::class, 'index']);

// HALAMAN PROJECT
Route::get('/project', [ProjectController::class, 'index'])
    ->name('project.index');

Route::get('/project/{id}', [ProjectController::class, 'show'])
    ->name('project.show');

// HALAMAN CARA BELANJA
Route::get('/cara-belanja', function () {
    return view('page.cara-belanja');
})->name('cara-belanja');

// HALAMAN MAHASISWA
Route::get('/mahasiswa', [MahasiswaController::class, 'index']);

// LOGIN
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.store');

// LOGOUT
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('admin')
    ->name('logout');

// MENAMPILKAN LOGO PERUSAHAAN
Route::get('/company-logo/{filename}', function ($filename) {
    $path = 'company/' . basename($filename);

    if (!Storage::disk('public')->exists($path)) {
        abort(404);
    }

    return Storage::disk('public')->response($path);
})->where('filename', '[A-Za-z0-9._-]+')
  ->name('company.logo');

// ADMIN
Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {

    // DASHBOARD
    Route::get('/', [AdminController::class, 'dashboard'])
        ->name('dashboard');

    // CRUD PROFIL PERUSAHAAN
    Route::resource('company-profile', AdminCompanyProfileController::class)
        ->except(['show']);

    // EXPORT LAPORAN PRODUK PDF
    Route::get('/projects/export-pdf', [AdminProjectController::class, 'exportPdf'])
        ->name('projects.export-pdf');

    // CRUD PRODUK
    Route::resource('projects', AdminProjectController::class);

    // CRUD ARTIKEL
    Route::resource('articles', AdminArticleController::class);

    // CRUD GALERI
    Route::resource('galleries', AdminGalleryController::class);

});