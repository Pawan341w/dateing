<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Viewer extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id','content_id','content_type'
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }
    public function storys()
    {
        return $this->belongsTo(Story::class);
    }
    public function posts()
    {
return $this->belongsTo(Post::class);
    }
    public function reels()
    {
        return $this->belongsTo(Reel::class);
    }
}
