<?php

namespace App\Http\Controllers;

use App\Models\Artist;
use App\Models\Song;

class ArtistController extends Controller
{
    public function index()
    {
        $artists = Artist::orderBy('name')->get();
        return view('artists', compact('artists'));
    }

    public function show(int $id)
    {
        $artist = Artist::find($id);
        $songs = $artist ? Song::with('category')->where('artist_id', $artist->id)->orderByDesc('views')->get() : collect();
        return view('artist-detail', compact('artist', 'songs'));
    }
}

