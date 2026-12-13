<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Song extends Model
{
    protected $fillable = [
        'title', 'user_id', 'artist_id', 'category_id', 'country',
        'image', 'file', 'views', 'slug', 'featured', 'lyrics',
    ];

    protected function casts(): array
    {
        return ['featured' => 'boolean'];
    }

    public function artist()
    {
        return $this->belongsTo(Artist::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class)->latest();
    }

    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }
}

