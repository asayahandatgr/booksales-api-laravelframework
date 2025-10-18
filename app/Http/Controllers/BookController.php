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
}
