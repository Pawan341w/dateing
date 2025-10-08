<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Reel;
use App\Models\Follow;
use Illuminate\Http\Request;

class ReelController extends Controller
{
    public function index(Request $request)
{
    $userId = auth()->user()->id;
    $filter = $request->get('filter', 'all');
   $limit = $request->get('limit',20);

    $query = Reel::with([
        'user:id,name,photo',
        'likes',
        'comments.user',
        'comments.replies.user',
        'viewers',
        'music'
    ])
    ->orderBy('view_count', 'desc')
    ->latest();

    if ($filter === 'following' && $userId) {
        $followingIds = Follow::where('followed_user_id', $userId)->pluck('followed_user_id');
        $query->whereIn('user_id', $followingIds);
    }

    $reels = $query->paginate($limit);

    $data = $reels->map(function($reel) use ($userId){
        return [
            'id' => $reel->id,
            'title' => $reel->title,
            'type' => $reel->type,
            'file_path' => $reel->file_path ? url($reel->file_path) : null,
            'thumbnail' => $reel->thumbnail ? url($reel->thumbnail) : null,
            'description' => $reel->description,
            'view_count' => $reel->view_count,
            'like_count' => $reel->likes->count(),
            'comment_count' => $reel->comments->count(),
            'is_liked' => $userId ? $reel->likes->contains('user_id', $userId) : false,
            'music'=>$reel->music,
            'user' => [
                'id' => $reel->user->id,
                'name' => $reel->user->name,
                'photo' => $reel->user->photo ? url('uploads/'.$reel->user->photo) : null,
            ],
            'comments' => $reel->comments->map(function($comment) {
                return [
                    'id' => $comment->id,
                    'user' => [
                        'id' => $comment->user->id,
                        'name' => $comment->user->name,
                        'photo' => $comment->user->photo ? url('uploads/'.$comment->user->photo) : null,
                    ],
                    'comment' => $comment->comment,
                    'replies' => $comment->replies->map(function($reply){
                        return [
                            'id' => $reply->id,
                            'user' => [
                                'id' => $reply->user->id,
                                'name' => $reply->user->name,
                                'photo' => $reply->user->photo ? url('uploads/'.$reply->user->photo) : null,
                            ],
                            'reply' => $reply->reply
                        ];
                    }),
                ];
            }),
        ];
    });

    return response()->json([
        'success' => true,
        'filter' => $filter,
        'pagination' => [
            'current_page' => $reels->currentPage(),
            'last_page' => $reels->lastPage(),
            'per_page' => $reels->perPage(),
            'total' => $reels->total(),
        ],
        'data' => $data
    ]);
}

}
