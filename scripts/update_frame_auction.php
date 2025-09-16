<?php
// Kết nối CSDL
$pdo = new PDO("mysql:host=localhost;dbname=u134300833_otakusic", "u134300833_otakusic", "Otakusic@2025");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

date_default_timezone_set('Asia/Ho_Chi_Minh');
$now = date('Y-m-d H:i:s');

// 1. Lấy các phiên đấu giá đã kết thúc nhưng chưa xử lý
$sql = "SELECT * FROM otakusic_auctions WHERE end_time <= :now AND status = 'active'";
$stmt = $pdo->prepare($sql);
$stmt->execute(['now' => $now]);
$auctions = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($auctions as $auction) {
    $auctionId = $auction['id'];
    $frameId   = $auction['frame_id'];
    $winnerId  = $auction['highest_bid_user_id'];
    $ownerId   = $auction['owner'];

    if (!$winnerId) {
        // Không có người đấu giá, chỉ cập nhật trạng thái
        $update = $pdo->prepare("UPDATE otakusic_auctions SET status = 'ended' WHERE id = ?");
        $update->execute([$auctionId]);
        continue;
    }

    // 2. Lấy frame_key từ bảng frame
    $stmtFrame = $pdo->prepare("SELECT frame_key FROM otakusic_frames WHERE id = ?");
    $stmtFrame->execute([$frameId]);
    $frame = $stmtFrame->fetch(PDO::FETCH_ASSOC);

    if (!$frame) {
        echo "❌ Không tìm thấy frame với ID $frameId\n";
        continue;
    }

    $frameKey = $frame['frame_key'];

    // 3. Xoá frame khỏi user cũ (nếu có)
    $deleteOld = $pdo->prepare("DELETE FROM otakusic_user_frames WHERE user_id = ? AND frame_key = ?");
    $deleteOld->execute([$ownerId, $frameKey]);

    // 4. Thêm frame cho user mới (nếu chưa có)
    $checkExist = $pdo->prepare("SELECT id FROM otakusic_user_frames WHERE user_id = ? AND frame_key = ?");
    $checkExist->execute([$winnerId, $frameKey]);

    if (!$checkExist->fetch()) {
        $insert = $pdo->prepare("INSERT INTO otakusic_user_frames (user_id, frame_key, created_at) VALUES (?, ?, ?)");
        $insert->execute([$winnerId, $frameKey, $now]);
    }

    // 5. Trả lại xu cho tất cả người đặt giá, bao gồm cả người thắng (nếu đặt nhiều lần)
    $stmtRefund = $pdo->prepare("
        SELECT user_id, SUM(bid_amount) AS total_bid 
        FROM otakusic_bids 
        WHERE auction_id = :auction_id 
        GROUP BY user_id
    ");
    $stmtRefund->execute(['auction_id' => $auctionId]);
    $allBidders = $stmtRefund->fetchAll(PDO::FETCH_ASSOC);

    // Lấy mức giá thắng cuối cùng của winner
    $finalBidStmt = $pdo->prepare("
        SELECT bid_amount 
        FROM otakusic_bids 
        WHERE auction_id = :auction_id AND user_id = :winner_id 
        ORDER BY bid_amount DESC LIMIT 1
    ");
    $finalBidStmt->execute([
        'auction_id' => $auctionId,
        'winner_id' => $winnerId
    ]);
    $finalBidRow = $finalBidStmt->fetch(PDO::FETCH_ASSOC);
    $finalBidAmount = $finalBidRow ? $finalBidRow['bid_amount'] : 0;

    foreach ($allBidders as $bidder) {
        $userId = $bidder['user_id'];
        $totalBid = $bidder['total_bid'];
        $refundAmount = $totalBid;
    
        if ($userId == $winnerId) {
            // Người thắng, hoàn lại phần dư nếu có, không trừ phí
            $refundAmount = $totalBid - $finalBidAmount;
        } else {
            // Người thua, hoàn lại 95% (trừ 5% phí)
            $refundAmount = $totalBid * 0.95;
        }
    
        if ($refundAmount > 0) {
            // 1. Cộng xu lại
            $updateCoins = $pdo->prepare("
                UPDATE otakusic_users 
                SET coins = coins + :amount 
                WHERE id = :user_id
            ");
            $updateCoins->execute([
                'amount' => $refundAmount,
                'user_id' => $userId
            ]);
    
            echo "💰 Trả lại $refundAmount xu cho User #$userId (phiên $auctionId)\n";
    
            // 2. Gửi thông báo
            $message = "Phiên đấu giá đã kết thúc. Bạn được hoàn lại $refundAmount xu" . 
                       ($userId == $winnerId ? "." : " (sau khi trừ phí 5%).");
            $insertNotify = $pdo->prepare("
                INSERT INTO otakusic_notifications (user_id, message, type, created_at)
                VALUES (:user_id, :message, :type, :created_at)
            ");
            $insertNotify->execute([
                'user_id' => $userId,
                'message' => $message,
                'type' => 'auction_refund',
                'is_read' => 0,
                'created_at' => $now
            ]);
        }
    }


    // 6. Cập nhật trạng thái phiên đấu giá
    $update = $pdo->prepare("UPDATE otakusic_auctions SET status = 'ended' WHERE id = ?");
    $update->execute([$auctionId]);

    echo "✅ Đã xử lý phiên đấu giá #$auctionId - Người thắng: User #$winnerId\n";
    
    // Gửi thông báo cho người thắng
    $winnerMessage = "🎉 Chúc mừng! Bạn đã chiến thắng phiên đấu giá và nhận được frame '$frameKey'.";
    $insertWinnerNotify = $pdo->prepare("
        INSERT INTO otakusic_notifications (user_id, message, type, created_at)
        VALUES (:user_id, :message, :type, :created_at)
    ");
    $insertWinnerNotify->execute([
        'user_id' => $winnerId,
        'message' => $winnerMessage,
        'is_read' => 0,
        'type' => 'auction_win',
        'created_at' => $now
    ]);
}

echo "🎯 Cronjob hoàn tất lúc $now\n";
?>
