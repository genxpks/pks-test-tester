<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Favorite;
use App\Models\Song;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MusicController extends Controller
{
    public function index(Request $request)
    {
        $limit = 12;
        $page = max(1, (int) $request->query('page', 1));
        $offset = ($page - 1) * $limit;
        $search = trim((string) $request->query('search', ''));
        $country = trim((string) $request->query('country', ''));
        $categoryFilter = trim((string) $request->query('category', ''));

        $baseQuery = Song::with(['artist', 'category'])->join('artists', 'songs.artist_id', '=', 'artists.id')
            ->select('songs.*');

        if ($search !== '') {
            $like = '%' . $search . '%';
            $baseQuery->where(function ($q) use ($like) {
                $q->where('songs.title', 'LIKE', $like)
                  ->orWhere('artists.name', 'LIKE', $like)
                  ->orWhere('songs.lyrics', 'LIKE', $like);
            });
        }

        if ($country !== '') {
            $baseQuery->where('songs.country', $country);
        }

        if ($categoryFilter !== '') {
            $baseQuery->where('songs.category_id', (int) $categoryFilter);
        }

        $total = (clone $baseQuery)->count();
        $songs = $baseQuery->orderByDesc('songs.views')
            ->offset($offset)
            ->limit($limit)
            ->get();

        $countries = Song::select('country')->distinct()->orderBy('country')->pluck('country');
        $categories = Category::orderBy('category')->get();

        $totalPages = max(1, (int) ceil($total / $limit));
        $prevPage = $page - 1;
        $nextPage = $page + 1;

        return view('music', compact(
            'songs', 'search', 'country', 'categoryFilter', 'countries', 'categories',
            'page', 'totalPages', 'prevPage', 'nextPage', 'total'
        ));
    }

    public function search(Request $request)
    {
        $find = (string) $request->query('find', '');
        $songs = collect();

        if (trim($find) !== '') {
            $songs = Song::with(['artist', 'category'])
                ->where('title', 'LIKE', '%' . trim($find) . '%')
                ->orderByDesc('views')
                ->limit(24)
                ->get();
        }

        return view('search', compact('songs', 'find'));
    }

    public function category(string $name)
    {
        $category = Category::where('category', $name)->first();
        $songs = $category
            ? Song::with(['artist', 'category'])->where('category_id', $category->id)->orderByDesc('views')->limit(24)->get()
            : collect();

        $totalViews = $songs->sum('views');

        return view('category', compact('category', 'name', 'songs', 'totalViews'));
    }

    public function show(string $slug)
    {
        $song = Song::with(['artist', 'category', 'comments'])->where('slug', $slug)->first();
        if (!$song) {
            abort(404, 'Song not found.');
        }

        DB::table('songs')->where('id', $song->id)->increment('views');

        $isFavorited = false;
        if (auth()->check()) {
            $isFavorited = Favorite::where('user_id', auth()->id())
                ->where('song_id', $song->id)
                ->exists();
        }

        return view('music-playing', compact('song', 'isFavorited'));
    }

    public function download(string $slug)
    {
        $song = Song::where('slug', $slug)->firstOrFail();
        $filePath = public_path($song->file);

        return response()->download($filePath, basename($song->file));
    }
}

