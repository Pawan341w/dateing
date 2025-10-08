<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use Ratchet\Http\HttpServer;
use Ratchet\Server\IoServer;
use Ratchet\WebSocket\WsServer;
use App\WebSockets\VideoCallServer;

class WebSocketServer extends Command
{
    protected $signature = 'websocket:start';
    protected $description = 'Start WebSocket server';

    public function handle()
    {
        $server = IoServer::factory(
            new HttpServer(
                new WsServer(
                    new VideoCallServer()
                )
            ),
            8086
        );

        $this->info("WebSocket server started on ws://127.0.0.1:8085");
        $server->run();
    }
}
