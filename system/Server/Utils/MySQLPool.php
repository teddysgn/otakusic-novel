<?php

// src/Server/Utils/MySQLPool.php
namespace System\Server\Utils;

use Swoole\Coroutine\Channel;
use PDO;
use PDOException;

class MySQLPool
{
    private $pool;
    private $size;
    private $dbConfig;

    public function __construct($dbConfig, $size = 10)
    {
        $this->size = $size;
        $this->dbConfig = $dbConfig;
        $this->pool = new Channel($size);
        for ($i = 0; $i < $size; $i++) {
            $pdo = $this->createConnection();
            if ($pdo) {
                $this->pool->push($pdo);
            } else {
                echo "Failed to create MySQL connection for pool.\n";
            }
        }
        echo "Initialized MySQL pool with {$this->size} connections.\n";
    }

    private function createConnection()
    {
        try {
            $dsn = sprintf(
                'mysql:host=%s;dbname=%s;charset=%s',
                $this->dbConfig['dbhost'],
                $this->dbConfig['dbname'],
                $this->dbConfig['charset'] ?? 'utf8mb4'
            );
            $pdo = new PDO($dsn, $this->dbConfig['dbuser'], $this->dbConfig['dbpassword'], [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_PERSISTENT => false,
            ]);
            return $pdo;
        } catch (\PDOException $e) {
            echo "Failed to connect to MySQL: " . $e->getMessage() . "\n";
            return null;
        }
    }

    public function getConnection()
    {
        return $this->pool->pop(600); // Wait up to 5 seconds
    }

    public function releaseConnection($pdo)
    {
        $this->pool->push($pdo);
    }
}
