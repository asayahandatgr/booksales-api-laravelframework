<?php

namespace App\Http\Controllers;
use App\Models\Genre;
use Illuminate\Http\Request;

class GenreController extends Controller
{
     public function index()
    {
        $genres = [
            ['id' => 1, 'name' => 'Fantasy'],
            ['id' => 2, 'name' => 'Romance'],
            ['id' => 3, 'name' => 'Science Fiction'],
            ['id' => 4, 'name' => 'Thriller'],
            ['id' => 5, 'name' => 'Mystery'],
        ];

        return view('genre.index', compact('genres'));
    }
}
