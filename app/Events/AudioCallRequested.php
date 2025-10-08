<?php

namespace App\Events;

use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use App\Models\AudioCall;

class AudioCallRequested implements ShouldBroadcast
{
    use Dispatchable, SerializesModels;

    public $call;

    public function __construct(AudioCall $call)
    {
        $this->call = $call;
    }

    public function broadcastOn()
    {
        return new PrivateChannel('user-' . $this->call->receiver_id);
    }

    public function broadcastAs()
    {
        return 'audio.call.requested';
    }
}
