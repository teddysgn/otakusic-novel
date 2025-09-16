<?php

namespace App\Controllers\Backend;

use System\Core\BaseController;
use System\Libraries\Render;
use System\Libraries\Session;
use App\Models\PostsModel;
use App\Models\TermsModel;
use App\Models\UsersModel;

class CardController extends BaseController
{
    protected $slug;
    protected $limit;
    protected $levelModel;
    protected $userModel;
    protected $cardModel;
    protected $name;
    protected $folder_view;
    protected $folder_uploads;
    protected $admin_user;

    public function __construct()
    {
        load_helpers(['backend']);
        $this->limit            = 50;
        $this->folder_uploads   = 'public/uploads/card/';
        $this->userModel        = new UsersModel();
        $this->cardModel        = new PostsModel('card');
        
        $user_id = Session::get('user_id') ?? $_COOKIE['otakusic_novel'];
        $this->admin_user = $this->userModel->getUserById($user_id);
        
        $this->data('admin_user', $this->admin_user);
    }

    public function index($paged = 1)
    {
        $this->slug = admin_url('card');
        $fields = '*';
        $limit = $this->limit;
        
        $where = '1 = 1';
        $params = array();
        $order = 'id ASC';
        if(S_GET('q') != null){
            $where .= " AND (name LIKE ? OR other_name LIKE ? OR note :IKE ?)";
            $params[] = "%" .S_GET('q') . "%";
            $params[] = "%" .S_GET('q') . "%";
            $params[] = "%" .S_GET('q') . "%";
        }
        
        if(S_GET('sort') != null){
            $order= S_GET('sort');
        }
        
        if(S_GET('status') != null){
            $where .= " AND (status = ?)";
            $params[] = S_GET('status');
        }
       
        // Danh sách Manga
        $cards = $this->cardModel->ListsFields($fields,  $where, $params, $order, 1, $limit);
       
        
        $this->data('cards', $cards);
        $this->data('paged', $paged);
        $this->data('keysearch', S_GET('q') ?? '');
        $this->data('slug', $this->slug);
        $this->data('sort', S_GET('sort') ?? '');
        $this->data('title', 'Admin | Danh sách thẻ bài | Otakusic');
        
        $result = Render::html('Backend/card_index', $this->data);
        
        echo $result;
    }
    
    public function paged($paged)
    {
        $this->slug = admin_url('card');
        $fields = '*';
        $limit = $this->limit;
        
        $where = '1 = 1';
        $params = array();
        $order = 'id ASC';
        if(S_GET('q') != null){
            $where .= " AND (name LIKE ? OR other_name LIKE ? OR note :IKE ?)";
            $params[] = "%" .S_GET('q') . "%";
            $params[] = "%" .S_GET('q') . "%";
            $params[] = "%" .S_GET('q') . "%";
        }
        
        if(S_GET('sort') != null){
            $order= S_GET('sort');
        }
        
        if(S_GET('status') != null){
            $where .= " AND (status = ?)";
            $params[] = S_GET('status');
        }
       
        // Danh sách Manga
        $cards = $this->cardModel->ListsFields($fields,  $where, $params, $order, $paged, $limit);
       
        
        $this->data('cards', $cards);
        $this->data('paged', $paged);
        $this->data('keysearch', S_GET('q') ?? '');
        $this->data('slug', $this->slug);
        $this->data('sort', S_GET('sort') ?? '');
        $this->data('title', 'Admin | Danh sách thẻ bài | Otakusic');
        
        $result = Render::html('Backend/card_index', $this->data);
        
        echo $result;
    }

    public function get($id)
    {
        header('Content-Type: application/json; charset=utf-8');
        $card = $this->cardModel->getById($id);

        echo json_encode([
                'card' => $card,
            ]);
    }

