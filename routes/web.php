<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ApiController;
use App\Http\Controllers\ArtistController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MusicController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', [HomeController::class, 'index']);
Route::get('/home', [HomeController::class, 'index']);
Route::get('/music', [MusicController::class, 'index']);
Route::get('/search', [MusicController::class, 'search']);
Route::get('/category/{name}', [MusicController::class, 'category']);
Route::get('/artists', [ArtistController::class, 'index']);
Route::get('/artist', [ArtistController::class, 'index']);
Route::get('/artist/{id}', [ArtistController::class, 'show']);
Route::get('/artist-detail/{id}', [ArtistController::class, 'show']);
Route::get('/music-playing/{slug}', [MusicController::class, 'show']);
Route::get('/song/{slug}', [MusicController::class, 'show']);
Route::get('/download/{slug}', [MusicController::class, 'download']);
Route::get('/about', [HomeController::class, 'about']);
Route::match(['get', 'post'], '/contact', [HomeController::class, 'contact']);

// Auth routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);
Route::get('/logout', [AuthController::class, 'logout']);

// User interaction routes
Route::get('/favorites', [FavoriteController::class, 'index']);
Route::post('/favorites/toggle', [FavoriteController::class, 'toggle']);
Route::post('/songs/{slug}/comments', [CommentController::class, 'store']);
Route::get('/profile', [ProfileController::class, 'edit']);
Route::post('/profile', [ProfileController::class, 'update']);

// Admin routes
Route::prefix('admin')->middleware('admin')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard']);
    Route::get('/songs', [AdminController::class, 'songs']);
    Route::match(['get', 'post'], '/songs/add', [AdminController::class, 'addSong']);
    Route::match(['get', 'post'], '/songs/edit/{id}', [AdminController::class, 'editSong']);
    Route::match(['get', 'post'], '/songs/delete/{id}', [AdminController::class, 'deleteSong']);

    Route::get('/categories', [AdminController::class, 'categories']);
    Route::match(['get', 'post'], '/categories/add', [AdminController::class, 'addCategory']);
    Route::match(['get', 'post'], '/categories/edit/{id}', [AdminController::class, 'editCategory']);
    Route::match(['get', 'post'], '/categories/delete/{id}', [AdminController::class, 'deleteCategory']);

    Route::get('/artists', [AdminController::class, 'artists']);
    Route::match(['get', 'post'], '/artists/add', [AdminController::class, 'addArtist']);
    Route::match(['get', 'post'], '/artists/edit/{id}', [AdminController::class, 'editArtist']);
    Route::match(['get', 'post'], '/artists/delete/{id}', [AdminController::class, 'deleteArtist']);

    Route::get('/users', [AdminController::class, 'users']);
    Route::match(['get', 'post'], '/users/edit/{id}', [AdminController::class, 'editUser']);
    Route::match(['get', 'post'], '/users/delete/{id}', [AdminController::class, 'deleteUser']);
});

// REST API v1 routes
Route::prefix('api/v1')->group(function () {
    Route::get('/songs', [ApiController::class, 'songs']);
    Route::get('/songs/{slug}', [ApiController::class, 'song']);
    Route::get('/categories', [ApiController::class, 'categories']);
    Route::get('/artists', [ApiController::class, 'artists']);
});
