<?php

use App\Http\Controllers\LibraryController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LibraryController::class, 'books'])->name('books.index');
Route::redirect('/books', '/');
Route::get('/categories', [LibraryController::class, 'categories'])->name('categories.index');
Route::get('/borrowed-books', [LibraryController::class, 'borrowed'])->name('books.borrowed');
