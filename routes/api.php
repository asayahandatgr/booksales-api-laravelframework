<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\GenreController;
use App\Http\Controllers\TransactionController;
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

Route::apiResource('genre', GenreController::class)->only(['index', 'show']);
Route::apiResource('author', AuthorController::class)->only(['index', 'show']);
Route::apiResource('books', BookController::class)->only(['index', 'show']);

Route::middleware(['auth:api'])->group(function () {

    Route::middleware(['role:admin'])->group(function () {
        Route::apiResource('genre', GenreController::class)->only(['store', 'update', 'destroy']);
        Route::apiResource('author', AuthorController::class)->only(['store', 'update', 'destroy']);
        Route::apiResource('books', BookController::class)->only(['store', 'update', 'destroy']);
        Route::apiResource('transactions', TransactionController::class)->only(['index', 'destroy']);
    });

    Route::middleware(['role:customer'])->group(function () {
        Route::apiResource('transactions', TransactionController::class)->only(['store', 'show', 'update']);

    });

});

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:api');


