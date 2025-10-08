<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
class User extends Authenticatable
{
    use HasApiTokens,HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'nickname',
        'phone',
        'gender',
        'photo',
        'primary_language',
        'secondary_language',
        'dob',
        'role',
        'avatar',
        'wallet',
        'rate',
        'lat',
        'long',
        'audio_verify',
        'selfie_verify',
        'is_online',
        'is_blocked',
    ];

    protected $casts = [
        'dob' => 'date',
        'wallet' => 'float',
        'rate' => 'array',
        'audio_verify' => 'boolean',
        'selfie_verify' => 'boolean',
        'is_online' => 'boolean',
        'is_blocked' => 'boolean',
    ];

    protected $hidden = [
        'remember_token',
    ];
public function chatsSent()
{
    return $this->hasMany(Chat::class, 'sender_id');
}

// Chats received by this user
public function chatsReceived()
{
    return $this->hasMany(Chat::class, 'receiver_id');
}

public function chats()
{
    return $this->chatsSent()->with('sender', 'receiver')
               ->union($this->chatsReceived()->with('sender', 'receiver'));
}
    // Example relations for other tables
    public function posts()
    {
    return $this->hasMany(Post::class);
    }
    public function comments()
    {
            return  $this->hasMany(PostComment::class);

    }
    public function reels()
    {
        return $this->hasMany(Reel::class);
    }

    public function blockedUsers()
    {
        return $this->hasMany(BlockUser::class, 'user_id');
    }

    public function reportsMade()
    {
        return $this->hasMany(ReportUser::class, 'reporter_id');
    }

    public function reportsReceived()
    {
        return $this->hasMany(ReportUser::class, 'reported_id');
    }

    public function otps()
    {
        return $this->hasMany(Otp::class);
    }

    public function videoCallsMade()
    {
        return $this->hasMany(VideoCall::class, 'caller_id');
    }

    public function videoCallsReceived()
    {
        return $this->hasMany(VideoCall::class, 'receiver_id');
    }

    public function audioCallsMade()
    {
        return $this->hasMany(AudioCall::class, 'caller_id');
    }

    public function audioCallsReceived()
    {
        return $this->hasMany(AudioCall::class, 'receiver_id');
    }

    public function liveStreams()
    {
        return $this->hasMany(LiveStream::class);
    }

    public function liveComments()
    {
        return $this->hasMany(LiveComment::class);
    }

    public function liveLikes()
    {
        return $this->hasMany(LiveLike::class);
    }

    public function liveGifts()
    {
        return $this->hasMany(LiveGift::class);
    }

    public function liveViews()
    {
        return $this->hasMany(LiveViewer::class);
    }

    // Users this user is following
public function following()
{
    return $this->belongsToMany(User::class, 'follows', 'user_id', 'followed_user_id');
}

// Users following this user
public function followers()
{
    return $this->belongsToMany(User::class, 'follows', 'followed_user_id', 'user_id');
}
public function stories()
{
    return $this->hasMany(Story::class);
}

}
