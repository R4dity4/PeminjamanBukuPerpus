<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\BorrowController;

Route::get('/', function () {
    return redirect()->route('books.index');
});

Route::resource('books', BookController::class);

// minjem buku
Route::post('/borrow', [BorrowController::class, 'borrow'])->name('books.borrow');

// bailikin buku  
Route::post('/return', [BorrowController::class, 'returnBook'])->name('books.return');

// riwayat pelaku minjem
Route::get('/my-borrows', [BorrowController::class, 'myBorrows'])->name('borrows.my-borrows');

// Waspada Admin Sedang Memantau :v
Route::get('/borrows', [BorrowController::class, 'index'])->name('borrows.index');
