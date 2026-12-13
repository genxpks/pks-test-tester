<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Song;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, string $slug)
    {
        if (!auth()->check()) {
            return back()->with('error', 'You must be logged in to comment.');
        }

        $song = Song::where('slug', $slug)->firstOrFail();

        $data = $request->validate([
            'user_name' => 'required|string|max:100',
            'comment' => 'required|string|max:1000',
        ]);

        Comment::create([
            'song_id' => $song->id,
            'user_id' => null,
            'user_name' => trim($data['user_name']),
            'comment' => trim($data['comment']),
        ]);

        return redirect('/music-playing/' . $song->slug)->with('success', 'Comment posted.');
    }
}

