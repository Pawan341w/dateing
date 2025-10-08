<?php

namespace App\Http\Controllers\Agora;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Helpers\AgoraHelper;
use Validator;
class AgoraController extends Controller
{
  public function getToken(Request $request)
{
    try {
        // ✅ Validate incoming request
        $validator = Validator::make($request->all(), [
            'channel' => 'required|string|max:255',
            'uid'     => 'required|integer|min:1',
        ]);
// return $request->uid;
        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        // ✅ Generate token using helper
        $token = AgoraHelper::generateToken(
            appId: env('AGORA_APP_ID'),
            appCertificate: env('AGORA_APP_CERTIFICATE'),
            channelName: $request->channel,
            uid: $request->uid
        );

        if (!$token) {
            return response()->json([
                'status'  => false,
                'message' => 'Failed to generate token.',
            ], 500);
        }

        // ✅ Return token as JSON
        return response()->json([
            'status' => true,
            'message' => 'Token generated successfully.',
            'data' => [
                'token'   => $token,
                'channel' => $request->channel,
                'uid'     => $request->uid,
            ],
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'status'  => false,
            'message' => 'Error: ' . $e->getMessage(),
        ], 500);
    }
}

}
