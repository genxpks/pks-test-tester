<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    protected $fillable = ['song_id', 'user_id', 'user_name', 'comment'];

    public function song()
    {
        return $this->belongsTo(Song::class);
    }
}

