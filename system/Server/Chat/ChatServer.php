<?php

namespace System\Server\Chat;

use Swoole\WebSocket\Server;
use Swoole\Http\Request;
use System\Server\Handler\MessageHandler;
use System\Server\Handler\ConnectionHandler;
use System\Server\Utils\MySQLPool;
use Swoole\Timer;
use Swoole\Coroutine;
use Swoole\Table;
class ChatServer
{
    protected Server $server;
    protected Table $connectionsTable;
    protected Table $floodTable;
    protected Table $userConnectionsCount;
    protected $config;
    protected $mysqlPool;
    protected $connectionHandler;
    protected $messageHandler;

    public function __construct()
    {
        $this->config = require ROOT_PATH . DIRECTORY_SEPARATOR . 'system' . DIRECTORY_SEPARATOR . 'Server' . DIRECTORY_SEPARATOR . 'Config' . DIRECTORY_SEPARATOR . 'Config.php';
        $serverConfig = $this->config['server'];

        $this->server = new Server(
            $serverConfig['host'],
            $serverConfig['port'],
            $serverConfig['mode'],
            $serverConfig['sock_type']
        );

        // Áp dụng các cấu hình Swoole
        if (isset($this->config['swoole'])) {
            $this->server->set($this->config['swoole']);
        }

        $this->connectionsTable = new Table(10000);
        $this->connectionsTable->column('user_id', Table::TYPE_STRING, 64);    
        $this->connectionsTable->column('device_id', Table::TYPE_STRING, 64);
        $this->connectionsTable->column('fd', Table::TYPE_INT, 8);
        $this->connectionsTable->column('last_activity', Table::TYPE_INT, 8);
        $this->connectionsTable->create();


        $this->floodTable = new Table(10000);
        $this->floodTable->column('count', Table::TYPE_INT, 4);
        $this->floodTable->column('last_time', Table::TYPE_INT, 8);
        $this->floodTable->create();

        $this->userConnectionsCount = new Table(1024);
        $this->userConnectionsCount->column('count', Table::TYPE_INT, 4);
        $this->userConnectionsCount->create();

        $this->server->on('Start', [$this, 'onStart']);
        $this->server->on('Open', [$this, 'onOpen']);
        $this->server->on('Message', [$this, 'onMessage']);
        $this->server->on('Close', [$this, 'onClose']); 

        $this->server->on('Task', [$this, 'onTask']);
        $this->server->on('Finish', [$this, 'onFinish']);
        $this->server->on('WorkerStart', [$this, 'onWorkerStart']);
    }

    public function start()
    {
        $this->server->start();
    }

    public function onStart($server)
    {
        echo "Swoole server started at {$this->config['server']['host']}:{$this->config['server']['port']}\n";
    }

    public function onOpen(Server $server, Request $request)
    {
        if ($this->connectionHandler) {
            $this->connectionHandler->onOpen($server, $request);
        } else {
            echo "ConnectionHandler chưa được khởi tạo.\n";
            $server->disconnect($request->fd);
        }
    }

    public function onMessage(Server $server, $frame)
    {
        if ($this->messageHandler) {
            $this->messageHandler->onMessage($server, $frame);
        } else {
            echo "MessageHandler chưa được khởi tạo.\n";
            $server->push($frame->fd, json_encode(['error' => 'Server not ready']));
        }
    }

    public function onClose(Server $server, $fd)
    {
        if ($this->connectionHandler) {
            $this->connectionHandler->onClose($server, $fd);
        } else {
            echo "ConnectionHandler chưa được khởi tạo.\n";
        }
    }
    
    public function onTask($server, $taskId, $srcWorkerId, $data) {
        Coroutine::sleep(1);
        
            $result = [
                'fd' => $data['fd'],
                'message' => "Processed: " . $data['message'],
            ];
        
            return $result;
        
    }
    public function onWorkerStart($server, $workerId)
    {
        $this->mysqlPool = new MySQLPool($this->config['db'], 10);

        $this->connectionHandler = new ConnectionHandler(
            $this->connectionsTable,
            $this->floodTable,
            $this->userConnectionsCount,
            $this->mysqlPool
        );

        $this->messageHandler = new MessageHandler(
            $this->connectionsTable,
            $this->floodTable,
            $this->userConnectionsCount,
            $this->mysqlPool
        );

        if ($workerId == 0) {
            Timer::tick(60000, function() use ($server) {
                $now = time();
                $timeout = 600; // 600 seconds timeout (10 minutes)
    
                foreach ($server->connections as $fd) {
                    $row = $server->getClientInfo($fd);  // Lấy thông tin kết nối từ server
    
                    if ($row && isset($row['last_activity']) && ($now - $row['last_activity'] > $timeout)) {
                        if ($server->isEstablished($fd)) {
                            $server->disconnect($fd);
                            echo "Disconnected inactive connection: fd {$fd}, user_id {$row['user_id']}\n";
                        }
                    }
                }
            });
        }
    }

    public function onFinish($server, $taskId, $data)
    {
        if (isset($data['fd']) && $server->isEstablished($data['fd'])) {
            $server->push($data['fd'], json_encode([
                'type' => 'task_result',
                'result' => $data['message'],
            ]));
        }
        echo "Task #{$taskId} finished.\n";
    }

}
