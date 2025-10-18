<?php

namespace App\Http\Controllers;
use App\Models\Genre;
use Illuminate\Http\Request;

class GenreController extends Controller
{
    public function index() {
    $genres = Genre::all();

    return response()->json([
        "success" => true,
        "message" => "Get All Resource Genre",
        "data" => $genres
    ], 200);
    // return view('genre.index', compact('genres'));
}

    public function store(Request $request) {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $genre = Genre::create($request->all());

        return response()->json([
            "success" => true,
            "message" => "Genre Created Successfully",
            "data" => $genre
        ], 201);
    }
}
