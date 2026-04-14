<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\BorrowingController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome');
});

Route::get('/api/books', [BookController::class, 'apiIndex']);

Route::resource('books', BookController::class);
Route::resource('borrowings', BorrowingController::class)->except(['edit', 'update', 'destroy']);
Route::post('borrowings/{borrowing}/return', [BorrowingController::class, 'returnBook'])->name('borrowings.return');
