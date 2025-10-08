<?php
namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Queue\SerializesModels;
use App\Models\VideoCall;

class CallRequested implements ShouldBroadcast
{
    use InteractsWithSockets, SerializesModels;

    public $call;

    public function __construct(VideoCall $call)
    {
        $this->call = $call;
    }

    public function broadcastOn()
    {
        return ['user-'.$this->call->receiver_id];
    }

    public function broadcastAs()
    {
        return 'call.requested';
    }
}
