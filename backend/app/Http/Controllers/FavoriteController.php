<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FavoriteController extends Controller
{
    public function index(Request $request)
    {
        $favorites = Favorite::with('book')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return response()->json($favorites);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'book_id' => [
                'required',
                'integer',
                'exists:books,id',
                Rule::unique('favorites', 'book_id')
                    ->where('user_id', $request->user()->id),
            ],
        ]);

        $favorite = Favorite::create([
            'user_id' => $request->user()->id,
            'book_id' => $data['book_id'],
        ]);

        return response()->json([
            'message' => 'Book added to favorites successfully.',
            'favorite' => $favorite->load('book'),
        ], 201);
    }

    public function destroy(Request $request, $id)
    {
        $favorite = Favorite::where('user_id', $request->user()->id)
            ->findOrFail($id);

        $favorite->delete();

        return response()->json([
            'message' => 'Book removed from favorites successfully.',
        ]);
    }
}
