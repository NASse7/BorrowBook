<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Models\Book;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/books', [BookController::class, 'index'])->name('books.index');

Route::middleware(['auth', 'can:create,' . Book::class])->group(function () {

    Route::get('/books/create', [BookController::class, 'create'])->name('books.create');

    Route::post('/books', [BookController::class, 'store'])->name('books.store');

});
