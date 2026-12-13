<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use App\Models\Song;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function index()
    {
        $userId = auth()->id() ?? 0;
        $favorites = Favorite::with(['song.artist', 'song.category'])
            ->where('user_id', $userId)
            ->latest()
            ->get();

        return view('favorites', compact('favorites'));
    }

    public function toggle(Request $request)
    {
        $songId = $request->input('song_id');
        if (!$songId || !Song::where('id', $songId)->exists()) {
            return redirect()->back();
        }

        $userId = auth()->id() ?? 0;
        $existing = Favorite::where('user_id', $userId)->where('song_id', $songId)->first();

        if ($existing) {
            $existing->delete();
            $isFavorited = false;
        } else {
            Favorite::create(['user_id' => $userId, 'song_id' => $songId]);
            $isFavorited = true;
        }

        return response()->json([
            'status' => 'success',
            'isFavorited' => $isFavorited,
        ]);
    }
}

