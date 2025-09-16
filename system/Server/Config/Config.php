<?php

$log = ROOT_PATH . DIRECTORY_SEPARATOR . 'writeable/logs/server_chat.log';

return [
    'swoole' => [
        // Process
        'daemonize' => false, // Chạy dưới dạng daemon để đảm bảo server chạy liên tục
        'user' => 'www-data',
        'group' => 'www-data',
        // 'chroot' => '/data/server/', // Nếu cần thiết để tăng cường bảo mật
        'open_cpu_affinity' => true,
        'cpu_affinity_ignore' => [0], // Bỏ qua một hoặc một số CPU nếu cần thiết
        'pid_file' => __DIR__ . '/../server.pid',

        // Server
        'reactor_num' => swoole_cpu_num(), // Số lượng reactor bằng số lõi CPU
        'worker_num' => swoole_cpu_num() * 2, // Số lượng worker nhân đôi số lõi CPU
        'message_queue_key' => 'mq1', // Loại bỏ hoặc bỏ comment
        'dispatch_mode' => 2, // Dispatch theo kết nối
        'discard_timeout_request' => true,

        // Worker
        'max_request' => 10000, // Số lượng request tối đa mỗi worker xử lý
        'max_request_grace' => 5000, // Thời gian grace period

        // HTTP Server max execution time
        // 'max_request_execution_time' => 30, // 30 giây

        // Task worker
        'task_ipc_mode' => 1, // Sử dụng UNIX datagram socket (không sử dụng message queue)
        'task_max_request' => 5000,
        'task_tmpdir' => '/tmp',
        'task_worker_num' => 4, // Số lượng task worker
        'task_enable_coroutine' => true,
        'task_use_object' => true,

        // Logging
        'log_level' => 3, // INFO
        'log_file' => $log, // Đảm bảo $log chứa đường dẫn tuyệt đối
        // 'request_slowlog_file' => __DIR__ . '/logs/slow.log',

        // TCP Settings
        'input_buffer_size' => 2097152,
        'buffer_output_size' => 32 * 1024 * 1024,
        'tcp_fastopen' => true, // Bật Fast Open để cải thiện hiệu suất
        'max_conn' => 10000,
        'tcp_defer_accept' => 5,
        'open_tcp_keepalive' => true,
        'open_tcp_nodelay' => true, // Bật Nagle để giảm số lượng gói tin
        // 'pipe_buffer_size' => 128 * 1024 * 1024,
        'socket_buffer_size' => 128 * 1024 * 1024,

        // Heartbeat Settings
        'heartbeat_idle_time' => 600, // 10 phút
        'heartbeat_check_interval' => 60, // 1 phút

        // Websocket Settings
        'open_websocket_protocol' => true,
        'websocket_compression' => false,
        'open_websocket_ping_frame' => true,
        'open_websocket_pong_frame' => true,

        // 'ssl_cert_file' => '/www/server/panel/vhost/cert/oninapp.com/fullchain.pem',
        // 'ssl_key_file' => '/www/server/panel/vhost/cert/oninapp.com/privkey.pem',
        // 'ssl_verify_peer' => false,
        // Coroutine Settings
        'enable_coroutine' => true,
        'max_coroutine' => 5000, // Tăng số lượng coroutine nếu cần

        // Compression Settings
        'http_compression' => true,
        'http_compression_level' => 5, // Mức độ nén vừa phải
        'compression_min_length' => 20,

        // DNS Settings
        'dns_server' => '8.8.8.8:53',
        'dns_cache_refresh_time' => 60,

        // Preemptive Scheduler
        'enable_preemptive_scheduler' => 1, // Bật nếu cần thiết

        // Bật các giao thức cần thiết
        'open_http_protocol' => true,
        'open_http2_protocol' => true,
        'enable_static_handler' => true,
        // Bỏ các giao thức không cần thiết để giảm tải
        'open_mqtt_protocol' => false,
        // 'open_fastcgi_protocol' => false,
        'open_redis_protocol' => false,
    ],

    // Cấu hình Server
    'server' => [
        'host' => '0.0.0.0',
        'port' => 9501,
        'mode' => SWOOLE_PROCESS,
        'sock_type' => SWOOLE_SOCK_TCP
    ],
    'db' => [
        'dbhost' => '127.0.0.1',
        'dbname' => 'sql_oninapp_com',
        'dbuser' => 'sql_oninapp_com',
        'dbpassword' => '0a2b7e7ac2447',
        'charset' => 'utf8mb4',
    ],

];