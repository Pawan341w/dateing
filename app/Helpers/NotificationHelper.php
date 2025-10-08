<?php

namespace App\Helpers;

use App\Models\Notification;

class NotificationHelper
{
    /**
     * Create a notification for a user
     *
     * @param int $userId
     * @param string $type
     * @param string $message
     * @return Notification
     */
    public static function create($userId, $type, $message)
    {
        return Notification::create([
            'user_id' => $userId,
            'type' => $type,
            'message' => $message
        ]);
    }
}
