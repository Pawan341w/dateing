<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class OneSignalHelper
{
    /**
     * Send a push notification via OneSignal
     *
     * @param array $data
     * Example:
     * [
     *   'title' => 'New Message',
     *   'message' => 'You have a new chat',
     *   'player_ids' => ['abcd1234'], // optional
     *   'img' => 'https://example.com/icon.png', // optional
     *   'url' => 'https://example.com', // optional
     *   'data' => ['type' => 'chat', 'chat_id' => 101] // optional
     * ]
     */
    public static function send(array $data): bool
    {
       $onesignal   = json_decode(get_setting('onesignal'),true);

$appId = $onesignal[0];
$restKey = $onesignal[1];
$site    = get_setting('site_name');
$baseUrl = get_setting('base_url');


        if (empty($appId) || empty($restKey)) {
            Log::error("OneSignal config missing");
            return false;
        }

        $payload = [
            'app_id'  => $appId,
            'headings' => ['en' => $data['title'] ?? $site],
            'contents' => ['en' => $data['message'] ?? 'New Notification'],
            'small_icon' => 'ic_stat_onesignal_default',
            'large_icon' => $data['img'] ?? $baseUrl . '/images/icon.png',
            'url' => $data['url'] ?? $baseUrl,
            'data' => $data['data'] ?? [],
            'ios_sound' => 'default',
            'android_sound' => 'default',
            'android_channel_id'=> "ca9b478f-d513-458c-a43c-ee445370de3d"
,        ];

        // Target specific users or send to all
        if (!empty($data['player_ids'])) {
            $payload['include_player_ids'] = $data['player_ids'];
        } else {
            $payload['included_segments'] = ['All'];
        }

        // Send notification
        $response = Http::withHeaders([
            'Authorization' => 'Basic ' . $restKey,
            'Content-Type' => 'application/json; charset=utf-8',
        ])->post("https://onesignal.com/api/v1/notifications", $payload);

        Log::info("OneSignal Request", $payload);
        Log::info("OneSignal Response", $response->json());

        return $response->successful();
    }
}
