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

    public function show($id)
    {
        $author = Author::find($id);

        if (!$author) {
            return response()->json([
                "success" => false,
                "message" => "Author Not Found"
            ], 404);
        }

        return response()->json([
            "success" => true,
            "message" => "Show Resource Author",
            "data" => $author
        ], 200);
    }

    public function update(Request $request, $id)
    {
        $author = Author::find($id);

        if (!$author) {
            return response()->json([
                "success" => false,
                "message" => "Author Not Found"
            ], 404);
        }

        $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'photo' => 'sometimes|required|string',
            'bio' => 'sometimes|required|string',
        ]);

        $author->update($request->all());

        return response()->json([
            "success" => true,
            "message" => "Author Updated Successfully",
            "data" => $author
        ], 200);
    }

    public function destroy($id)
    {
        $author = Author::find($id);

        if (!$author) {
            return response()->json([
                "success" => false,
                "message" => "Author Not Found"
            ], 404);
        }

        $author->delete();

        return response()->json([
            "success" => true,
            "message" => "Author Deleted Successfully"
        ], 200);
    }   
}
