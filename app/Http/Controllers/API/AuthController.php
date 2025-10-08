<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Otp;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Exception;
use App\Helpers\OneSignalHelper;

class AuthController extends Controller
{
    /**
     * Send OTP to phone
     */
    public function sendOtp(Request $request)
    {
        try {
            $request->validate([
                'phone' => 'required|numeric|digits_between:10,10',
                'player_id'=>'required'
            ]);

            $otpCode = rand(100000, 999999);

           $otp = Otp::updateOrCreate(
    ['identifier' => $request->phone],
    [
        'otp' => $otpCode,
        'expires_at' => Carbon::now()->addMinutes(10),
        'is_used' => 0,
    ]
);

$otp->save();

 OneSignalHelper::send([
        'player_ids' => [$request->player_id],   // target specific device
        'title'      => 'OTP Verification',
        'message'    => "Your OTP code is: {$otpCode}",
        'data'       => [
            'type' => 'otp',
            'phone' => $request->phone,
        ]
    ]);

            // TODO: send OTP via SMS provider
            // SmsHelper::send($request->phone, "Your OTP is: $otpCode");

            return response()->json([
                'status' => 200,
                'message' => 'OTP sent successfully',
                'otp' => $otpCode // remove in production
            ]);

        } catch (Exception $e) {
            return response()->json([
                'status' => 500,
                'message' => 'Failed to send OTP',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Verify OTP & login or create user
     */
    public function verifyOtp(Request $request)
    {
        try {
            $request->validate([
                'phone' => 'required|numeric|digits_between:10,10',
                'otp' => 'required|numeric|digits_between:6,6',
            ]);

            $otp = Otp::where('identifier', $request->phone)
                ->where('otp', $request->otp)
                ->where('is_used', false)
                ->where('expires_at', '>=', now())
                ->first();

            if (!$otp) {
                return response()->json([
                    'status' => 422,
                    'message' => 'Invalid or expired OTP'
                ], 422);
            }


          $user = User::where('phone', $request->phone)->first();

if ($user) {
    $isNew = false;
} else {
    $user = User::create([
        'phone' => $request->phone,
        'name' => 'User' . Str::random(4),
        'nickname' => $request->nickname ?? 'User' . Str::random(4),
        'gender' => 'male',
        'role' => 'viewer',
    ]);
    $isNew = true;
}
            $otp->update(['is_used' => true,'user_id'=>$user->id]);

$token = $user->createToken('auth_token')->plainTextToken;

return response()->json([
    'status' => 200,
    'type'=>$isNew ?'registr':'login',
    'message' => $isNew ? 'Registration successful' : 'Login successful',
    'access_token' => $token,
    'token_type' => 'Bearer',
    'user' => $user,
]);


            $token = $user->createToken('auth_token')->plainTextToken;

            return response()->json([
                'status' => 200,
                'message' => 'OTP verified successfully',
                'access_token' => $token,
                'token_type' => 'Bearer',
                'user' => $user
            ]);

        } catch (Exception $e) {
            return response()->json([
                'status' => 500,
                'message' => 'OTP verification failed',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update additional user details
     */
  public function updateUserDetails(Request $request)
{
    try {
        $user = $request->user(); // Authenticated user

        $rules = [
            'name' => 'required|string|max:255',
            'nickname' => 'required|string|max:255',
            'gender' => 'required|in:male,female',
            'avatar' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048', // file validation
        ];

        if ($request->gender === 'female' && $request->role === 'taker') {
            $rules = array_merge($rules, [
                'photo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
                'primary_language' => 'required|string',
                'secondary_language' => 'required|string',
                'dob' => 'required|date',
                'wallet' => 'required|numeric',
                'rate' => 'required|array',
                'lat' => 'required|string',
                'long' => 'required|string',
                'audio_verify' => 'required|boolean',
                'selfie_verify' => 'required|boolean',
            ]);
        }

        $validated = $request->validate($rules);

        // Handle avatar upload
        if ($request->hasFile('avatar')) {
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
            $validated['avatar'] = $avatarPath;
        }

        // Handle photo upload
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('photos', 'public');
            $validated['photo'] = $photoPath;
        }

        $user->update($validated);

        return response()->json([
            'status' => 200,
            'message' => 'User details updated successfully',
            'user' => $user
        ]);

    } catch (Exception $e) {
        return response()->json([
            'status' => 500,
            'message' => 'Failed to update user details',
            'error' => $e->getMessage()
        ], 500);
    }
}


    /**
     * Logout
     */
    public function logout(Request $request)
    {
        try {
            $request->user()->currentAccessToken()->delete();

            return response()->json([
                'status' => 200,
                'message' => 'Logged out successfully'
            ]);

        } catch (Exception $e) {
            return response()->json([
                'status' => 500,
                'message' => 'Logout failed',
                'error' => $e->getMessage()
            ], 500);
        }
    }

public function onlineuser(Request $request)
{
    try {
        $userid = auth()->id();

        // Get users where is_online = true and id != current user
        $users = User::where('is_online', true)
                     ->where('id', '!=', $userid)
                     ->select('id', 'name', 'phone')
                     ->get();

        return response()->json([
            'status' => 200,
            'success' => true,
            'users' => $users
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'status' => 500,
            'success' => false,
            'message' => 'Failed to fetch online users: '.$e->getMessage()
        ]);
    }
}


}
