<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\AudioCall;
use App\Events\AudioCallRequested;
use App\Events\AudioCallResponse;
use App\Events\AudioCallEnded;
use Symfony\Contracts\Service\Attribute\Required;

class AudioCallController extends Controller
{


    // Request Audio Call
    public function requestCall(Request $request)
    {
        try {
            $request->validate(
                [
                    'receiver_id'=>'required|integer|exists:users,id',
                    'channel_name'=>'required',
                    'token'=>'required'
            ]);

            $callerId = auth()->id();
            $receiverId = $request->receiver_id;
            $token = $request->token;
            $channel_name= $request->channel_name;
            $call = AudioCall::create([
                'caller_id' => $callerId,
                'receiver_id' => $receiverId,
                'channel_name' => $channel_name,
                'token' => $token, // replace with real Agora token
                'status' => 'pending',
                'started_at' => now(),
            ]);

            event(new AudioCallRequested($call));

            return response()->json(['success'=>true,'call'=>$call],201);

        } catch (\Exception $e) {
            return response()->json(['success'=>false,'message'=>$e->getMessage()],500);
        }
    }

    // Respond to Audio Call
    public function respondCall(Request $request, $id)
    {
        try {
            $request->validate(['response'=>'required|in:accepted,rejected']);

            $call = AudioCall::findOrFail($id);
            if (!$call) {
            return response()->json([
                'status' => false,
                'message' => 'Call not found.',
            ], 404);
        }
            $call->update(['status'=>$request->response]);

            event(new AudioCallResponse($call));

            return response()->json(['success'=>true,'call'=>$call]);

        } catch (\Exception $e) {
            return response()->json(['success'=>false,'message'=>$e->getMessage()],500);
        }
    }

    // End Audio Call
    public function endCall($id)
    {
        try {
            $call = AudioCall::findOrFail($id);
            if (!$call) {
            return response()->json([
                'status' => false,
                'message' => 'Call not found.',
            ], 404);
        }
            $call->update(['status'=>'ended','ended_at'=>now()]);

            event(new AudioCallEnded($call));

            return response()->json(['success'=>true,'call'=>$call]);

        } catch (\Exception $e) {
            return response()->json(['success'=>false,'message'=>$e->getMessage()],500);
        }
    }
}
