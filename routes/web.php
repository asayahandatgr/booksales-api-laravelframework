<?php

use App\Http\Controllers\AuthorController;
use App\Http\Controllers\GenreController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', [GenreController::class, 'index'])->name('genre.index');

Route::get('/genre', [GenreController::class, 'index'])->name('genre.index');

Route::get('/author', [AuthorController::class, 'index'])->name('author.index');