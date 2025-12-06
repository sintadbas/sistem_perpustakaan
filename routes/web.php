<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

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

use App\Http\Controllers\BookController;
use App\Http\Controllers\LoanController;

Route::middleware(['auth'])->group(function () {
    // Daftar Buku
    Route::get('/books', [BookController::class, 'index'])->name('books.index');
    
    // Proses Pinjam
    Route::post('/loan/{book}', [LoanController::class, 'store'])->name('loan.store');
    
    // Halaman Pinjaman Saya
    Route::get('/my-loans', [LoanController::class, 'index'])->name('loans.index');
    
    // Proses Kembali
    Route::patch('/return/{loan}', [LoanController::class, 'returnBook'])->name('loan.return');
});


require __DIR__.'/auth.php';
