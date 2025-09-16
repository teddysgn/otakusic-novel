<?php

// src/Server/ChatServer.php
namespace System;
if (!defined('ROOT_PATH')) {
    define('ROOT_PATH', '/www/wwwroot/oninapp.com');
}
use Swoole\WebSocket\Server;
use Src\Handler\MessageHandler;
use Src\Handler\ConnectionHandler;

class ChatServer
{
    protected $server;
    protected $config;

    public function __construct()
    {
        $this->config = ROOT_PATH . DIRECTORY_SEPARATOR . 'system/server/config/config.php';

        // Tạo server với host, port, mode, sock_type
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

        // Đăng ký các sự kiện
        $this->server->on('Start', [$this, 'onStart']);
        $this->server->on('Open', [ConnectionHandler::class, 'onOpen']);
        $this->server->on('Message', [MessageHandler::class, 'onMessage']);
        $this->server->on('Close', [ConnectionHandler::class, 'onClose']);
    }

    public function start()
    {
        $this->server->start();
    }

    public function onStart($server)
    {
        echo "Swoole server started at {$this->config['server']['host']}:{$this->config['server']['port']}\n";
    }
}
