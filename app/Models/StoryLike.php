<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StoryLike extends Model
{
    use HasFactory;

    protected $fillable = [
        'story_id',
        'user_id',
    ];

    /**
     * Relationship: A like belongs to a story.
     */
    public function story()
    {
        return $this->belongsTo(Story::class);
    }

    /**
     * Relationship: A like belongs to a user.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
