<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReelCommentReply extends Model
{
    use HasFactory;

    protected $fillable = ['reel_comment_id','user_id','reply'];

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function comment(){
        return $this->belongsTo(ReelComment::class,'reel_comment_id');
    }
}
