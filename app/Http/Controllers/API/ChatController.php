<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Chat;
use App\Events\ChatSent;
use Illuminate\Support\Facades\Storage;

class ChatController extends Controller
{
    // public function __construct()
    // {
    //     $this->middleware('auth:sanctum');
    // }

    // Send a chat message
    public function sendMessage(Request $request)
    {
        try {
            $request->validate([
                'receiver_id' => 'required|integer|exists:users,id',
                'type' => 'required|in:text,image,sticker,emoji',
                'message' => 'nullable|string',
                'image' => 'nullable|image|max:2048',
                'metadata' => 'nullable|array',
            ]);

            $data = [
                'sender_id' => auth()->id(),
                'receiver_id' => $request->receiver_id,
                'type' => $request->type,
                'message' => $request->message ?? null,
                'metadata' => $request->metadata ?? null,
                'status' => 'sent',
            ];

            // Handle image upload
            if($request->hasFile('image')){
                $path = $request->file('image')->store('chats','public');
                $data['image'] = Storage::url($path); // Return full URL
            }

            $chat = Chat::create($data);

            // Broadcast event to receiver
            event(new ChatSent($chat));

            return response()->json(['success'=>true,'chat'=>$chat],201);

        } catch (\Exception $e){
            return response()->json(['success'=>false,'message'=>$e->getMessage()],500);
        }
    }

    // Fetch chat messages between authenticated user and another user
    public function fetchMessages(Request $request, $receiverId)
    {
        $userId = auth()->id();

        $chats = Chat::where(function($q) use($userId,$receiverId){
            $q->where('sender_id',$userId)->where('receiver_id',$receiverId);
        })->orWhere(function($q) use($userId,$receiverId){
            $q->where('sender_id',$receiverId)->where('receiver_id',$userId);
        })->orderBy('created_at','asc')->get();

        return response()->json(['success'=>true,'chats'=>$chats]);
    }

    // Mark messages as seen
    public function markAsSeen(Request $request, $senderId)
    {
        $userId = auth()->id();

        Chat::where('sender_id',$senderId)
            ->where('receiver_id',$userId)
            ->update(['status'=>'seen']);

        return response()->json(['success'=>true,'message'=>'Messages marked as seen']);
    }

    // List recent chats with last message per conversation
    public function recentChats()
    {
        $userId = auth()->id();

        $chats = Chat::where('sender_id',$userId)
            ->orWhere('receiver_id',$userId)
            ->orderBy('created_at','desc')
            ->get()
            ->groupBy(function($chat) use($userId){
                return $chat->sender_id == $userId ? $chat->receiver_id : $chat->sender_id;
            })
            ->map(function($group){
                return $group->first();
            })
            ->values();

        return response()->json(['success'=>true,'chats'=>$chats]);
    }
}
