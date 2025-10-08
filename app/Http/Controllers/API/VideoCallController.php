<?php

namespace App\Http\Controllers\API;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Models\VideoCall;
use App\Events\CallRequested;
use App\Events\CallResponse;
use App\Events\CallEnded;
use Illuminate\Support\Facades\Validator;

class VideoCallController extends Controller
{


    /**
     * Request a video call
     */
    public function requestCall(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'receiver_id' => 'required|integer|exists:users,id',
                'channel_name'=>'required',
                'token'=>'required'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors()
                ], 422);
            }

            $callerId = auth()->id();
            $receiverId = $request->receiver_id;
            $token = $request->token;
            $channel_name = $request->channel_name;

            $call = VideoCall::create([
                'caller_id' => $callerId,
                'receiver_id' => $receiverId,
                'channel_name' => $channel_name,
                'token' => $token, // replace with real token logic
                'status' => 'pending',
                'started_at' => now(),
            ]);

            event(new CallRequested($call));

            return response()->json([
                'success' => true,
                'call' => $call
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to request call: '.$e->getMessage()
            ], 500);
        }
    }

    /**
     * Respond to a video call
     */
    public function respondCall(Request $request, $id)
    {
        try {
            $validator = Validator::make($request->all(), [
                'response' => 'required|in:accepted,rejected',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors()
                ], 422);
            }

            $call = VideoCall::findOrFail($id);

            if (!$call) {
            return response()->json([
                'status' => false,
                'message' => 'Call not found.',
            ], 404);
        }
            $call->update([
                'status' => $request->response,
            ]);

            event(new CallResponse($call));

            return response()->json([
                'success' => true,
                'call' => $call
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to respond call: '.$e->getMessage()
            ], 500);
        }
    }

    /**
     * End a call
     */
    public function endCall($id)
    {
        try {
            $call = VideoCall::findOrFail($id);
  if (!$call) {
            return response()->json([
                'status' => false,
                'message' => 'Call not found.',
            ], 404);
        }
            $call->update([
                'status' => 'ended',
                'ended_at' => now()
            ]);

            event(new CallEnded($call));

            return response()->json([
                'success' => true,
                'call' => $call
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to end call: '.$e->getMessage()
            ], 500);
        }
    }
}
