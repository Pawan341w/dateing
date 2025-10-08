<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Reel;
use App\Models\Post;
use App\Models\Story;
use App\Models\Viewer;
use Illuminate\Support\Facades\Storage;

class ContentController extends Controller
{
    // --------- Reels ---------
    public function createReel(Request $request){
        $request->validate([
            'type'=>'required|in:video,photo,text',
            'title'=>'nullable|string',
            'file_path'=>'nullable|string',
            'description'=>'nullable|string',
            'thumbnail'=>'nullable|string'
        ]);

        $reel = Reel::create(array_merge($request->all(), ['user_id'=>auth()->id()]));
        return response()->json(['success'=>true,'reel'=>$reel]);
    }

    public function editReel(Request $request, $id){
    $reel = Reel::findOrFail($id);

    $request->validate([
        'type'=>'nullable|in:video,photo,text',
        'title'=>'nullable|string',
        'file_path'=>'nullable|string',
        'description'=>'nullable|string',
        'thumbnail'=>'nullable|string'
    ]);

    // Delete old media if replaced
    if($request->filled('file_path') && $reel->file_path){
        Storage::disk('public')->delete(str_replace(url('/storage').'/', '', $reel->file_path));
    }

    if($request->filled('thumbnail') && $reel->thumbnail){
        Storage::disk('public')->delete(str_replace(url('/storage').'/', '', $reel->thumbnail));
    }

    // Only allow these fields to update
    $reel->update($request->only([
        'type','title','file_path','description','thumbnail'
    ]));

    return response()->json(['success'=>true,'reel'=>$reel]);
}


    public function deleteReel($id){
        $reel = Reel::findOrFail($id);

        // Delete media files
        if($reel->file_path){
            Storage::disk('public')->delete(str_replace(url('/storage').'/', '', $reel->file_path));
        }

        if($reel->thumbnail){
            Storage::disk('public')->delete(str_replace(url('/storage').'/', '', $reel->thumbnail));
        }

        $reel->delete();
        return response()->json(['success'=>true,'message'=>'Reel deleted']);
    }

    // --------- Posts ---------
    public function createPost(Request $request){
        $request->validate([
            'type'=>'required|in:video,photo,text,story',
            'content'=>'nullable|string',
            'file_path'=>'nullable|string',
            'thumbnail'=>'nullable|string'
        ]);

        $post = Post::create(array_merge($request->all(), ['user_id'=>auth()->id()]));
        return response()->json(['success'=>true,'post'=>$post]);
    }

   public function editPost(Request $request, $id){
    $post = Post::findOrFail($id);

    $request->validate([
        'type'=>'nullable|in:video,photo,text,story',
        'content'=>'nullable|string',
        'file_path'=>'nullable|string',
        'thumbnail'=>'nullable|string'
    ]);

    if($request->filled('file_path') && $post->file_path){
        Storage::disk('public')->delete(str_replace(url('/storage').'/', '', $post->file_path));
    }

    if($request->filled('thumbnail') && $post->thumbnail){
        Storage::disk('public')->delete(str_replace(url('/storage').'/', '', $post->thumbnail));
    }

    $post->update($request->only([
        'type','content','file_path','thumbnail'
    ]));

    return response()->json(['success'=>true,'post'=>$post]);
}

    public function deletePost($id){
        $post = Post::findOrFail($id);

        if($post->file_path){
            Storage::disk('public')->delete(str_replace(url('/storage').'/', '', $post->file_path));
        }

        if($post->thumbnail){
            Storage::disk('public')->delete(str_replace(url('/storage').'/', '', $post->thumbnail));
        }

        $post->delete();
        return response()->json(['success'=>true,'message'=>'Post deleted']);
    }

    // --------- Stories ---------
    public function createStory(Request $request){
        $request->validate([
            'type'=>'required|in:video,photo,text',
            'content'=>'nullable|string',
            'file_path'=>'nullable|string',
            'thumbnail'=>'nullable|string',
            'expires_at'=>'nullable|date'
        ]);

        $story = Story::create(array_merge($request->all(), ['user_id'=>auth()->id()]));
        return response()->json(['success'=>true,'story'=>$story]);
    }

  public function editStory(Request $request, $id){
    $story = Story::findOrFail($id);

    $request->validate([
        'type'=>'nullable|in:video,photo,text',
        'content'=>'nullable|string',
        'file_path'=>'nullable|string',
        'thumbnail'=>'nullable|string',
        'expires_at'=>'nullable|date'
    ]);

    if($request->filled('file_path') && $story->file_path){
        Storage::disk('public')->delete(str_replace(url('/storage').'/', '', $story->file_path));
    }

    if($request->filled('thumbnail') && $story->thumbnail){
        Storage::disk('public')->delete(str_replace(url('/storage').'/', '', $story->thumbnail));
    }

    $story->update($request->only([
        'type','content','file_path','thumbnail','expires_at'
    ]));

    return response()->json(['success'=>true,'story'=>$story]);
}


    public function deleteStory($id){
        $story = Story::findOrFail($id);

        if($story->file_path){
            Storage::disk('public')->delete(str_replace(url('/storage').'/', '', $story->file_path));
        }

        if($story->thumbnail){
            Storage::disk('public')->delete(str_replace(url('/storage').'/', '', $story->thumbnail));
        }

        $story->delete();
        return response()->json(['success'=>true,'message'=>'Story deleted']);
    }
}
