<?php

namespace App\Http\Controllers;

use App\Models\Artist;
use App\Models\Category;
use App\Models\Song;
use Illuminate\Http\Request;

class ApiController extends Controller
{
    public function songs(Request $request)
    {
        $query = Song::with(['artist:id,name', 'category:id,category']);

        if ($search = trim((string) $request->query('search', ''))) {
            $query->where('title', 'LIKE', '%' . $search . '%');
        }

        $songs = $query->orderByDesc('views')->paginate(12);

        return response()->json($songs);
    }

    public function song(string $slug)
    {
        $song = Song::with(['artist', 'category', 'comments'])->where('slug', $slug)->first();
        if (!$song) {
            return response()->json(['error' => 'Song not found'], 404);
        }

        return response()->json($song);
    }

    public function categories()
    {
        return response()->json(Category::orderBy('category')->get());
    }

    public function artists()
    {
        return response()->json(Artist::orderBy('name')->get());
    }
}

