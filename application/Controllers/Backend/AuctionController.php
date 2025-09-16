<?php

namespace App\Controllers\Backend;

use System\Core\BaseController;
use System\Libraries\Render;
use System\Libraries\Session;
use App\Models\PostsModel;
use App\Models\UsersModel;

class AuctionController extends BaseController
{
    protected $cache;
    protected $slug;
    protected $limit;
    protected $name;
    protected $auctionModel;
    protected $frameModel;
    protected $bidModel;
    protected $folder_view;
    protected $folder_uploads;
    protected $slug_pagination;
    protected $admin_user;
    protected $user;

    public function __construct()
    {
        error_reporting(0);
        load_helpers(['backend']);
        $this->userModel        = new UsersModel();
        $this->auctionModel     = new PostsModel('auctions');
        $this->frameModel       = new PostsModel('frames');
        $this->bidModel         = new PostsModel('bids');
        $this->slug             = 'auction';
        $this->slug_pagination  = 'auction';
        $this->folder_view      = 'auction';
        $this->folder_uploads   = 'public/uploads/auction/';
        $this->name             = 'Vip';
        $this->limit            = 10;
        
        $user_id = Session::get('user_id') ?? $_COOKIE['otakusic_amme'];
        $this->user = $this->userModel->getUserById($user_id);
        
        if($this->user['role'] != 'admin' && $this->user['role'] != 'creator'){
            redirect(base_url('permission'));
        }
    }

    public function index($paged = 1)
    {
        $this->slug = admin_url('auction');
        $fields = '*';
        $limit = $this->limit;
        
        $where = '1 = 1';
        $params = array();
        $order = 'id DESC';
        
        
        if(S_GET('status') != null){
            $where .= " AND status = ?";
            $params[] = S_GET('status');
        }
        
        if(S_GET('type') != null){
            $where .= " AND type = " . S_GET('type');
        }
        
        if(S_GET('sort') != null){
            $order = S_GET('sort');
        }
        
        $auctions = $this->auctionModel->ListsFields("*", $where, $params, $order, 1, $limit);
        $frames = $this->frameModel->ListsFields("*", 'status = ?', ['active'], "type ASC", 1, 100);
        
        foreach($auctions['data'] as $key => $auction){
            $owner = $this->userModel->getUserById($auction['owner']);
            $auctions['data'][$key]['owner'] = $owner;
            
            $highest = $this->userModel->getUserById($auction['highest_bid_user_id']);
            $auctions['data'][$key]['highest'] = $highest;
            
            $frame = $this->frameModel->getById($auction['frame_id']);
            $auctions['data'][$key]['frame'] = $frame;
        }
        
        if (S_GET('q') != null) {
            $query = S_GET('q');
            $query = $this->removeVietnameseAccents($query); // chuẩn hóa từ người dùng
        
            $data = $auctions['data'];
        
            $filtered = array_filter($data, function ($item) use ($query) {
                if (isset($item['frame']['name'])) {
                    $frameName = $this->removeVietnameseAccents($item['frame']['name']);
                    return stripos($frameName, $query) !== false;
                }
                return false;
            });
        
            $auctions['data'] = array_values($filtered);
        }
      
        $this->data('auctions', $auctions);
        $this->data('frames', $frames);
        $this->data('paged', $paged);
        $this->data('slug', $this->slug);
        $this->data('status', S_GET('status') ?? '');
        $this->data('sort', S_GET('sort') ?? '');
        $this->data('keysearch', S_GET('q') ?? '');
        $this->data('title', 'Admin | Danh sách đấu giá | Otakusic');
        $result = Render::html('Backend/auction_index', $this->data);
        echo $result;
    }

    public function paged($paged = 1)
    {
        $this->slug = admin_url('auction');
        $fields = '*';
        $limit = $this->limit;
        
        $where = '1 = 1';
        $params = array();
        $order = 'id DESC';
        
        if(S_GET('status') != null){
            $where .= " AND status = ?";
            $params[] = S_GET('status');
        }
        
        if(S_GET('type') != null){
            $where .= " AND type = " . S_GET('type');
        }
        
        if(S_GET('sort') != null){
            $order = S_GET('sort');
        }
        
        $auctions = $this->auctionModel->ListsFields("*", $where, $params, $order, $paged, $limit);
        
        foreach($auctions['data'] as $key => $auction){
            $owner = $this->userModel->getUserById($auction['owner']);
            $auctions['data'][$key]['owner'] = $owner;
            
            $highest = $this->userModel->getUserById($auction['highest_bid_user_id']);
            $auctions['data'][$key]['highest'] = $highest;
            
            $frame = $this->frameModel->getById($auction['frame_id']);
            $auctions['data'][$key]['frame'] = $frame;
        }
        
        if (S_GET('q') != null) {
            $query = S_GET('q');
            $query = $this->removeVietnameseAccents($query); // chuẩn hóa từ người dùng
        
            $data = $auctions['data'];
        
            $filtered = array_filter($data, function ($item) use ($query) {
                if (isset($item['frame']['name'])) {
                    $frameName = $this->removeVietnameseAccents($item['frame']['name']);
                    return stripos($frameName, $query) !== false;
                }
                return false;
            });
        
            $auctions['data'] = array_values($filtered);
        }
      
        $this->data('auctions', $auctions);
        $this->data('paged', 1);
        $this->data('slug', $this->slug);
        $this->data('status', S_GET('status') ?? '');
        $this->data('sort', S_GET('sort') ?? '');
        $this->data('keysearch', S_GET('q') ?? '');
        $this->data('title', 'Admin | Danh sách đấu giá | Otakusic');
        $result = Render::html('Backend/auction_index', $this->data);
        echo $result;
    }


    public function status($data)
    {
        header('Content-Type: application/json');
        $data = explode('-', $data);
        $id = $data[1];
        $status = $data[0];
        $current_status = $status == 'active' ? 'ended' : 'active';
        
        $this->auctionModel->editPost('otakusic_auctions', $id, [
                'status' => $current_status,
            ]);
            
        $response = [
            'success' => true,
            'status'  => $current_status,
        ];
       
        
        // Xuất JSON
        echo json_encode($response);
    }
    
    private function removeVietnameseAccents($str) {
        $str = mb_strtolower($str, 'UTF-8'); // Đảm bảo dùng UTF-8
        $accents = [
            'a'=>'áàạảãâấầậẩẫăắằặẳẵ',
            'e'=>'éèẹẻẽêếềệểễ',
            'i'=>'íìịỉĩ',
            'o'=>'óòọỏõôốồộổỗơớờợởỡ',
            'u'=>'úùụủũưứừựửữ',
            'y'=>'ýỳỵỷỹ',
            'd'=>'đ'
        ];
        foreach ($accents as $non => $accentGroup) {
            $str = preg_replace('/['.$accentGroup.']/u', $non, $str);
        }
        return $str;
    }

}
