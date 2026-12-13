<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['category', 'disabled'];

    protected function casts(): array
    {
        return ['disabled' => 'boolean'];
    }

    public function songs()
    {
        return $this->hasMany(Song::class);
    }
}

