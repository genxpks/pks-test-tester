<?php

namespace App\Http\Controllers;

use App\Models\Artist;
use App\Models\Category;
use App\Models\Song;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'users' => User::count(),
            'songs' => Song::count(),
            'artists' => Artist::count(),
            'categories' => Category::count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }

    // --- SONGS ---
    public function songs()
    {
        $songs = Song::with(['artist', 'category'])->orderByDesc('id')->get();
        return view('admin.songs', compact('songs'));
    }

    public function addSong(Request $request)
    {
        $artists = Artist::orderBy('name')->get();
        $categories = Category::orderBy('category')->get();

        if ($request->isMethod('post')) {
            $request->validate([
                'title' => 'required|string|max:150',
                'artist_id' => 'required|integer',
                'category_id' => 'required|integer',
                'image' => 'required|file',
                'file' => 'required|file',
            ]);

            $imgFile = $request->file('image');
            $audioFile = $request->file('file');

            if (!str_starts_with((string) $imgFile->getClientMimeType(), 'image/')) {
                return back()->withErrors(['image' => 'Invalid image mime type.'])->withInput();
            }

            $imgName = time() . '_' . $imgFile->getClientOriginalName();
            $imgFile->move(public_path('uploads'), $imgName);

            $audioName = time() . '_' . $audioFile->getClientOriginalName();
            $audioFile->move(public_path('uploads'), $audioName);

            Song::create([
                'title' => trim($request->input('title')),
                'user_id' => auth()->id() ?? 1,
                'artist_id' => $request->input('artist_id'),
                'category_id' => $request->input('category_id'),
                'country' => $request->input('country', 'Việt Nam'),
                'image' => 'uploads/' . $imgName,
                'file' => 'uploads/' . $audioName,
                'slug' => Str::slug($request->input('title')),
                'featured' => (bool) $request->input('featured', false),
                'lyrics' => $request->input('lyrics'),
                'views' => 0,
            ]);

            return redirect('/admin/songs')->with('success', 'Song added successfully.');
        }

        return view('admin.songs-form', ['song' => null, 'artists' => $artists, 'categories' => $categories, 'mode' => 'add']);
    }

    public function editSong(Request $request, int $id)
    {
        $song = Song::findOrFail($id);
        $artists = Artist::orderBy('name')->get();
        $categories = Category::orderBy('category')->get();

        if ($request->isMethod('post')) {
            $request->validate([
                'title' => 'required|string|max:150',
                'artist_id' => 'required|integer',
                'category_id' => 'required|integer',
            ]);

            $song->title = trim($request->input('title'));
            $song->artist_id = $request->input('artist_id');
            $song->category_id = $request->input('category_id');
            $song->country = $request->input('country', $song->country);
            $song->featured = (bool) $request->input('featured', false);
            $song->lyrics = $request->input('lyrics');

            if ($request->hasFile('image')) {
                $imgFile = $request->file('image');
                $imgName = time() . '_' . $imgFile->getClientOriginalName();
                $imgFile->move(public_path('uploads'), $imgName);
                $song->image = 'uploads/' . $imgName;
            }
            if ($request->hasFile('file')) {
                $audioFile = $request->file('file');
                $audioName = time() . '_' . $audioFile->getClientOriginalName();
                $audioFile->move(public_path('uploads'), $audioName);
                $song->file = 'uploads/' . $audioName;
            }

            $song->save();
            return redirect('/admin/songs')->with('success', 'Song updated.');
        }

        return view('admin.songs-form', ['song' => $song, 'artists' => $artists, 'categories' => $categories, 'mode' => 'edit']);
    }

    public function deleteSong(Request $request, int $id)
    {
        $song = Song::findOrFail($id);
        if ($request->isMethod('post')) {
            $song->delete();
            return redirect('/admin/songs')->with('success', 'Song deleted.');
        }
        return view('admin.confirm-delete', ['itemName' => $song->title, 'backUrl' => '/admin/songs']);
    }

    // --- CATEGORIES ---
    public function categories()
    {
        $categories = Category::orderByDesc('id')->get();
        return view('admin.categories', compact('categories'));
    }

    public function addCategory(Request $request)
    {
        if ($request->isMethod('post')) {
            $data = $request->validate([
                'category' => 'required|string|max:30',
                'disabled' => 'nullable|boolean',
            ]);

            Category::create([
                'category' => trim($data['category']),
                'disabled' => (bool) ($data['disabled'] ?? false),
            ]);

            return redirect('/admin/categories')->with('success', 'Category added.');
        }

        return view('admin.categories-form', ['category' => null, 'mode' => 'add']);
    }

    public function editCategory(Request $request, int $id)
    {
        $category = Category::findOrFail($id);
        if ($request->isMethod('post')) {
            $data = $request->validate([
                'category' => 'required|string|max:30',
                'disabled' => 'nullable|boolean',
            ]);
            $category->category = trim($data['category']);
            $category->disabled = (bool) ($data['disabled'] ?? false);
            $category->save();

            return redirect('/admin/categories')->with('success', 'Category updated.');
        }
        return view('admin.categories-form', ['category' => $category, 'mode' => 'edit']);
    }

    public function deleteCategory(Request $request, int $id)
    {
        $category = Category::findOrFail($id);
        if ($request->isMethod('post')) {
            $category->delete();
            return redirect('/admin/categories')->with('success', 'Category deleted.');
        }
        return view('admin.confirm-delete', ['itemName' => $category->category, 'backUrl' => '/admin/categories']);
    }

    // --- ARTISTS ---
    public function artists()
    {
        $artists = Artist::orderByDesc('id')->get();
        return view('admin.artists', compact('artists'));
    }

    public function addArtist(Request $request)
    {
        if ($request->isMethod('post')) {
            $request->validate(['name' => 'required|string|max:100']);
            $imagePath = 'uploads/artist_nova.jpg';
            if ($request->hasFile('image')) {
                $img = $request->file('image');
                $name = time() . '_' . $img->getClientOriginalName();
                $img->move(public_path('uploads'), $name);
                $imagePath = 'uploads/' . $name;
            }
            Artist::create([
                'name' => trim($request->input('name')),
                'bio' => $request->input('bio', ''),
                'user_id' => auth()->id() ?? 1,
                'image' => $imagePath,
            ]);
            return redirect('/admin/artists')->with('success', 'Artist added.');
        }
        return view('admin.artists-form', ['artist' => null, 'mode' => 'add']);
    }

    public function editArtist(Request $request, int $id)
    {
        $artist = Artist::findOrFail($id);
        if ($request->isMethod('post')) {
            $request->validate(['name' => 'required|string|max:100']);
            $artist->name = trim($request->input('name'));
            $artist->bio = $request->input('bio', '');
            if ($request->hasFile('image')) {
                $img = $request->file('image');
                $name = time() . '_' . $img->getClientOriginalName();
                $img->move(public_path('uploads'), $name);
                $artist->image = 'uploads/' . $name;
            }
            $artist->save();
            return redirect('/admin/artists')->with('success', 'Artist updated.');
        }
        return view('admin.artists-form', ['artist' => $artist, 'mode' => 'edit']);
    }

    public function deleteArtist(Request $request, int $id)
    {
        $artist = Artist::findOrFail($id);
        if ($request->isMethod('post')) {
            $artist->delete();
            return redirect('/admin/artists')->with('success', 'Artist deleted.');
        }
        return view('admin.confirm-delete', ['itemName' => $artist->name, 'backUrl' => '/admin/artists']);
    }

    // --- USERS ---
    public function users()
    {
        $users = User::orderByDesc('id')->get();
        return view('admin.users', compact('users'));
    }

    public function editUser(Request $request, int $id)
    {
        $user = User::findOrFail($id);
        if ($request->isMethod('post')) {
            $data = $request->validate([
                'username' => 'required|string|max:50',
                'email' => 'required|email',
                'role' => 'required|in:user,admin',
                'password' => 'nullable|string|min:3',
            ]);
            $user->username = $data['username'];
            $user->name = $data['username'];
            $user->email = $data['email'];
            $user->role = $data['role'];
            if (!empty($data['password'])) {
                $user->password = Hash::make($data['password']);
            }
            $user->save();
            return redirect('/admin/users')->with('success', 'User updated.');
        }
        return view('admin.users-form', compact('user'));
    }

    public function deleteUser(Request $request, int $id)
    {
        $user = User::findOrFail($id);
        if ($request->isMethod('post')) {
            $user->delete();
            return redirect('/admin/users')->with('success', 'User deleted.');
        }
        return view('admin.confirm-delete', ['itemName' => $user->email, 'backUrl' => '/admin/users']);
    }
}

