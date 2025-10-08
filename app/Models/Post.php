<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id','is_trending','music_id','type','content','file_path','thumbnail','view_count'
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function likes(){
        return $this->hasMany(PostLike::class);
    }

    public function comments(){
        return $this->hasMany(PostComment::class);
    }

    public function viewers(){
        return $this->hasMany(Viewer::class, 'content_id')->where('content_type','post');
    }

    public function music()
{
    return $this->belongsTo(Music::class, 'music_id');
}
}
