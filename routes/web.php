<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\BlogController as AdminBlogController;
use App\Http\Controllers\Admin\CriticareController as AdminCriticareController;
use App\Http\Controllers\Admin\DokumenController as AdminDokumenController;
use App\Http\Controllers\Admin\ProgramController as AdminProgramController;
use App\Http\Controllers\CriticareController;
use App\Http\Controllers\LandingController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::get('/login', fn () => redirect()->route('admin.login'))->name('login');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [AdminController::class, 'showLogin'])->name('login');
    Route::post('login', [AdminController::class, 'login'])->name('login.submit');

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::post('logout', [AdminController::class, 'logout'])->name('logout');
        Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::resource('program', AdminProgramController::class)->except(['show'])->names('program');
        Route::resource('blog', AdminBlogController::class)->except(['show'])->names('blog');
        Route::resource('dokumen', AdminDokumenController::class)->except(['show'])->names('dokumen');
        Route::get('criticare', [AdminCriticareController::class, 'index'])->name('criticare.index');
        Route::get('criticare/{criticare}', [AdminCriticareController::class, 'show'])->name('criticare.show');
    });
});

/*
|--------------------------------------------------------------------------
| Landing Page & Menu Routes (FE KSE)
|--------------------------------------------------------------------------
*/

Route::get('/', [LandingController::class, 'index'])->name('landing');
Route::get('/about', [LandingController::class, 'about'])->name('about');
Route::get('/programs', [LandingController::class, 'programs'])->name('programs');
Route::get('/programs/{program}', [LandingController::class, 'programDetail'])->name('programs.show');
Route::get('/blog', [LandingController::class, 'blog'])->name('blog');
Route::get('/blog/{blog}', [LandingController::class, 'blogDetail'])->name('blog.show');
Route::get('/dokumen', [LandingController::class, 'dokumen'])->name('dokumen');
Route::get('/absen-kegiatan', [LandingController::class, 'absen'])->name('absen');
Route::get('/forum', [LandingController::class, 'forum'])->name('forum');
Route::get('/criticare', [LandingController::class, 'criticare'])->name('criticare');
Route::post('/criticare', [CriticareController::class, 'store'])->name('criticare.store');
