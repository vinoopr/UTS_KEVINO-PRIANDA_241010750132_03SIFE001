<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InstrumentController;

Route::view('/', 'home')->name('home');
Route::get('/katalog-produk', [InstrumentController::class, 'index'])->name('instruments.index');
Route::get('/instrument/{id}', [InstrumentController::class, 'show'])->name('instruments.show');
