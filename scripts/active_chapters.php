<?php
date_default_timezone_set('Asia/Ho_Chi_Minh'); // đảm bảo cùng timezone
$current_time = date('Y-m-d H:i:s');

// $pdo = new PDO("mysql:host=89.116.229.187;dbname=srv8_otak_otakusic", "srv8_otak", "StrongPass@2025");
$pdo = new PDO("mysql:host=localhost;dbname=u134300833_otakusic", "u134300833_otakusic", "Otakusic@2025");
$sql = "UPDATE otakusic_chapters 
        SET status = 'active' 
        WHERE public_at < :current_time 
          AND status = 'inactive'";

$stmt = $pdo->prepare($sql);
$stmt->execute(['current_time' => $current_time]);
$affected = $stmt->rowCount();

echo "Đã cập nhật $affected dòng.\n";
?>
