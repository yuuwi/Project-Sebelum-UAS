<?php

use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\CompanyProfileController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman Publik (Company Profile)
|--------------------------------------------------------------------------
*/
Route::get('/', fn () => redirect()->route('beranda'));
Route::get('/beranda', fn () => view('beranda'))->name('beranda');
Route::get('/katalog-sembako', [ProductController::class, 'index'])->name('products.index');
Route::get('/tentang-kami', [PageController::class, 'tentang'])->name('tentang');
Route::get('/kontak', [PageController::class, 'kontak'])->name('kontak');
Route::get('/berita', [PageController::class, 'berita'])->name('berita.index');
Route::get('/berita/{article}', [PageController::class, 'beritaShow'])->name('berita.show');
Route::get('/galeri', [PageController::class, 'galeri'])->name('galeri');

/*
|--------------------------------------------------------------------------
| Authentication manual (tanpa Breeze/UI/Jetstream/Fortify)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

/*
|--------------------------------------------------------------------------
| Halaman Admin (dilindungi middleware auth)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/products/report', [AdminProductController::class, 'report'])->name('products.report');
    Route::resource('products', AdminProductController::class)->except('show');
    Route::resource('articles', ArticleController::class)->except('show');
    Route::resource('galleries', GalleryController::class)->except('show');
    Route::resource('profiles', CompanyProfileController::class)->except('show');
});
