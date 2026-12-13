<?php

namespace App\Http\Controllers;

use App\Models\Artist;
use App\Models\Category;
use App\Models\Song;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index()
    {
        $songs = Song::with(['artist', 'category'])
            ->orderByDesc('id')
            ->limit(16)
            ->get();

        $trendingSongs = Song::with(['artist', 'category'])
            ->orderByDesc('views')
            ->limit(6)
            ->get();

        $categories = Category::withCount('songs')->orderBy('category')->get();
        $artists = Artist::orderBy('id')->limit(6)->get();
        $countries = Song::select('country', DB::raw('COUNT(*) as total'))
            ->groupBy('country')
            ->orderByDesc('total')
            ->get();

        return view('home', compact('songs', 'trendingSongs', 'categories', 'artists', 'countries'));
    }

    public function about()
    {
        return view('about');
    }

    public function contact(Request $request)
    {
        if ($request->isMethod('post')) {
            $request->validate([
                'name' => 'required|string|max:100',
                'email' => 'required|email',
                'message' => 'required|string|max:1000',
            ]);

            return back()->with('success', 'Thank you for contacting SoundWave!');
        }

        return view('contact');
    }
}
