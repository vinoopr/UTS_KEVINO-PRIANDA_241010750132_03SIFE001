<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InstrumentController;
use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\AdminSessionController;
use App\Http\Controllers\HomeController;

Route::get('/', HomeController::class)->name('home');
Route::get('/profil-perusahaan', [HomeController::class, 'profile'])->name('company.profile');
Route::get('/katalog-produk', [InstrumentController::class, 'index'])->name('instruments.index');
Route::get('/instrument/{id}', [InstrumentController::class, 'show'])->name('instruments.show');

Route::get('/login', [AdminSessionController::class, 'create'])->name('login');
Route::post('/login', [AdminSessionController::class, 'store'])->middleware('throttle:6,1')->name('login.store');
Route::post('/logout', [AdminSessionController::class, 'destroy'])->name('logout');

Route::prefix('admin')->name('admin.')->middleware('admin.session')->group(function () {
    Route::get('/', Admin\DashboardController::class)->name('dashboard');
    Route::get('instruments/report/pdf', [Admin\InstrumentController::class, 'report'])->name('instruments.report');
    Route::resource('instruments', Admin\InstrumentController::class);
    Route::resource('articles', Admin\ArticleController::class);
    Route::resource('galleries', Admin\GalleryController::class);
    Route::controller(Admin\CompanyProfileController::class)->group(function () {
        Route::get('profile', 'index')->name('profile.index');
        Route::post('profile', 'store')->name('profile.store');
        Route::put('profile', 'update')->name('profile.update');
        Route::delete('profile', 'destroy')->name('profile.destroy');
    });
});
