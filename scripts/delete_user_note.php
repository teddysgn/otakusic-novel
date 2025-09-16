<?php
try {
    // 1. Kết nối cơ sở dữ liệu
    $pdo = new PDO("mysql:host=localhost;dbname=u134300833_otakusic", "u134300833_otakusic", "Otakusic@2025");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec("SET time_zone = '+07:00'");

    // 2. Tính thời gian giới hạn (24 giờ trước) bằng PHP
    $limitTime = date('Y-m-d H:i:s', strtotime('-17 hours'));

    // 3. Xóa các bản ghi có created_at <= $limitTime
    $sql = "DELETE FROM otakusic_user_note WHERE created_at <= ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$limitTime]);

    // 4. In kết quả
    echo date('Y-m-d H:i:s') . " - Đã xóa " . $stmt->rowCount() . " bản ghi cũ hơn 24 giờ.";
} catch (PDOException $e) {
    // 5. Bắt lỗi kết nối hoặc SQL
    echo "Lỗi: " . $e->getMessage();
}
?>
