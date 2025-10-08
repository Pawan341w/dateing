<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Story extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id','is_trending','music_id','type','content','file_path','thumbnail','expires_at','view_count'
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function viewers(){
        return $this->hasMany(Viewer::class, 'content_id')->where('content_type','story');
    }

     public function comments()
    {
        return $this->hasMany(StoryComment::class, 'story_id');
    }

    public function likes()
    {
        return $this->hasMany(StoryLike::class, 'story_id');
    }
     public function music()
{
    return $this->belongsTo(Music::class, 'music_id');
}
}
