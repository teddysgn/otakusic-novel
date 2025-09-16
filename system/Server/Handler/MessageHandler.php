<?php
namespace System\Server\Handler;

use Swoole\WebSocket\Server;
use Swoole\WebSocket\Frame;

class MessageHandler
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

    public function onMessage(Server $server, Frame $frame)
    {
        $fd = $frame->fd;
        $data = json_decode($frame->data, true);

        echo 'data mesage:'; print_r($data);
        echo "\n*********************************************\n";
        if (json_last_error() !== JSON_ERROR_NONE) {
            $server->push($fd, json_encode(['error' => 'Invalid JSON format']));
            echo "Invalid JSON received from fd {$fd}\n";
            return;
        }

        $this->updateLastActivity($server, $fd);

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
                $this->handleMessageSending($server, $fd, $data);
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


    private function updateLastActivity($server, $fd) {
        $row = $this->connectionsTable->get($fd);
        if ($row) {
            $row['last_activity'] = time();
            $this->connectionsTable->set($fd, $row);
            echo "Updated last_activity for fd {$fd}\n";
        }
    }

    private function handleMessageSending($server, $fd, $data) {
        $info = $server->getClientInfo($fd);
        $last_error = $server->getLastError();
        // Get sender info from Swoole Table
        echo "\n*********************************************\n";
        echo "Message received from sender fd {$fd}: " . json_encode($data) . "\n";
        $user_info = $this->getUserInfoByFd($server, $fd);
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

    private function getUserInfoByFd($server, $fd) {
        return $this->connectionsTable->get($fd);
    }
    
}