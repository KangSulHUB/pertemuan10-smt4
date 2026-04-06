<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\CVProfileController;

// Route bawaan yang langsung memanggil view 'welcome' dinonaktifkan:
// Route::get('/', function () {
//     return view('welcome');
// });

// Route baru untuk / memanggil CVProfileController fungsi index() 
Route::get('/', [CVProfileController::class, 'index'])->name('cv.profile');

// Route untuk detail portofolio
Route::get('/portofolio/{slug}', [CVProfileController::class, 'showPortofolio'])->name('portofolio.show');

// Route untuk fitur edit profil
Route::get('/profile/edit', [CVProfileController::class, 'edit'])->name('profile.edit');
Route::post('/profile/update', [CVProfileController::class, 'store'])->name('profile.store');
