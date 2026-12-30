<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBookRequest;
use App\Http\Requests\UpdateBookRequest;
use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $books = Book::with('category');

        if ($request->search) {
            $books->where(function ($query) use ($request) {
                $query->where('author', 'like', '%' . $request->search . '%')
                    ->orWhere('name', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->category_id) {
            $books->where('category_id', $request->category_id);
        }

        return response()->json([
            'books' => $books->get()
        ]);
    }

    public function show($id)
    {
        $book = Book::with('category')->findOrFail($id);

        return response()->json([
            'book' => $book
        ]);
    }
}
