<?php

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Models\GeneralSetting;

/**
 * Get follow data for a user
 *
 * @param int $userId       The user to get data for
 * @param int|null $currentUserId  The logged-in user ID (optional, defaults to Auth::id())
 * @return array
 */
function getFollowData($userId, $currentUserId = null)
{
    $user = User::find($userId);
    if (!$user) {
        return [
            'followers_count' => 0,
            'following_count' => 0,
            'followers' => collect(),
            'following' => collect(),
            'is_following' => false
        ];
    }

    $currentUserId = $currentUserId ?? Auth::id();

    $followers = $user->followers;
    $following = $user->following;

    $isFollowing = $currentUserId
        ? $user->followers()->where('users.id', $currentUserId)->exists()
        : false;

    return [
        'followers_count' => $followers->count(),
        'following_count' => $following->count(),
        'followers' => $followers,
        'following' => $following,
        'is_following' => $isFollowing
    ];
}

if(!function_exists('notifyAdminAction')){
    function notifyAdminAction($userId, $message,$type){
        \App\Models\Notification::create([
            'user_id' => $userId,
            'message' => $message,
            'type'=> $type,
            // 'admin_id' => auth()->id()
        ]);
    }
}

if(!function_exists('shortNumber')){
   function shortNumber($num) {
                    if ($num >= 1000000) return round($num / 1000000, 1) . 'M';
                    if ($num >= 1000) return round($num / 1000, 1) . 'K';
                    return $num;
                }
}


if (!function_exists('get_setting')) {
    function get_setting($key, $default = null) {
        static $settings = null;

        if ($settings === null) {
            $settings = GeneralSetting::pluck('value', 'key')->toArray();
        }

        return $settings[$key] ?? $default;
    }
}
