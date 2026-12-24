<?php

use App\Http\Controllers\Admin\AnnouncementController as AdminAnnouncementController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FacilityController as AdminFacilityController;
use App\Http\Controllers\Admin\InnovationController as AdminInnovationController;
use App\Http\Controllers\Admin\NewsController as AdminNewsController;
use App\Http\Controllers\Admin\ProfileController as AdminProfileController;
use App\Http\Controllers\Admin\StudyProgramController as AdminStudyProgramController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Public\AnnouncementController;
use App\Http\Controllers\Public\FacilityController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\InnovationController;
use App\Http\Controllers\Public\NewsController;
use App\Http\Controllers\Public\ProfileController;
use App\Http\Controllers\Public\StudyProgramController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/profil', [ProfileController::class, 'index'])->name('profile');

Route::get('/inovasi', [InnovationController::class, 'index'])->name('innovations.index');
Route::get('/inovasi/{slug}', [InnovationController::class, 'show'])->name('innovations.show');

Route::get('/berita', [NewsController::class, 'index'])->name('news.index');
Route::get('/berita/{slug}', [NewsController::class, 'show'])->name('news.show');

Route::get('/pengumuman', [AnnouncementController::class, 'index'])->name('announcements.index');
Route::get('/pengumuman/{slug}', [AnnouncementController::class, 'show'])->name('announcements.show');

Route::get('/program-studi', [StudyProgramController::class, 'index'])->name('study-programs.index');
Route::get('/fasilitas', [FacilityController::class, 'index'])->name('facilities.index');

// Autentikasi portal admin.
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Area panel admin.
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::middleware('role:admin,editor')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('news', AdminNewsController::class)->except(['show']);
        Route::resource('announcements', AdminAnnouncementController::class)->except(['show']);
        Route::resource('innovations', AdminInnovationController::class)->except(['show']);
    });

    Route::middleware('role:admin')->group(function () {
        Route::resource('study-programs', AdminStudyProgramController::class)->except(['show']);
        Route::resource('facilities', AdminFacilityController::class)->except(['show']);
        Route::resource('users', AdminUserController::class)->except(['show']);

        Route::get('profile', [AdminProfileController::class, 'edit'])->name('profile.edit');
        Route::put('profile', [AdminProfileController::class, 'update'])->name('profile.update');
    });
});