    public function edit($id)
    {
        header('Content-Type: application/json');
    
        $data = [
            'other_name'            => S_POST('other_name'),
            'name'                  => S_POST('name'),
            'rate'                  => S_POST('rate'),
            'quantity'              => S_POST('quantity'),
            'stock'                 => S_POST('stock'),
            'status'                => S_POST('status'),
            'note'                  => S_POST('note'),
            'reward'                => S_POST('reward'),
        ];
        
        $errors = [];
        
        if ($data['name'] === '')       $errors[] = '<strong>Tên truyện</strong> không được để trống.<br>';
        if ($data['rate'] === 0)    $errors[] = '<strong>Tỷ lệ</strong> không được để trống.<br>';
        if ($data['quantity'] === 0)    $errors[] = '<strong>Số lượng</strong> không được để trống.<br>';
        if ($data['quantity'] < $data['stock'])    $errors[] = '<strong>Còn lại</strong> không được lớn hơn số lượng.<br>';
        if ($data['reward'] === 0)    $errors[] = '<strong>Phần thưởng</strong> không được để trống.<br>';
        if (!in_array($data['status'], ['active','inactive'], true)) {
            $errors[] = '<strong>Trạng thái</strong> không hợp lệ.<br>';
        }

        if (!empty($errors)) {
            http_response_code(422);
            $response['message'] = implode(' ', $errors);
            echo json_encode($response);
            exit;
        } else {
            $response = [
                'success' => true,
                'message' => 'Cập nhật thành công!!!',
            ];
        }
        
        $this->cardModel->editPost('otakusic_card', $id, $data);
        
    
        echo json_encode($response);
    }
    
    public function add()
    {
        // 1. Header JSON
        header('Content-Type: application/json; charset=utf-8');
        
        // 2. Khởi tạo response mặc định
        $response = [
            'success' => false,
            'message' => '',
        ];
        
        $errors = [];
        
        $data = [
            'other_name'            => S_POST('other_name'),
            'name'                  => S_POST('name'),
            'rate'                  => S_POST('rate'),
            'quantity'              => S_POST('quantity'),
            'stock'                 => S_POST('stock'),
            'status'                => S_POST('status'),
            'note'                  => S_POST('note'),
            'reward'                => S_POST('reward'),
        ];
        
        if ($data['name'] === '')       $errors[] = '<strong>Tên truyện</strong> không được để trống.<br>';
        if ($data['rate'] === 0)    $errors[] = '<strong>Tỷ lệ</strong> không được để trống.<br>';
        if ($data['quantity'] === 0)    $errors[] = '<strong>Số lượng</strong> không được để trống.<br>';
        if ($data['quantity'] < $data['stock'])    $errors[] = '<strong>Còn lại</strong> không được lớn hơn số lượng.<br>';
        if ($data['reward'] === 0)    $errors[] = '<strong>Phần thưởng</strong> không được để trống.<br>';
        if (!in_array($data['status'], ['active','inactive'], true)) {
            $errors[] = '<strong>Trạng thái</strong> không hợp lệ.<br>';
        }

        if (!empty($errors)) {
            http_response_code(422);
            $response['message'] = implode(' ', $errors);
            echo json_encode($response);
            exit;
        } else {
            $response = [
                'success' => true,
                'message' => 'Thêm thành công!!!',
            ];
        }

        $this->cardModel->addPost('otakusic_card', $data);
        echo json_encode($response);
    }
    
    public function status($data)
    {
        header('Content-Type: application/json');
        $data = explode('-', $data);
        $id = $data[1];
        $status = $data[0];
        $current_status = $status == 'active' ? 'inactive' : 'active';
        $this->cardModel->editPost('otakusic_card', $id, ['status' => $current_status]);
        
        $response = [
            'success' => true,
            'status'  => $current_status,
        ];
        
        // Xuất JSON
        echo json_encode($response);
    }

    public function delete($id)
    {
        $item = $this->levelModel->getById($id);

        if(empty($item)){
            
            $response = [
                'success' => false,
                'message' => 'Không thể xóa level',
            ];
            echo json_encode($response);
            exit;
        } else {
            
            $this->cardModel->deletePost('otakusic_card', $id);
        }
        
        $response = [
            'success' => true,
            'message'      => 'Xóa thành công',
            'id'        => $id
        ];
        
        // Xuất JSON
        echo json_encode($response);
    }
}
