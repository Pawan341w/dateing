<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Story;
use App\Models\Follow;
use Illuminate\Http\Request;

class StoryController extends Controller
{
    public function index(Request $request)
    {
        $userId = auth()->user()->id;
        $limit = $request->get('limit', 20);
        $last24Hours = now()->subDay();

        $transformStory = function($story) use ($userId) {
           $isSeen = $story->viewers()
                        ->where('user_id', $userId)
                        ->exists();
            return [
                'id' => $story->id,
                'title' => $story->title ?? null,
                'type' => $story->type,
                'content' => $story->content,
                'file_path' => $story->file_path ? url($story->file_path) : null,
                'thumbnail' => $story->thumbnail ? url($story->thumbnail) : null,
                'view_count' => $story->view_count,
                'like_count' => $story->likes->count(),
                  'is_seen' => $isSeen,
                'likes' => $story->likes,
                'comment_count' => $story->comments->count(),
                'is_liked' => $story->likes->contains('user_id', $userId),
                'music' => $story->music,
                'user' => [
                    'id' => $story->user->id,
                    'name' => $story->user->name,
                    'photo' => $story->user->photo ? url('uploads/'.$story->user->photo) : null,
                ],
                'comments' => $story->comments->map(function($comment) use ($userId) {
                    return [
                        'id' => $comment->id,
                        'comment' => $comment->comment,
                        'user' => [
                            'id' => $comment->user->id,
                            'name' => $comment->user->name,
                            'photo' => $comment->user->photo ? url('uploads/'.$comment->user->photo) : null,
                        ],
                        'is_liked' => $comment->likes->contains('user_id', $userId),
                        'replies' => $comment->replies->map(function($reply) use ($userId) {
                            return [
                                'id' => $reply->id,
                                'reply' => $reply->reply,
                                'user' => [
                                    'id' => $reply->user->id,
                                    'name' => $reply->user->name,
                                    'photo' => $reply->user->photo ? url('uploads/'.$reply->user->photo) : null,
                                ],
                                'is_liked' => $reply->likes->contains('user_id', $userId),
                            ];
                        }),
                    ];
                }),
            ];
        };

        // 1. My stories
        $myStories = Story::with([
            'user:id,name,photo',
            'likes',
            'comments.user',
            'comments.likes',
            'comments.replies.user',
            'comments.replies.likes',
            'viewers',
            'music'
        ])
        ->where('user_id', $userId)
        ->where('created_at', '>=', $last24Hours)
        ->orderBy('view_count', 'desc')
        ->latest()
        ->limit($limit)
        ->get()
        ->map($transformStory);

       // 2. All users stories (only followers)
$followerIds = Follow::where('followed_user_id', $userId)
                ->with('follower') // relation load
                ->get()
                ->pluck('follower.id');

                // return $followerIds;
$allStories = Story::with([
    'user:id,name,photo',
    'likes',
    'comments.user',
    'comments.likes',
    'comments.replies.user',
    'comments.replies.likes',
    'viewers',
    'music'
])
->whereIn('user_id', $followerIds) // only followers
->where('created_at', '>=', now()->subDay())
->orderBy('view_count', 'desc')
->latest()
->limit($limit)
->get()
->map($transformStory);


        return response()->json([
            'success' => true,
            'my_stories' => $myStories,
            'all_users' => $allStories,
        ]);
    }
}
