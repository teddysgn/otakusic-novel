<?php
namespace System\Server\Handler;

use Swoole\WebSocket\Server;
use Swoole\Http\Request;
use Swoole\Coroutine;
use System\Core\AppException;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use PDO;

class ConnectionHandler
{
    private $connectionsTable;
    private $floodTable;
    private $userConnectionsCount;
    private $mysqlPool;
    public function __construct($connectionsTable, $floodTable, $userConnectionsCount, $mysqlPool)
    {
        $this->connectionsTable = $connectionsTable;
        $this->floodTable = $floodTable;
        $this->userConnectionsCount = $userConnectionsCount;
        $this->mysqlPool = $mysqlPool;
    }
    public function onOpen(Server $server, Request $request)
    {
        Coroutine::create(function() use ($server, $request) {
            $this->handleOpen($server, $request);
        });
    }

    public function onClose(Server $server, $fd)
    {
        $this->handleClose($server, $fd);
    }

    public function handleOpen($server, $request) {
        $fd = $request->fd;
        $token = $request->get['token'] ?? '';
        $device_id = $request->get['device_id'] ?? '';
        echo "Attempting to authenticate connection fd {$request->fd}\n"; 
        echo "*********************************************\n";
        echo "New connection established: fd {$fd}\n";
        echo "Token: token {$token}\n";
        echo "Device Id: Device {$device_id}\n";
    
        // Authenticate user using JWT
        if (empty($token) || empty($device_id)) {
            $server->push($fd, json_encode(['error' => 'Authentication failed: Missing token or device_id']));
            $server->disconnect($fd);
            echo "Authentication failed: Missing token or device_id for fd {$fd}\n";
            return;
        }
        
        $user_id = $this->authenticateUser($token);
        if (!$user_id) {
            $server->push($fd, json_encode(['error' => 'Authentication failed: Invalid token']));
            $server->disconnect($fd);
            echo "Authentication failed: Invalid token for fd {$fd}\n";
            return;
        }
    
        $this->storeConnection($server, $user_id, $device_id, $fd);
    
        $this->sendPendingMessages($server, $user_id, $fd);
        $this->logCurrentConnections($server); 
    }

    public function handleClose($server, $fd) {
        try {
            $info = $server->getClientInfo($fd);
            print_r($info);
            $last_error = $server->getLastError();
            echo "*********************************************\n";
            echo "Kết nối bị đóng: fd {$fd}, mã lỗi: {$info['close_errno']}\n";
            if ($last_error) {
                echo "Lỗi cuối cùng: {$last_error}\n";
            }

            // Lấy user_id từ connectionsTable
            $connection = $this->connectionsTable->get($fd);
            if ($connection) {
                $user_id = $connection['user_id'];

                // Giảm số kết nối của user
                $key = (string)$user_id;
                if ($this->userConnectionsCount->exist($key)) {
                    $data = $this->userConnectionsCount->get($key);
                    $data['count']--;
                    if ($data['count'] <= 0) {
                        // Không còn kết nối nào, cập nhật DB
                        $this->setUserOnlineStatus($server, $user_id, 0);
                        $this->userConnectionsCount->del($key);
                    } else {
                        $this->userConnectionsCount->set($key, $data);
                    }
                }
            }

            $this->removeConnection($server, $fd);
            $this->logCurrentConnections($server); 
        } catch (AppException $e) {
            print_r("Exception in handleClose: " . $e->getMessage());
        }
    }


    public function removeConnection($server, $fd) {
        $this->connectionsTable->del($fd);
        echo "Removed connection info for fd {$fd}\n";
    }

    private function authenticateUser($token)
    {
        $secret_key = 'MoviesApiSecretKey@2024';

        try {
            $decoded = JWT::decode($token, new Key($secret_key, 'HS256'));
            echo "JWT decoded successfully. User ID: " . ($decoded->user_id ?? 'Not found');
            echo "\n*********************************************\n";
            return $decoded->user_id ?? false;
        } catch (AppException $e) {
            error_log("JWT decode error: " . $e->getMessage());
            echo "JWT decode error: " . $e->getMessage() . "\n";
            return false;
        }
    }

