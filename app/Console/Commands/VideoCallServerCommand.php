<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Ratchet\MessageComponentInterface;
use Ratchet\ConnectionInterface;
use Ratchet\Server\IoServer;
use Ratchet\Http\HttpServer;
use Ratchet\WebSocket\WsServer;
use App\Models\User;

class VideoCallServerCommand extends Command implements MessageComponentInterface
{
    protected $signature = 'websocket:video-call';
    protected $description = 'Run the video call WebSocket server';

    protected $clients;         // All connections
    protected $userConnections; // userId => ConnectionInterface
    protected $connIds;         // connection hash => unique id
    protected $nextId;

    public function __construct()
    {
        parent::__construct();

        $this->clients = new \SplObjectStorage();
        $this->userConnections = [];
        $this->connIds = [];
        $this->nextId = 1;
    }

    public function handle()
    {
        $server = IoServer::factory(
            new HttpServer(
                new WsServer($this)
            ),
            8085
        );

        $this->info("VideoCallServer started on port 8085");
        $server->run();
    }

    public function onOpen(ConnectionInterface $conn)
    {
        $this->clients->attach($conn);

        // Assign a unique ID for logging
        $this->connIds[spl_object_hash($conn)] = $this->nextId;
        $id = $this->nextId;
        $this->nextId++;

        $this->info("New connection opened: {$id}");
    }

    public function onMessage(ConnectionInterface $from, $msg)
    {
        $data = json_decode($msg, true);
        if (!$data) return;

        switch ($data['type']) {

            case 'identify':
                $userId = $data['userId'];
                $this->userConnections[$userId] = $from;

                User::where('id', $userId)->update(['status' => 1]);

                $this->broadcastUserStatus($userId, 'online');
                break;

            case 'call_request':
                $toUser = $data['toUser'];
                if(isset($this->userConnections[$toUser])){
                    $this->userConnections[$toUser]->send(json_encode([
                        'type'=>'incoming_call',
                        'fromUserId'=> $data['fromUserId'],
                        'fromUser'=>$data['fromUser'],
                        'channel'=>$data['channel'],
                        'token'=>$data['token']
                    ]));
                }
                break;

            case 'call_response':
                $toUser = $data['toUser'];
                if(isset($this->userConnections[$toUser])){
                    $this->userConnections[$toUser]->send(json_encode([
                        'type'=>'call_response',
                        'fromUser'=>$data['fromUser'],
                        'response'=>$data['response'],
                        'channel'=>$data['channel']
                    ]));
                }
                break;

            case 'end_call':
                $toUser = $data['toUser'];
                if(isset($this->userConnections[$toUser])){
                    $this->userConnections[$toUser]->send(json_encode([
                        'type'=>'call_ended',
                        'fromUser'=>$data['fromUser']
                    ]));
                }
                break;
        }
    }

    public function onClose(ConnectionInterface $conn)
    {
        $hash = spl_object_hash($conn);
        $id = $this->connIds[$hash] ?? 'unknown';

        $this->clients->detach($conn);
        unset($this->connIds[$hash]);

        // Remove user connections
        foreach($this->userConnections as $userId => $c){
            if($c === $conn){
                User::where('id', $userId)->update(['status' => 0]);
                unset($this->userConnections[$userId]);
                $this->broadcastUserStatus($userId, 'offline');
            }
        }

        $this->info("Connection {$id} closed");
    }

    public function onError(ConnectionInterface $conn, \Exception $e)
    {
        $this->error("Error: {$e->getMessage()}");
        $conn->close();
    }

    private function broadcastUserStatus($userId, $status)
    {
        $user = User::find($userId, ['id','nickname']);

        $msg = json_encode([
            'type' => 'user_status',
            'user' => $user,
            'status' => $status
        ]);

        foreach($this->clients as $client){
            $client->send($msg);
        }
    }
}
