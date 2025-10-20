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

     public function show($id) {
        $genre = Genre::find($id);

        if (!$genre) {
            return response()->json([
                "success" => false,
                "message" => "Genre Not Found"
            ], 404);
        }

        return response()->json([
            "success" => true,
            "message" => "Show Resource Genre",
            "data" => $genre
        ], 200);
    }

    public function update(Request $request, $id) {
        $genre = Genre::find($id);

        if (!$genre) {
            return response()->json([
                "success" => false,
                "message" => "Genre Not Found"
            ], 404);
        }

        $request->validate([
            'name' => 'string|max:255',
            'description' => 'string',
        ]);

        $genre->update($request->all());

        return response()->json([
            "success" => true,
            "message" => "Genre Updated Successfully",
            "data" => $genre
        ], 200);
    }

    public function destroy($id) {
        $genre = Genre::find($id);

        if (!$genre) {
            return response()->json([
                "success" => false,
                "message" => "Genre Not Found"
            ], 404);
        }

        $genre->delete();

        return response()->json([
            "success" => true,
            "message" => "Genre Deleted Successfully"
        ], 200);
    }
}
