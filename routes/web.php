<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\CompanyController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 1. Halaman Awal langsung ke Login
Route::get('/', function () {
    return view('auth.login');
});

// 2. Dashboard (Hanya bisa diakses jika sudah login)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// 3. Grup Rute yang memerlukan Login (Auth Middleware)
Route::middleware('auth')->group(function () {
    
    // Rute Profil
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/profile', function() { 
    return view('profile.index'); // Mengarah ke resources/views/profile/index.blade.php
    })->middleware('auth')->name('profile');

    // Rute Resource (Ini otomatis membuat rute .index, .create, .store, dll)
    // Sesuai dengan folder: contacts, groups, companies
    Route::resource('contacts', ContactController::class);
    
    // Untuk Group dan Company, kita gunakan rute yang kamu inginkan
    Route::resource('groups', GroupController::class)->only(['index', 'store', 'destroy']);
    Route::resource('companies', CompanyController::class)->only(['index', 'store', 'destroy']);
});

require __DIR__.'/auth.php';