<?php

if (!defined('ROOT_PATH')) {
    define('ROOT_PATH', '/www/wwwroot/oninapp.com');
}
require_once ROOT_PATH . '/vendor/autoload.php'; 

use Swoole\WebSocket\Server;
use Swoole\Table;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

date_default_timezone_set('Asia/Ho_Chi_Minh');

$db = [
    'dbhost' => '127.0.0.1',
    'dbname' => 'sql_oninapp_com',
    'dbuser' => 'sql_oninapp_com',
    'dbpassword' => '0a2b7e7ac2447',
    'charset' => 'utf8mb4',
];
class MyWebSocketServer extends Swoole\WebSocket\Server
{
    public $connectionsTable;
    public $floodTable;
    public $userConnectionsCount;
    public $mysqlPool;
}

$server = new MyWebSocketServer("0.0.0.0", 9501);

// Configure server settings
$server->set([
    'worker_num' => 1,
    'daemonize' => false,
    'max_request' => 10000,
    'dispatch_mode' => 2,
    'log_file' => ROOT_PATH . '/server_chat.log', // Absolute path for log file
    'max_connection' => 10000,
    'heartbeat_idle_time' => 600, // 10 minutes
    'heartbeat_check_interval' => 60, // 1 minute
    'open_websocket_ping_frame' => true,
    'open_websocket_pong_frame' => true,
    'enable_coroutine' => true,
]);

// Create Swoole Table to store connection info
$server->connectionsTable = new Swoole\Table(10000); // Adjusted size based on expected traffic
$server->connectionsTable->column('user_id', Swoole\Table::TYPE_STRING, 64);    
$server->connectionsTable->column('device_id', Swoole\Table::TYPE_STRING, 64);
$server->connectionsTable->column('fd', Swoole\Table::TYPE_INT, 8);
$server->connectionsTable->column('last_activity', Swoole\Table::TYPE_INT, 8);
$server->connectionsTable->create();

// Create Swoole Table for flood control
$server->floodTable = new Swoole\Table(10000); // Adjusted size
$server->floodTable->column('count', Swoole\Table::TYPE_INT, 4);
$server->floodTable->column('last_time', Swoole\Table::TYPE_INT, 8);
$server->floodTable->create();

$server->userConnectionsCount = new Swoole\Table(1024); // Kích thước tùy chọn
$server->userConnectionsCount->column('count', Swoole\Table::TYPE_INT, 4);
$server->userConnectionsCount->create();

// Register events 
$server->on('Start', function ($server) {
    echo "Swoole WebSocket Server started at wss://0.0.0.0:9501\n";
});

$server->on('WorkerStart', function ($server, $workerId) use ($db) {
    $server->mysqlPool = new MySQLPool($db, 10);

    if ($workerId == 0) {

        // Set up a timer that runs every 60 seconds
        Swoole\Timer::tick(60000, function() use ($server) {
            $now = time();
            $timeout = 600; // 600 seconds timeout (10 minutes)

            foreach ($server->connectionsTable as $fd => $row) {
                if ($now - $row['last_activity'] > $timeout) {
                    if ($server->isEstablished($fd)) {
                        $server->disconnect($fd);
                        echo "Disconnected inactive connection: fd {$fd}, user_id {$row['user_id']}\n";
                    }
                    $server->connectionsTable->del($fd);
                }
            }
        });
    }
});

// Open connection
$server->on('Open', function ($server, $request) {
    Swoole\Coroutine::create(function() use ($server, $request) {
        onOpen($server, $request);
    });
});

// Message client
$server->on('Message', function ($server, $frame) {
    Swoole\Coroutine::create(function() use ($server, $frame) {
        onMessage($server, $frame);
    });
});

// Close connection
$server->on('Close', function ($server, $fd) {
    onClose($server, $fd);
});

// Start the server
$server->start();

// Event handling functions
function onOpen($server, $request) {
    $fd = $request->fd;
    $token = $request->get['token'] ?? '';
    $device_id = $request->get['device_id'] ?? '';
    echo "*********************************************\n";
    echo "New connection established: fd {$fd}\n";
    echo "Token: token {$token}\n";
    echo "Device Id: Device {$device_id}\n";
    echo "*********************************************\n";

    // Authenticate user using JWT
    if (empty($token) || empty($device_id)) {
        $server->push($fd, json_encode(['error' => 'Authentication failed: Missing token or device_id']));
        $server->disconnect($fd);
        echo "Authentication failed: Missing token or device_id for fd {$fd}\n";
        return;
    }
    
    $user_id = authenticateUser($token);
    if (!$user_id) {
        $server->push($fd, json_encode(['error' => 'Authentication failed: Invalid token']));
        $server->disconnect($fd);
        echo "Authentication failed: Invalid token for fd {$fd}\n";
        return;
    }

    // Store connection info
    storeConnection($server, $user_id, $device_id, $fd);

    // Send any pending messages
    sendPendingMessages($server, $user_id, $fd);
    logCurrentConnections($server); 
}

