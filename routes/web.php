<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AlatMedisController;

Route::get('/alat', [AlatMedisController::class, 'index'])->name('alat.index');
Route::get('/alat/create', [AlatMedisController::class, 'create'])->name('alat.create');
Route::post('/alat', [AlatMedisController::class, 'store'])->name('alat.store');
Route::get('/alat/{id}/edit', [AlatMedisController::class, 'edit'])->name('alat.edit');
Route::put('/alat/{id}', [AlatMedisController::class, 'update'])->name('alat.update');
Route::delete('/alat/{id}', [AlatMedisController::class, 'destroy'])->name('alat.destroy');

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
