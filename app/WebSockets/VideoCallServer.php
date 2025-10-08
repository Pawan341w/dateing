<?php

namespace App\WebSockets;

use Ratchet\MessageComponentInterface;
use Ratchet\ConnectionInterface;
use App\Models\User;
use App\Models\VideoCall;

class VideoCallServer implements MessageComponentInterface
{
    protected $clients;
    protected $userConnections = [];
    protected $connIds = [];
    protected $nextId = 1;

    public function __construct() {
        $this->clients = new \SplObjectStorage();
    }

    public function onOpen(ConnectionInterface $conn) {
        $this->clients->attach($conn);
        $this->connIds[spl_object_hash($conn)] = $this->nextId;
        $id = $this->nextId++;
        echo "New connection opened: {$id}\n";
    }

    public function onMessage(ConnectionInterface $from, $msg) {
        $data = json_decode($msg, true);
        if (!$data) return;

        switch ($data['type']) {

            // Identify user & send online users
            case 'identify':
                $userId = $data['userId'];
                $this->userConnections[$userId] = $from;
                User::where('id', $userId)->update(['is_online'=>1]);

                $onlineUsers = User::where('is_online',1)->get(['id','nickname']);
                $from->send(json_encode(['type'=>'online_users','users'=>$onlineUsers]));
                $this->broadcastUserStatus($userId,'online');
                break;

            // Call request
            case 'call_request':
                $toUser = $data['toUser'];
                $videoCall = VideoCall::create([
                    'caller_id' => $data['fromUserId'],
                    'receiver_id' => $toUser,
                    'channel_name' => $data['channel'],
                    'token' => $data['token'],
                    'status' => 'pending',
                    'started_at' => now()
                ]);

                if(isset($this->userConnections[$toUser])){
                    $this->userConnections[$toUser]->send(json_encode([
                        'type'=>'incoming_call',
                        'fromUserId'=>$data['fromUserId'],
                        'fromUser'=>$data['fromUser'],
                        'channel'=>$data['channel'],
                        'token'=>$data['token'],
                        'call_id'=>$videoCall->id
                    ]));
                }
                break;

            // Call response
            case 'call_response':
                $toUser = $data['toUser'];
                if(isset($data['call_id'])){
                    VideoCall::where('id',$data['call_id'])
                        ->update(['status'=>$data['response']==='accepted'?'accepted':'rejected']);
                }
                if(isset($this->userConnections[$toUser])){
                    $this->userConnections[$toUser]->send(json_encode([
                        'type'=>'call_response',
                        'fromUser'=>$data['fromUser'],
                        'response'=>$data['response'],
                        'channel'=>$data['channel'],
                        'call_id'=>$data['call_id']
                    ]));
                }
                break;

            // End call
            case 'end_call':
                $toUser = $data['toUser'];
                if(isset($data['call_id'])){
                    VideoCall::where('id',$data['call_id'])
                        ->update(['status'=>'ended','ended_at'=>now()]);
                }
                if(isset($this->userConnections[$toUser])){
                    $this->userConnections[$toUser]->send(json_encode([
                        'type'=>'call_ended',
                        'fromUser'=>$data['fromUser']
                    ]));
                }
                break;
        }
    }

    public function onClose(ConnectionInterface $conn) {
        $hash = spl_object_hash($conn);
        $id = $this->connIds[$hash] ?? 'unknown';
        $this->clients->detach($conn);
        unset($this->connIds[$hash]);

        foreach($this->userConnections as $userId => $c){
            if($c === $conn){
                User::where('id',$userId)->update(['is_online'=>0]);
                unset($this->userConnections[$userId]);
                $this->broadcastUserStatus($userId,'offline');
            }
        }

        echo "Connection {$id} closed\n";
    }

    public function onError(ConnectionInterface $conn, \Exception $e) {
        echo "Error: {$e->getMessage()}\n";
        $conn->close();
    }

    private function broadcastUserStatus($userId,$status){
        $user = User::find($userId,['id','nickname']);
        $msg = json_encode(['type'=>'user_status','user'=>$user,'status'=>$status]);
        foreach($this->clients as $client){
            $client->send($msg);
        }
    }
}
