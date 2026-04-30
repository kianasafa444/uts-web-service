<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;

// halaman awal → login
Route::get('/', function () {
    return view('welcome'); // halaman login/register
});

// setelah login → ke books
Route::get('/dashboard', function () {
    return redirect('/books');
})->middleware(['auth', 'verified'])->name('dashboard');

// halaman utama (HARUS LOGIN)
Route::view('/books', 'index')->middleware('auth')->name('books.index');

// profile (biarin)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// auth routes
require __DIR__.'/auth.php';
