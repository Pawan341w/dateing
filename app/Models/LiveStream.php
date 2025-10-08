<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LiveStream extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'title', 'channel_name', 'token', 'theme', 'status', 'started_at', 'ended_at'
    ];

    // Streamer
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Viewers
    public function viewers()
    {
        return $this->hasMany(LiveViewer::class);
    }

    // Comments
    public function comments()
    {
        return $this->hasMany(LiveComment::class);
    }

    // Likes
    public function likes()
    {
        return $this->hasMany(LiveLike::class);
    }

    // Gifts
    public function gifts()
    {
        return $this->hasMany(LiveGift::class);
    }
}
