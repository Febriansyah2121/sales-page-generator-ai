<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SalesPageController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Dashboard redirect
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return redirect()->route('pages.index');
    })->name('dashboard');
});

// Profile routes (required by Breeze)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Your sales pages resource
Route::middleware('auth')->group(function () {
    Route::resource('pages', SalesPageController::class);
    Route::post('/pages/{page}/regenerate-section', [SalesPageController::class, 'regenerateSection'])->name('pages.regenerate-section');
    Route::get('/pages/{page}/export', [SalesPageController::class, 'export'])->name('pages.export');
});

require __DIR__.'/auth.php';