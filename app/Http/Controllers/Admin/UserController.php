<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Notification;

class UserController extends Controller
{
    // List all users
    public function index()
    {
        $users = User::withCount([
                        'posts',
                        'reels',
                        'followers',
                        'following',
                        'liveViews as total_views',
                        'liveLikes as total_likes'
                    ])
                    ->orderByDesc('total_views')
                    ->get();

        return view('admin.users.index', compact('users'));
    }

    // Add wallet
   public function addWallet(Request $request, User $user)
{
    $request->validate(['amount' => 'required|numeric|min:0']);

    $user->wallet += $request->amount;
    $user->save();

    // Notification helper
    notifyAdminAction($user->id, "Wallet added ₹{$request->amount}", "Wallet added ₹{$request->amount}");

    // Return JSON response with updated amount
    return response()->json([
        'success' => true,
        'message' => 'Wallet updated successfully.',
        'amount' => $user->wallet,
    ]);
}

// Toggle block/unblock
public function toggleStatus(User $user)
{
    $user->is_blocked = !$user->is_blocked;
    $user->save();

    notifyAdminAction(
        $user->id,
        $user->is_blocked ? "User blocked" : "User unblocked",
        $user->is_blocked ? "User blocked" : "User unblocked"
    );

    // Return JSON response with updated status
    return response()->json([
        'success' => true,
        'message' => 'User status updated.',
        'is_blocked' => $user->is_blocked,
    ]);
}


    // Show single user details
   public function show(User $user)
{


    $user->load([
        'posts' => function ($query) {
            $query->with(['likes.user', 'comments.user']);
        },
 'chatsSent.sender',
        'chatsSent.receiver',
        'chatsReceived.sender',
        'chatsReceived.receiver'
,
        'reels' => function ($query) {
            $query->with(['likes.user', 'comments.user']);
        },
        'stories' => function ($query) {
            $query->with(['likes.user', 'comments.user', 'viewers.user']);
        },

        'followers',
        'following',
        'liveViews',
        'liveLikes',
    ])
    ->loadCount([
        'posts',
        'reels',
        'stories',
        'followers',
        'following',
        'liveViews as total_views',
        'liveLikes as total_likes',
    ]);
  $chats = $user->chatsSent->merge($user->chatsReceived)
                  ->sortByDesc('created_at')
                  ->take(10);
    // return $user;
    return view('admin.users.show', compact('user','chats'));
}



    // Reels page
    public function reels(User $user)
    {
        $reels = $user->reels()->latest()->get();
        return view('admin.users.reels', compact('user','reels'));
    }

    public function viewReel(User $user, $reelId)
    {
        $reel = $user->reels()->findOrFail($reelId);
        return view('admin.users.view-reel', compact('user','reel'));
    }

    // Posts page
    public function posts(User $user)
    {
        $posts = $user->posts()->latest()->get();
        return view('admin.users.posts', compact('user','posts'));
    }

    public function viewPost(User $user, $postId)
    {
        $post = $user->posts()->findOrFail($postId);
        return view('admin.users.view-post', compact('user','post'));
    }

  public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'nickname' => 'nullable|string|max:255',
        'phone' => 'required|string|max:20|unique:users,phone',
        'gender' => 'required|in:male,female,other',
        'photo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',

        'dob' => 'required|date',
        'wallet' => 'required|numeric|min:0',
        'rate' => 'required|json',  // expects JSON string

        'audio_verify' => 'required|boolean',
        'selfie_verify' => 'required|boolean',
        'is_online' => 'nullable|boolean',
        'is_blocked' => 'nullable|boolean',
    ]);

    $user = new User();
    $user->name = $request->name;
    $user->nickname = $request->nickname;
    $user->phone = $request->phone;
    $user->gender = $request->gender;

    $user->dob = $request->dob;
    $user->wallet = $request->wallet;

    // Since rate is JSON string, decode and save it as json
    $user->rate = json_decode($request->rate, true);


    $user->audio_verify = $request->audio_verify;
    $user->selfie_verify = $request->selfie_verify;
    $user->is_online = $request->is_online ?? false;
    $user->is_blocked = $request->is_blocked ?? false;

    // Handle photo upload
    if ($request->hasFile('photo')) {
        $file = $request->file('photo');
        $filename = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('uploads'), $filename);
        $user->photo = $filename;
    }

    $user->save();

    // Optionally, notify admin here if needed
    // $this->createAdminNotification("New user {$user->name} created by admin.");

    return response()->json([
        'success' => true,
        'message' => 'User created successfully.',
        'user' => $user,
    ]);
}



// Notification helper
protected function createAdminNotification($message)
{
    \App\Models\Notification::create([
        'type' => 'admin',
        'message' => $message,
        'created_at' => now(),
    ]);
}


}
