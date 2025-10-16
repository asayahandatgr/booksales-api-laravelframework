<?php

use App\Http\Controllers\AuthorController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\GenreController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/genre', [GenreController::class, 'index']);
Route::get('/author', [AuthorController::class, 'index'])->name('author.index');
Route::get('/books', [BookController::class, 'index'])->name('books.index');