function authenticateUser($token) {
    // It's highly recommended to store the secret key securely, e.g., in environment variables
    $secret_key = 'MoviesApiSecretKey@2024';

    try {
        $decoded = JWT::decode($token, new Key($secret_key, 'HS256'));
        echo "JWT decoded successfully. User ID: " . ($decoded->user_id ?? 'Not found');
        echo "\n*********************************************\n";
        return $decoded->user_id ?? false;
    } catch (Exception $e) {
        error_log("JWT decode error: " . $e->getMessage());
        echo "JWT decode error: " . $e->getMessage() . "\n";
        return false;
    }
}

function storeConnection($server, $user_id, $device_id, $fd) {
    echo "Stored connection for user_id {$user_id}, device_id {$device_id}, fd {$fd}\n";

    // Tăng số kết nối cho user_id
    $key = (string)$user_id;
    if ($server->userConnectionsCount->exist($key)) {
        $data = $server->userConnectionsCount->get($key);
        $data['count']++;
        $server->userConnectionsCount->set($key, $data);
    } else {
        // Đây là kết nối đầu tiên của user_id
        $server->userConnectionsCount->set($key, ['count' => 1]);
        // Cập nhật trạng thái online trong DB
        setUserOnlineStatus($server, $user_id, 1);
    }

    $server->connectionsTable->set($fd, [
        'user_id' => (string)$user_id,
        'device_id' => $device_id,
        'fd' => $fd,
        'last_activity' => time(),
        'online' => 1
    ]);

    $stored = $server->connectionsTable->get($fd);
    echo "Connection stored: " . print_r($stored, true);
}

function onMessage($server, $frame) {

    $fd = $frame->fd;
    $data = json_decode($frame->data, true);

    echo 'data mesage:'; print_r($data);
    echo "\n*********************************************\n";
    if (json_last_error() !== JSON_ERROR_NONE) {
        $server->push($fd, json_encode(['error' => 'Invalid JSON format']));
        echo "Invalid JSON received from fd {$fd}\n";
        return;
    }

    // Update last activity time
    updateLastActivity($server, $fd);

    // Check data
    if (!isset($data['action'])) {
        $server->push($fd, json_encode(['error' => 'Invalid message format: Missing action']));
        echo "Invalid message format received from fd {$fd}\n";
        return;
    }
    switch ($data['action']) {
        case 'load_history':
            handleLoadHistory($server, $frame, $data);
            break;
        case 'get_status':
            handleGetStatus($server, $fd, $data);
            break;
        case 'send_message':
            handleMessageSending($server, $fd, $data);
            break;
        case 'heartbeat':
            handleHeartbeat($server, $fd);
            break;
        case 'message_received':
            handleMessageReceived($server, $fd, $data);
            break;
        case 'message_read':
            handleMessageRead($server, $fd, $data);
            break;
        case 'typing':
            handleTyping($server, $fd, $data);
            break;
        case 'list_message': 
            listMessage($server, $fd, $data);
            break;
        default:
            $server->push($fd, json_encode(['error' => 'Unknown action']));
            echo "Unknown action '{$data['action']}' received from fd {$fd}\n";
            break;
    }
}

function handleGetStatus($server, $fd, $data) {
    
    $user_id = $data['user_id'] ?? null;
    if (!$user_id) {
        $server->push($fd, json_encode(['error' => 'Invalid user_id']));
        echo "Invalid user_id in handleUserStatus from fd {$fd}\n";
        return;
    }

    // Lấy trạng thái người dùng từ cơ sở dữ liệu
    $pdo = $server->mysqlPool->getConnection();
    if (!$pdo) {
        $server->push($fd, json_encode(['error' => 'Database connection error']));
        echo "Failed to retrieve PDO connection from pool for handleUserStatus by user_id {$user_id}\n";
        return;
    }

    try {
        // Truy vấn lấy trạng thái hiện tại của người dùng
        $stmt = $pdo->prepare("SELECT online FROM fast_users WHERE id = :user_id");
        $stmt->bindValue(':user_id', $user_id, PDO::PARAM_INT);
        $stmt->execute();
        
        $status = $stmt->fetchColumn();  // Lấy trạng thái của người dùng

        if ($status === false) {
            $server->push($fd, json_encode(['error' => 'User not found']));
            echo "User with user_id {$user_id} not found in the database.\n";
            return;
        }

        // Gửi phản hồi về trạng thái hiện tại của người dùng
        $server->push($fd, json_encode([
            'action' => 'status_response',
            'status' => $status,
        ]));
        
        echo "Fetched user status: {$status} for user_id {$user_id} at fd {$fd}\n";
    } catch (PDOException $e) {
        $server->push($fd, json_encode(['error' => 'Failed to fetch status']));
        echo "Error fetching status for user_id {$user_id}: " . $e->getMessage() . "\n";
    } finally {
        // Giải phóng kết nối MySQL
        $server->mysqlPool->releaseConnection($pdo);
    }
}