    private function sendPendingMessages($server, $user_id, $fd) {
        // Use PDO from pool
        echo "Fetching unread messages for user_id {$user_id}";
    
        $pdo = $this->mysqlPool->getConnection();
        if (!$pdo) {
            $server->push($fd, json_encode(['error' => 'Database connection error']));
            echo "Failed to retrieve PDO connection from pool for sending pending messages to user_id {$user_id}\n";
            return;
        }
    
        try {
            // Query unread messages from database
            $messages = $this->getUnreadMessages($pdo, $user_id);
    
            if ($messages === false) {
                $server->push($fd, json_encode(['error' => 'Failed to fetch messages']));
                echo "Failed to fetch unread messages for user_id {$user_id}\n";
                return;
            }
            
            foreach ($messages as $message) {
                $server->push($fd, json_encode([
                    'action' => 'new_message',
                    'data' => $message
                ]));
    
                // markMessageAsSent($pdo, $message['id']);
                markMessageAsSentAndDelivered($pdo, $message['id']);
                notifySenderMessageDelivered($server, $message['sender_id'], $message['id']);
                echo "Sent pending message id {$message['id']} to fd {$fd} for user_id {$user_id}\n";
            }
        } finally {
            // Return connection to pool
            $this->mysqlPool->releaseConnection($pdo);
        }
    }

    private function getUnreadMessages($pdo, $user_id) {
        try {
            $stmt = $pdo->prepare("SELECT * FROM fast_messages WHERE recipient_id = ? AND is_sent = 0");
            if (!$stmt) {
                throw new AppException("PDO prepare error: " . implode(" | ", $pdo->errorInfo()));
            }
            $stmt->execute([$user_id]);
            $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $messages;
        } catch (AppException $e) {
            error_log("Error in getUnreadMessages: " . $e->getMessage());
            echo "Error in getUnreadMessages: " . $e->getMessage() . "\n";
            return false;
        }
    }
    private function logCurrentConnections($server) {
        echo "\n********** Các Người Dùng Đang Kết Nối **********\n";
        foreach ($this->connectionsTable as $fd => $row) {
            echo "fd: {$fd}, user_id: {$row['user_id']}, device_id: {$row['device_id']}, last_activity: {$row['last_activity']}\n";
        }
        echo "*********************************************\n";
    }

    private function  storeConnection($server, $user_id, $device_id, $fd) {
        echo "Stored connection for user_id {$user_id}, device_id {$device_id}, fd {$fd}\n";
    
        // Tăng số kết nối cho user_id
        $key = (string)$user_id;
        if ($this->userConnectionsCount->exist($key)) {
            $data = $this->userConnectionsCount->get($key);
            $data['count']++;
            $this->userConnectionsCount->set($key, $data);
        } else {
            // Đây là kết nối đầu tiên của user_id
            $this->userConnectionsCount->set($key, ['count' => 1]);
            // Cập nhật trạng thái online trong DB
            $this->setUserOnlineStatus($server, $user_id, 1);
        }
    
        $this->connectionsTable->set($fd, [
            'user_id' => (string)$user_id,
            'device_id' => $device_id,
            'fd' => $fd,
            'last_activity' => time(),
            'online' => 1
        ]);
    
        $stored = $this->connectionsTable->get($fd);
        echo "Connection stored: " . print_r($stored, true);
    }

    private function setUserOnlineStatus($server, $user_id, $online) {
        $pdo = $this->mysqlPool->getConnection();
        if (!$pdo) {
            echo "Không thể kết nối database để cập nhật trạng thái online.\n";
            return;
        }
    
        try {
            $stmt = $pdo->prepare("UPDATE fast_users SET online = ? WHERE id = ?");
            $stmt->execute([$online, $user_id]);
            if ($stmt->errorCode() !== '00000') {
                error_log("Lỗi khi cập nhật trạng thái online: " . implode(" | ", $stmt->errorInfo()));
            } else {
                echo "Đã cập nhật online = {$online} cho user_id = {$user_id}\n";
            }
        } catch (AppException $e) {
            error_log("Lỗi khi cập nhật trạng thái online: " . $e->getMessage());
        } finally {
            $this->mysqlPool->releaseConnection($pdo);
        }
    }

}