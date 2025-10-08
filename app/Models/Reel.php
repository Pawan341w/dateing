<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reel extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id','is_trending','music_id','type','title','file_path','description','thumbnail','view_count'
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function likes(){
        return $this->hasMany(ReelLike::class);
    }

    public function comments(){
        return $this->hasMany(ReelComment::class);
    }

    public function viewers(){
        return $this->hasMany(Viewer::class, 'content_id')->where('content_type','reel');
    }
     public function music()
{
    return $this->belongsTo(Music::class, 'music_id');
}
}
