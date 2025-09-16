<?php
namespace System\Server\Bin;
if (!defined('ROOT_PATH')) {
    define('ROOT_PATH', '/www/wwwroot/oninapp.com');
}
require_once ROOT_PATH . DIRECTORY_SEPARATOR . 'vendor/autoload.php';
use System\Server\Chat\ChatServer;
use System\Server\Utils\Logger;
use System\Core\AppException;

try {
    Logger::init(path: ROOT_PATH . DIRECTORY_SEPARATOR . 'writeable/logs');
    $server = new ChatServer();
    $server->start();
} catch (AppException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}