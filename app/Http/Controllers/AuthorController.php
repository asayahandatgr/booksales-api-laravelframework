<?php

namespace App\Http\Controllers;
use App\Models\Author;
use Illuminate\Http\Request;

class AuthorController extends Controller
{
    public function index() {
    $authors = Author::all();

    return response()->json([
        "success" => true,
        "message" => "Get All Resource Author",
        "data" => $authors
    ], 200);
    // return view('author.index', compact('authors'));
}

    public function store(Request $request) {
        $request->validate([
            'name' => 'required|string|max:255',
            'photo' => 'required|string',
            'bio' => 'required|string',
        ]);

        $author = Author::create($request->all());

        return response()->json([
            "success" => true,
            "message" => "Author Created Successfully",
            "data" => $author
        ], 201);
    }
}
