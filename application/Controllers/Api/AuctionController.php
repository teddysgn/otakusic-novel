<?php

namespace App\Controllers\Api;

use System\Core\BaseController;
use System\Libraries\Render;
use App\Models\PostsModel;
use System\Libraries\Session;
use System\Drivers\Cache\UriCache;
use App\Models\UsersModel;
use System\Libraries\Validate;

class AuctionController extends BaseController
{
    protected $assets;
    protected $cache;
    protected $settings;
    protected $folder_uploads;
    protected $usersModel;
    protected $auctionModel;
    protected $bidModel;

    public function __construct()
    {
        load_helpers(['images']);
        load_helpers(['frontend']);
        
        $this->folder_uploads       = 'public/uploads/auction/';
        $this->auctionModel         = new PostsModel('auctions');
        $this->usersModel           = new UsersModel();
        $this->bidModel             = new PostsModel('bids');

        $cache_gzip = option('cache_gzip') ?? 0;
    }
    
    public function bidders()
    {
       header('Content-Type: application/json');
        
        $id = Session::get('user_id') ?? isset($_COOKIE['otakusic_novel']);
        // Kiểm tra đăng nhập nếu cần
        if (!$id) {
            return $this->error('Bạn chưa đăng nhập.');
        }
        
        $auction_id = isset($_POST['auction_id']) ? (int)$_POST['auction_id'] : 0;
        if (!$auction_id) {
            echo json_encode(['status' => 'error', 'message' => 'Thiếu ID phiên đấu giá']);
            exit;
        }
        
        $auction_id = (int)$_POST['auction_id']; // hoặc $_GET tùy cách gửi

        $from = 'otakusic_bids b JOIN otakusic_user u ON u.id = b.user_id';
        
        $where = "AND b.auction_id = $auction_id ORDER BY b.bid_time DESC";
        
        $select = 'b.bid_amount, b.bid_time, u.username';
        
        $bidders = $this->bidModel->getAllPostsByQuery($from, $where, $select);
        
        $bidders = array_map(function ($row) {
            return [
                'username' => $row['username'],
                'amount' => (int)$row['bid_amount'],
                'date' => date('d/m/Y H:i', strtotime($row['bid_time']))
            ];
        }, $bidders);
        
        echo json_encode([
            'status' => 'success',
            'bidders' => $bidders
        ]);
    }
    
    public function join()
    {
        header('Content-Type: application/json');
    
        $user_id = Session::get('user_id') ?? $_COOKIE['otakusic_novel'];
        $user = $this->usersModel->getUserById($user_id);
        if (!$user_id) {
            echo json_encode(['status' => 'error', 'message' => 'Bạn chưa đăng nhập']);
            exit;
        }
    
        $auction_id = isset($_POST['auction_id']) ? (int)$_POST['auction_id'] : 0;
        $bid_amount = isset($_POST['bid_amount']) ? (int)$_POST['bid_amount'] : 0;
    
        if (!$auction_id || !$bid_amount) {
            echo json_encode(['status' => 'error', 'message' => 'Thiếu dữ liệu đầu vào']);
            exit;
        }
        
        if ($user['silver'] < $bid_amount) {
            echo json_encode(['status' => 'error', 'message' => 'Bạn không đủ xu bạc']);
            exit;
        }
    
        // Lấy thông tin phiên đấu giá
        $auction = $this->auctionModel->getById($auction_id);
        if (!$auction) {
            echo json_encode(['status' => 'error', 'message' => 'Phiên đấu giá không tồn tại']);
            exit;
        }
    
        // Kiểm tra trạng thái và thời gian đấu giá
        if ($auction['status'] !== 'active' || strtotime($auction['end_time']) < time()) {
            echo json_encode(['status' => 'error', 'message' => 'Phiên đấu giá đã kết thúc']);
            exit;
        }
    
        // Kiểm tra giá hợp lệ
        $min_bid = max($auction['starting_price'], $auction['highest_bid'] + 1);
        if ($bid_amount < $min_bid) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Giá đặt phải từ ' . number_format($min_bid) . ' xu trở lên'
            ]);
            exit;
        }
        
        $this->usersModel->updateUser($user_id, ['silver' => $user['silver'] - $bid_amount]);
    
        // Thêm bid mới
        $this->bidModel->insert([
            'auction_id' => $auction_id,
            'user_id'    => $user_id,
            'bid_amount' => $bid_amount,
            'bid_time'   => date('Y-m-d H:i:s')
        ]);
    
        if($auction['highest_bid'] < $bid_amount){
            // Cập nhật phiên đấu giá với giá mới
            $this->auctionModel->editPost('otakusic_auctions', $auction_id, [
                'highest_bid' => $bid_amount,
                'highest_bid_user_id' => $user_id
            ]);
        }
        
    
        echo json_encode(['status' => 'success', 'message' => 'Đặt giá thành công']);
        exit;
    }
}