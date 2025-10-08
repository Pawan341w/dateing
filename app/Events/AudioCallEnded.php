<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use App\Models\AudioCall;

class AudioCallEnded
{
    use Dispatchable, InteractsWithSockets, SerializesModels;
 public $call;
    /**
     * Create a new event instance.
     */
    public function __construct(AudioCall $call)
    {
        $this->call = $call;
    }





    public function broadcastAs()
    {
        return 'audio_call.ended';
    }
    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return ['user'.$this->call->receiver_id];
        // return [
        //     new PrivateChannel('channel-name'),
        // ];
    }
}