function listMessage($server, $fd, $data) {
    
    $user_id = isset($data['user_id']) ? (int)$data['user_id'] : null; 

    if (!$user_id) {
        $server->push($fd, json_encode(['error' => 'Invalid data: Missing user_id']));
        echo "Invalid data received for list_message list_message fd {$fd}\n";
        return;
    }

    // Use PDO from pool
    $pdo = $server->mysqlPool->getConnection();
    if (!$pdo) {
        $server->push($fd, json_encode(['error' => 'Database connection error']));
        echo "Failed to retrieve PDO connection from pool for list_message by user_id {$user_id}\n";
        return;
    }

    try {
        // Begin transaction
        $pdo->beginTransaction();

        // Query to get the last message and its read status for each user the current user has chatted with
        $stmt = $pdo->prepare("
                m.id AS message_id,
                m.sender_id,
                m.recipient_id,
                m.content,
                m.is_read,
                m.created_at AS timestamp,
                c.conversation_id,
                c.last_message,
                c.last_updated,
                recipient.name AS recipient_name,
                recipient.avatar AS recipient_avatar
            FROM fast_conversations c
            INNER JOIN fast_messages m 
                ON c.conversation_id = m.conversation_id
            INNER JOIN fast_users recipient 
                ON m.recipient_id = recipient.id
            WHERE 
                (c.user_id = :user_id OR c.other_user_id = :user_id)
                AND m.id = (
                    SELECT MAX(m2.id) 
                    FROM fast_messages m2 
                    WHERE m2.conversation_id = c.conversation_id
                )
            ORDER BY c.last_updated DESC
        ");
        $stmt->execute(['user_id' => $user_id]);
        $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (!$messages) {
            $server->push($fd, json_encode(['error' => 'No messages found']));
            echo "No messages found for user_id {$user_id}\n";
            $pdo->rollBack();
            return;
        }

        // Commit the transaction
        $pdo->commit();

        // Return the list of messages with read status
        $server->push($fd, json_encode(['action' => 'list_message_ack', 'messages' => $messages]));
        echo "Returned list of messages for user_id {$user_id}\n";

    } catch (Exception $e) {
        $pdo->rollBack();
        error_log("Error in listMessage: " . $e->getMessage());
        $server->push($fd, json_encode(['error' => 'Failed to retrieve messages']));
        echo "Error in listMessage: " . $e->getMessage() . "\n";
    } finally {
        $server->mysqlPool->releaseConnection($pdo);
    }
}


// Hàm handleTyping
function handleTyping($server, $fd, $data) {
    $sender_id = $data['sender_id'] ?? null;
    $recipient_id = $data['recipient_id'] ?? null;
    $typing = $data['typing'] ?? true; // Mặc định là đang gõ
    echo 'typeing'; print_r($data);echo '---------------';
    if (!$sender_id || !$recipient_id) {
        $server->push($fd, json_encode(['error' => 'Invalid typing data: Missing sender_id or recipient_id']));
        echo "Invalid typing data from fd {$fd}\n";
        return;
    }

    // Tìm các kết nối của người nhận (recipient_id)
    $recipient_fds = [];
    foreach ($server->connectionsTable as $conn_fd => $row) {
        if ($row['user_id'] === (string)$recipient_id && $server->isEstablished($conn_fd)) {
            $recipient_fds[] = $conn_fd;
        }
    }
   
    // Gửi thông báo "typing" tới người nhận
    foreach ($recipient_fds as $recipient_fd) {
        $server->push($recipient_fd, json_encode([
            'action' => 'typing',
            'sender_id' => $sender_id,
            'typing' => $typing,
        ]));
        echo "Sent 'typing' action from sender_id {$sender_id} to recipient_fd {$recipient_fd}\n";
    }

    echo "Handled typing from sender_id {$sender_id} to recipient_id {$recipient_id}\n";
}

function handleMessageRead($server, $fd, $data) {
    $message_id = (int)$data['message_id'] ?? null;
    echo "message read user client {$message_id}";
    if (!$message_id) {
        $server->push($fd, json_encode(['error' => 'Invalid message data: Missing message_id']));
        return;
    }

    $pdo = $server->mysqlPool->getConnection();
    if (!$pdo) {
        $server->push($fd, json_encode(['error' => 'Database connection error']));
        return;
    }

    try {
        $stmt = $pdo->prepare("SELECT sender_id, recipient_id FROM fast_messages WHERE id = ?");
        $stmt->execute([$message_id]);
        $message = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$message) {
            $server->push($fd, json_encode(['error' => 'Message not found']));
            return;
        }

        $sender_id = $message['sender_id'];
        $recipient_id = $message['recipient_id'];

        // Đánh dấu tất cả tin nhắn từ sender_id đến recipient_id có id <= message_id đã đọc
        $updateStmt = $pdo->prepare("
            UPDATE fast_messages
            SET is_read = 1
            WHERE sender_id = ? AND recipient_id = ? AND id <= ?
        ");
        $updateStmt->execute([$sender_id, $recipient_id, $message_id]);

        // Gửi sự kiện 'message_read' cho tất cả kết nối của sender (A)
        foreach ($server->connectionsTable as $conn_fd => $row) {
            if ($row['user_id'] === (string)$sender_id && $server->isEstablished($conn_fd)) {
                $server->push($conn_fd, json_encode([
                    'action' => 'message_read',
                    'message_id' => $message_id,
                    'recipient_id' => $recipient_id,
                ]));
            }
        }

    } catch (Exception $e) {
        error_log(message: "Error in handleMessageRead: " . $e->getMessage());
    } finally {
        $server->mysqlPool->releaseConnection($pdo);
    }
}


// Update last activity time
function updateLastActivity($server, $fd) {
    $row = $server->connectionsTable->get($fd);
    if ($row) {
        $row['last_activity'] = time();
        $server->connectionsTable->set($fd, $row);
        echo "Updated last_activity for fd {$fd}\n";
    }
}

function onClose($server, $fd) {
    $info = $server->getClientInfo($fd);
    $last_error = $server->getLastError();
    echo "\n*********************************************\n";
    echo "Kết nối bị đóng: fd {$fd}, mã lỗi: {$info['close_errno']}\n";
    if ($last_error) {
        echo "Lỗi cuối cùng: {$last_error}\n";
    }

    // Lấy user_id từ connectionsTable
    $connection = $server->connectionsTable->get($fd);
    if ($connection) {
        $user_id = $connection['user_id'];

        // Giảm số kết nối của user
        $key = (string)$user_id;
        if ($server->userConnectionsCount->exist($key)) {
            $data = $server->userConnectionsCount->get($key);
            $data['count']--;
            if ($data['count'] <= 0) {
                // Không còn kết nối nào, cập nhật DB
                setUserOnlineStatus($server, $user_id, 0);
                $server->userConnectionsCount->del($key);
            } else {
                $server->userConnectionsCount->set($key, $data);
            }
        }
    }

    removeConnection($server, $fd);
    logCurrentConnections($server); 
}

function removeConnection($server, $fd) {
    $server->connectionsTable->del($fd);
    echo "Removed connection info for fd {$fd}\n";
}

// Send pending messages to the user
function sendPendingMessages($server, $user_id, $fd) {
    // Use PDO from pool
    echo "Fetching unread messages for user_id {$user_id}";

    $pdo = $server->mysqlPool->getConnection();
    if (!$pdo) {
        $server->push($fd, json_encode(['error' => 'Database connection error']));
        echo "Failed to retrieve PDO connection from pool for sending pending messages to user_id {$user_id}\n";
        return;
    }

    try {
        // Query unread messages from database
        $messages = getUnreadMessages($pdo, $user_id);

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
        $server->mysqlPool->releaseConnection($pdo);
    }
}

function markMessageAsSentAndDelivered($pdo, $message_id) {
    try {
        $stmt = $pdo->prepare("UPDATE fast_messages SET is_sent = 1, is_delivered = 1 WHERE id = ?");
        if (!$stmt) {
            throw new Exception("PDO prepare error: " . implode(" | ", $pdo->errorInfo()));
        }
        $stmt->execute([$message_id]);

        if ($stmt->errorCode() !== '00000') {
            throw new Exception("PDO execute error in markMessageAsSentAndDelivered: " . implode(" | ", $stmt->errorInfo()));
        }

        return true;
    } catch (Exception $e) {
        error_log("Error in markMessageAsSentAndDelivered: " . $e->getMessage());
        echo "Error in markMessageAsSentAndDelivered: " . $e->getMessage() . "\n";
        return false;
    }
}

function notifySenderMessageDelivered($server, $sender_id, $message_id) {
    $sender_id = (string)$sender_id;
    $fds = [];
    echo "Attempting to notify sender_id: {$sender_id} that message_id {$message_id} is delivered\n";
    foreach ($server->connectionsTable as $fd => $row) {
        if ($row['user_id'] === $sender_id && $server->isEstablished($fd)) {
            $fds[] = $fd;
        }
    }

    if (!empty($fds)) {
        foreach ($fds as $fd) {
            $server->push($fd, json_encode([
                'action' => 'message_delivered',
                'message_id' => $message_id,
            ]));
            echo "Notified sender fd {$fd} that message_id {$message_id} is delivered\n";
        }
    } else {
        echo "Sender user_id {$sender_id} is offline. Cannot notify about message delivery.\n";
    }
}

// Get user info by fd
function getUserInfoByFd($server, $fd) {
    return $server->connectionsTable->get($fd);
}

// Handle message sending
function handleMessageSending($server, $fd, $data) {
    $info = $server->getClientInfo($fd);
    $last_error = $server->getLastError();
    // Get sender info from Swoole Table
    echo "\n*********************************************\n";
    echo "Message received from sender fd {$fd}: " . json_encode($data) . "\n";
    $user_info = getUserInfoByFd($server, $fd);
    echo "user_info" . "\n";
    print_r($user_info);
    echo "\n*********************************************\n";
    if (!$user_info) {
        $server->push($fd, json_encode(['error' => 'User not authenticated']));
        echo "User not authenticated for fd {$fd}\n";
        return;
    }

    $sender_id = $user_info['user_id'];
    $recipient_id = $data['recipient_id'] ?? null;
    $content = $data['content'] ?? '';
    $temp_id = $data['temp_id'] ?? null;

    if (!$recipient_id || !$content) {
        $server->push($fd, json_encode(['error' => 'Invalid message data: Missing recipient_id or content']));
        echo "Invalid message data from fd {$fd}\n";
        return;
    }
    echo "Sending message from user_id {$sender_id} to recipient_id {$recipient_id} with content: {$content}\n";
    // Check for message flood
    if (isFlooding($server, $sender_id)) {
        $server->push($fd, json_encode(['error' => 'You are sending messages too fast']));
        echo "Flood control triggered for user_id {$sender_id}\n";
        return;
    }

    // Use PDO from pool
    $pdo = $server->mysqlPool->getConnection();
    if (!$pdo) {
        $server->push($fd, json_encode(['error' => 'Database connection error']));
        echo "Failed to retrieve PDO connection from pool for user_id {$sender_id}\n";
        return;
    }

    try {
        // Save message to database
        $message_id = saveMessage($pdo, $sender_id, $recipient_id, $content);

        if ($message_id === false) {
            $server->push($fd, json_encode(['error' => 'Failed to save message']));
            echo "Failed to save message from user_id {$sender_id} to recipient_id {$recipient_id}\n";
            return;
        }

        // Cập nhật cuộc trò chuyện
        if (!updateConversation($pdo, getConversationId($sender_id, $recipient_id), $sender_id, $recipient_id, $content)) {
            $server->push($fd, json_encode(['error' => 'Failed to update conversation']));
            echo "Failed to update conversation for user_id {$sender_id} and recipient_id {$recipient_id}\n";
            return;
        }
        $conversation_id = getConversationId($sender_id, $recipient_id);
        // Send message to recipient
        $server->push($fd, json_encode(['action' => 'message_sent', 'message_id' => $message_id, 'temp_id' => $temp_id]));
        sendMessageToUser($server, $recipient_id, [
            'id' => $message_id,
            'conversation_id' => $conversation_id,
            'sender_id' => $sender_id,
            'content' => $content,
            'timestamp' => date('Y-m-d H:i:s'),
        ], $pdo); // Pass $pdo here

        echo "Acknowledged message_id {$message_id} to sender fd {$fd}\n";
    } finally {
        // Return connection to pool
        $server->mysqlPool->releaseConnection($pdo);
    }
}

function disconnectWithReason($server, $fd, $code, $reason) {
    // Gửi tin nhắn cuối cùng đến client với lý do
    $server->push($fd, json_encode(['action' => 'connection_closing', 'reason' => $reason]));
    // Đợi một chút để đảm bảo tin nhắn được gửi đi
    usleep(1000);
    // Ngắt kết nối
    $server->disconnect($fd, $code, $reason);
}

// Message flood control
function isFlooding($server, $user_id) {
    $now = time();
    $key = (string)$user_id;
    $limit = 5; // Max 5 messages per second

    if ($server->floodTable->exist($key)) {
        $data = $server->floodTable->get($key);
        if ($now == $data['last_time']) {
            // Same second
            if ($data['count'] >= $limit) {
                return true;
            } else {
                $server->floodTable->incr($key, 'count');
            }
        } else {
            // New second, reset count
            $server->floodTable->set($key, ['count' => 1, 'last_time' => $now]);
        }
    } else {
        // First message
        $server->floodTable->set($key, ['count' => 1, 'last_time' => $now]);
    }

    return false;
}
function sendMessageToUser($server, $recipient_id, $message, $pdo) {
    $recipient_id = (string)$recipient_id;
    $fds = [];
    echo "Attempting to send message to recipient_id: {$recipient_id}\n";
    echo "message: "; print_r($message);
    echo "Current connections count: " . count($server->connectionsTable) . "\n";
    foreach ($server->connectionsTable as $fd => $row) {
        echo "Checking fd {$fd} with user_id {$row['user_id']} (type: " . gettype($row['user_id']) . ")\n";
        if ($row['user_id'] === $recipient_id && $server->isEstablished($fd)) {
            $fds[] = $fd;
            echo "Match found: fd {$fd} for recipient_id {$recipient_id}\n";
        }
    }

    echo "Found " . count($fds) . " connections for recipient_id {$recipient_id}\n";
    if (!empty($fds)) {
        foreach ($fds as $fd) {
            if ($server->isEstablished($fd)) {
                $server->push($fd, json_encode([
                    'action' => 'new_message',
                    'data' => [
                        'id' => $message['id'],
                        'conversation_id' => $message['conversation_id'],
                        'sender_id' => $message['sender_id'],
                        'recipient_id' => $recipient_id,
                        "is_read" => false, 
                        'content' => $message['content'],
                        'timestamp' => $message['timestamp'],
                    ]
                ]));
                echo "Message sent to fd {$fd} for user_id {$recipient_id}\n";
                if ($message['id'] > 0) {
                    // Mark as sent and delivered
                    markMessageAsSentAndDelivered($pdo, $message['id']);
                    echo "Marked message_id {$message['id']} as sent and delivered\n";
                    // Notify sender that message is delivered
                    notifySenderMessageDelivered($server, $message['sender_id'], $message['id']);
                } else {
                    error_log("Attempted to mark invalid message_id {$message['id']} as sent");
                    echo "Attempted to mark invalid message_id {$message['id']} as sent\n";
                }
            } else {
                echo "Connection for fd {$fd} is not established. Removing from connectionsTable.\n";
                $server->connectionsTable->del($fd); // Remove stale fd
            }
        }
    } else {
        echo "Recipient user_id {$recipient_id} is offline.\n";
    }
}



function logCurrentConnections($server) {
    echo "\n********** Các Người Dùng Đang Kết Nối **********\n";
    foreach ($server->connectionsTable as $fd => $row) {
        echo "fd: {$fd}, user_id: {$row['user_id']}, device_id: {$row['device_id']}, last_activity: {$row['last_activity']}\n";
    }
    echo "*********************************************\n";
}

function saveMessage($pdo, $sender_id, $recipient_id, $content) {
    try {
        // Bắt đầu giao dịch
        $pdo->beginTransaction();

        // Tạo conversation_id
        $conversation_id = getConversationId($sender_id, $recipient_id);
        
        // Chuẩn bị câu lệnh INSERT
        $stmt = $pdo->prepare("INSERT INTO fast_messages (conversation_id, sender_id, recipient_id, content, timestamp) VALUES (?, ?, ?, ?, ?)");
        if (!$stmt) {
            throw new Exception("PDO prepare error: " . implode(" | ", $pdo->errorInfo()));
        }

        $timestamp = date('Y-m-d H:i:s');

        // Thực thi INSERT
        $result = $stmt->execute([$conversation_id, $sender_id, $recipient_id, $content, $timestamp]);
        if ($result === false) {
            throw new Exception("PDO execute error: " . implode(" | ", $stmt->errorInfo()));
        }

        // Lấy ID vừa tạo
        $lastId = $pdo->lastInsertId();
        if ($lastId == 0) {
            throw new Exception("lastInsertId returned 0.");
        }

        echo "Message saved with id {$lastId}\n";

        // Commit giao dịch
        $pdo->commit();

        return $lastId;
    } catch (Exception $e) {
        // Rollback nếu có lỗi
        $pdo->rollBack();
        error_log("Error in saveMessage: " . $e->getMessage());
        echo "Error in saveMessage: " . $e->getMessage() . "\n";
        return false;
    }
}

function getConversationId($sender_id, $recipient_id) {
    $ids = [min($sender_id, $recipient_id), max($sender_id, $recipient_id)];
    $str = $ids[0] . ":" . $ids[1];
    return hexdec(substr(hash('sha256', $str), 0, 16)); // Chuyển phần đầu của SHA256 thành số
}

// Update conversation
function updateConversation($pdo, $conversation_id, $sender_id, $recipient_id, $content) {
    $timestamp = date('Y-m-d H:i:s');

    // Function to handle conversation updates for a user
    $updateConversationForUser = function($user_id, $other_user_id) use ($pdo, $conversation_id, $content, $timestamp) {
        // Check if conversation exists
        $stmt = $pdo->prepare("SELECT id FROM fast_conversations WHERE conversation_id = ? AND user_id = ?");
        if (!$stmt) {
            error_log("PDO prepare error in updateConversationForUser");
            echo "PDO prepare error in updateConversationForUser\n";
            return false;
        }
        $stmt->execute([$conversation_id, $user_id]);
        $data = $stmt->fetch();

        if ($data) {
            // Update conversation
            $stmt = $pdo->prepare("UPDATE fast_conversations SET last_message = ?, last_updated = ? WHERE conversation_id = ? AND user_id = ?");
            if (!$stmt) {
                error_log("PDO prepare error in updating conversation");
                echo "PDO prepare error in updating conversation for user_id {$user_id}\n";
                return false;
            }
            $stmt->execute([$content, $timestamp, $conversation_id, $user_id]);

            // Kiểm tra lỗi sau execute
            if ($stmt->errorCode() !== '00000') {
                error_log("PDO execute error in updating conversation: " . implode(" | ", $stmt->errorInfo()));
                echo "PDO execute error in updating conversation: " . implode(" | ", $stmt->errorInfo()) . "\n";
                return false;
            }

            echo "Updated conversation for user_id {$user_id}\n";
        } else {
            // Create new conversation for user
            $stmt = $pdo->prepare("INSERT INTO fast_conversations (conversation_id, user_id, other_user_id, last_message, last_updated, created_at) VALUES (?, ?, ?, ?, ?, ?)");
            if (!$stmt) {
                error_log("PDO prepare error in creating new conversation");
                echo "PDO prepare error in creating new conversation for user_id {$user_id}\n";
                return false;
            }
            $stmt->execute([$conversation_id, $user_id, $other_user_id, $content, $timestamp, $timestamp]);

            // Kiểm tra lỗi sau execute
            if ($stmt->errorCode() !== '00000') {
                error_log("PDO execute error in creating new conversation: " . implode(" | ", $stmt->errorInfo()));
                echo "PDO execute error in creating new conversation: " . implode(" | ", $stmt->errorInfo()) . "\n";
                return false;
            }

            echo "Created new conversation for user_id {$user_id}\n";
        }

        return true; // Trả về true khi thành công
    };

    // Update for sender
    $result1 = $updateConversationForUser($sender_id, $recipient_id);
    if (!$result1) return false;

    // Update for recipient
    $result2 = $updateConversationForUser($recipient_id, $sender_id);
    if (!$result2) return false;

    return true; // Trả về true khi tất cả các cập nhật đều thành công
}

function handleLoadHistory($server, $frame, $data) {
    $user_info = getUserInfoByFd($server, $frame->fd);
    $user_id = $user_info['user_id'] ?? null;
    $recipient_id = $data['recipient_id'] ?? null;
    $limit = isset($data['limit']) ? intval($data['limit']) : 20;
    $before = isset($data['before']) ? $data['before'] : null; 

    if (!$user_id || !$recipient_id) {
        $server->push($frame->fd, json_encode(['error' => 'Invalid user_id or recipient_id']));
        echo "Invalid user_id or recipient_id in load_history from fd {$frame->fd}\n";
        return;
    }

    // Lấy kết nối MySQL từ pool
    $pdo = $server->mysqlPool->getConnection();
    if (!$pdo) {
        $server->push($frame->fd, json_encode(['error' => 'Database connection error']));
        echo "Failed to retrieve PDO connection from pool for load_history by user_id {$user_id}\n";
        return;
    }

    try {
        // Lấy lịch sử tin nhắn từ database
        $messages = getMessageHistory($pdo, $user_id, $recipient_id, $limit, $before);

        if ($messages === false) {
            $server->push($frame->fd, json_encode(['error' => 'Failed to load message history']));
            echo "Failed to load message history for user_id {$user_id} and recipient_id {$recipient_id}\n";
            return;
        }

        // Lấy thông tin người nhận
        $recipientInfo = getUserInfo($pdo, $recipient_id);

        if ($recipientInfo === false) {
            $server->push($frame->fd, json_encode(['error' => 'Failed to load recipient info']));
            echo "Failed to load recipient info for recipient_id {$recipient_id}\n";
            return;
        }

        // Gửi tin nhắn cùng với thông tin người nhận
        $server->push($frame->fd, json_encode([
            'action' => 'load_history_response',
            'messages' => $messages,
            'recipient' => $recipientInfo,
        ]));
        echo "Loaded and sent message history to fd {$frame->fd} for user_id {$user_id}\n";
    } finally {
        // Trả kết nối vào pool
        $server->mysqlPool->releaseConnection($pdo);
    }
}

function getMessageHistory($pdo, $user_id, $recipient_id, $limit = 20, $before = null) {
    try {
        $query = "
             SELECT id, sender_id, content, timestamp, is_delivered, is_read
            FROM fast_messages 
            WHERE 
                (sender_id = :user_id AND recipient_id = :recipient_id) 
                OR 
                (sender_id = :recipient_id AND recipient_id = :user_id)
        ";

        if ($before) {
            // Giả sử 'before' là ID của tin nhắn cuối cùng đã tải
            $query .= " AND id < :before_id";
        }

        $query .= " ORDER BY timestamp DESC LIMIT :limit";

        $stmt = $pdo->prepare($query);
        $stmt->bindValue(':user_id', $user_id, PDO::PARAM_INT);
        $stmt->bindValue(':recipient_id', $recipient_id, PDO::PARAM_INT);
        if ($before) {
            $stmt->bindValue(':before_id', $before, PDO::PARAM_INT);
        }
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->execute();

        $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return array_reverse($messages); // Để hiển thị tin nhắn cũ trước
    } catch (PDOException $e) {
        error_log("Database error in getMessageHistory: " . $e->getMessage());
        echo "Database error in getMessageHistory: " . $e->getMessage() . "\n";
        return false;
    }
}

function isUserOnline($server, $user_id) {
    foreach ($server->connectionsTable as $row) {
        if ($row['user_id'] == $user_id) {
            return true; // Người dùng online nếu `user_id` có trong bảng
        }
    }
    return false; // Nếu không tìm thấy `user_id`, người dùng được coi là offline
}

function getUserInfo($pdo, $user_id) {
    try {
        $stmt = $pdo->prepare("SELECT id, fullname, avatar FROM fast_users WHERE id = ?");
        $stmt->execute([$user_id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        return $user;
    } catch (PDOException $e) {
        error_log("Database error in getUserInfo: " . $e->getMessage());
        echo "Database error in getUserInfo: " . $e->getMessage() . "\n";
        return false;
    }
}

function handleHeartbeat($server, $fd) {
    updateLastActivity($server, $fd); // Ensure last_activity is updated
    $server->push($fd, json_encode(['status' => 'pong']));
    echo "Handled heartbeat for fd {$fd}\n";
}

// Query unread messages
function getUnreadMessages($pdo, $user_id) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM fast_messages WHERE recipient_id = ? AND is_sent = 0");
        if (!$stmt) {
            throw new Exception("PDO prepare error: " . implode(" | ", $pdo->errorInfo()));
        }
        $stmt->execute([$user_id]);
        $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $messages;
    } catch (Exception $e) {
        error_log("Error in getUnreadMessages: " . $e->getMessage());
        echo "Error in getUnreadMessages: " . $e->getMessage() . "\n";
        return false;
    }
}

// Mark message as sent
function markMessageAsSent($pdo, $message_id) {

    echo "Marking message_id {$message_id} as sent.\n";

    try {
        $stmt = $pdo->prepare("UPDATE fast_messages SET is_sent = 1 WHERE id = ?");
        if (!$stmt) {
            throw new Exception("PDO prepare error: " . implode(" | ", $pdo->errorInfo()));
        }
        $stmt->execute([$message_id]);

        // Kiểm tra lỗi sau execute
        if ($stmt->errorCode() !== '00000') {
            throw new Exception("PDO execute error in markMessageAsSent: " . implode(" | ", $stmt->errorInfo()));
        }

        return true;
    } catch (Exception $e) {
        error_log("E
        rror in markMessageAsSent: " . $e->getMessage());
        echo "Error in markMessageAsSent: " . $e->getMessage() . "\n";
        return false;
    }
}

function setUserOnlineStatus($server, $user_id, $online) {
    $pdo = $server->mysqlPool->getConnection();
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
    } catch (Exception $e) {
        error_log("Lỗi khi cập nhật trạng thái online: " . $e->getMessage());
    } finally {
        $server->mysqlPool->releaseConnection($pdo);
    }
}


// MySQLPool class
class MySQLPool
{
    private $pool;
    private $size;
    private $dbConfig;

    /**
     * Constructor accepts pool size and database configuration.
     *
     * @param array $dbConfig Database configuration array
     * @param int $size Number of connections in the pool
     */
    public function __construct($dbConfig, $size = 10)
    {
        $this->size = $size;
        $this->dbConfig = $dbConfig;
        $this->pool = new Swoole\Coroutine\Channel($size);

        for ($i = 0; $i < $size; $i++) {
            $pdo = $this->createConnection();
            if ($pdo) {
                $this->pool->push($pdo);
            } else {
                // Handle connection failure (optional)
                echo "Failed to create MySQL connection for pool.\n";
            }
        }

        echo "Initialized MySQL pool with {$this->size} connections.\n";
    }

    /**
     * Creates a new PDO connection using the provided configuration.
     *
     * @return PDO|null Returns PDO instance or null on failure
     */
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
        } catch (PDOException $e) {
            echo "Failed to connect to MySQL: " . $e->getMessage() . "\n";
            return null;
        }
    }

    /**
     * Retrieves a PDO connection from the pool.
     *
     * @return PDO|false Returns PDO instance or false if timeout
     */
    public function getConnection()
    {
        $connection = $this->pool->pop(600); // Wait up to 5 seconds
        if (!$connection) {
            // Handle error
            echo "Failed to get MySQL connection from pool\n";
            return false;
        }
        return $connection;
    }

    /**
     * Returns a PDO connection back to the pool.
     *
     * @param PDO $pdo The PDO instance to return
     * @return void
     */
    public function releaseConnection($pdo)
    {
        // Return connection to pool
        $this->pool->push($pdo);
    }
}
