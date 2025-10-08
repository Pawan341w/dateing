<?php
namespace App\Helpers;

 use Peterujah\Agora\Agora;
use Peterujah\Agora\User;
use Peterujah\Agora\Roles;
use Peterujah\Agora\Builders\RtcToken;
use DateTime;
use DateTimeZone;

class AgoraHelper
{
    public static function generateToken($appId, $appCertificate, $channelName, $uid)
    {


// $channelName = $_GET['channel'];
// $uid = $_GET['uid'];
// $uidStr = $_GET['uid'];
$maxTokenLive = 3600;

// Generate privilege expiration timestamp (UTC)
$currentTimestamp = (new DateTime("now", new DateTimeZone('UTC')))->getTimestamp();
$privilegeExpiredTs = $currentTimestamp + $maxTokenLive;

// Initialize Agora client using environment variables
$client = new Agora(
  $appId,           // Set this in your environment
  $appCertificate  // Set this in your environment
);
$client->setExpiration($privilegeExpiredTs); // Agora Token expiration

// User using UID (int)
$user1 = (new User($uid))
  ->setPrivilegeExpire($privilegeExpiredTs)
  ->setChannel($channelName)
  ->setRole(Roles::RTC_PUBLISHER);

// Generate RTC token using legacy builder (AccessToken v007)
$token = RtcToken::buildTokenWithUid($client, $user1);
// echo 'Token with int UID: ' . $token1 . PHP_EOL;
    echo json_encode(['token' => $token]);
    }
}
