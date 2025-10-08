<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Music extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'artist',
        'file_path',
        'is_trending',
        'is_love',
        'is_sad',
        'is_party'
    ];

    public function reels()
    {
        return $this->hasMany(Reel::class);
    }

    public function posts()
    {
        return $this->hasMany(Post::class);
    }
    public function storys()
    {
        return $this->hasMany(Story::class);
    }

}
