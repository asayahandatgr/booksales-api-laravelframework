<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
     public function index()
    {
        $books = Book::with(['author', 'genre'])->get();

        return response()->json([
            "success" => true,
            "message" => "Get All Resource Book",
            "data" => $books
    ], 200);
        // return view('books.index', compact('books'));
    }

        public function store(Request $request) {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'cover_photo' => 'required|string',
            'genre_id' => 'required|exists:genres,id',
            'author_id' => 'required|exists:authors,id',
        ]);

        $book = Book::create($request->all());

        return response()->json([
            "success" => true,
            "message" => "Book Created Successfully",
            "data" => $book
        ], 201);
    }

    public function show($id)
    {
        $book = Book::with(['author', 'genre'])->find($id);

        if (!$book) {
            return response()->json([
                "success" => false,
                "message" => "Book Not Found"
            ], 404);
        }

        return response()->json([
            "success" => true,
            "message" => "Show Resource Book",
            "data" => $book
        ], 200);
    }

    public function update(Request $request, $id)
    {
        $book = Book::find($id);

        if (!$book) {
            return response()->json([
                "success" => false,
                "message" => "Book Not Found"
            ], 404);
        }

        $request->validate([
            'title' => 'string|max:255',
            'description' => 'string',
            'price' => 'numeric',
            'stock' => 'integer',
            'cover_photo' => 'string',
            'genre_id' => 'exists:genres,id',
            'author_id' => 'exists:authors,id',
        ]);

        $book->update($request->all());

        return response()->json([
            "success" => true,
            "message" => "Book Updated Successfully",
            "data" => $book
        ], 200);
    }

    public function destroy($id)
    {
        $book = Book::find($id);

        if (!$book) {
            return response()->json([
                "success" => false,
                "message" => "Book Not Found"
            ], 404);
        }

        $book->delete();

        return response()->json([
            "success" => true,
            "message" => "Book Deleted Successfully"
        ], 200);
    }
}
