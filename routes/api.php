<?php

use App\Http\Controllers\AuthorController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\GenreController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Route::get('/genre', [GenreController::class, 'index']);
// Route::post('/genre', [GenreController::class, 'store']);

// Route::get('/author', [AuthorController::class, 'index'])->name('author.index');
// Route::post('/author', [AuthorController::class, 'store']);

// Route::get('/books', [BookController::class, 'index'])->name('books.index');
// Route::post('/books', [BookController::class, 'store']); 

Route::apiResource('genre', GenreController::class);
Route::apiResource('author', AuthorController::class);
Route::apiResource('books', BookController::class);


