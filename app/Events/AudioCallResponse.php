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
class AudioCallResponse
{
    use Dispatchable, InteractsWithSockets, SerializesModels;
public $audioCall;
    /**
     * Create a new event instance.
     */
    public function __construct(AudioCall $audioCall)
    {
        $this->audioCall = $audioCall;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */

    public function broadcastOn(): array
    {
        return ['user'.$this->audioCall->caller_id];
        // return [
        //     new PrivateChannel('channel-name'),
        // ];
    }

     public function broadcastAs()
    {
return 'audio.call.response';
    }
}
