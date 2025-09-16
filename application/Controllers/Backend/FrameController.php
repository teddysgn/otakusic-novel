<?php

namespace App\Controllers\Backend;

use System\Core\BaseController;
use System\Libraries\Render;
use System\Libraries\Session;
use App\Models\UsersModel;
use App\Models\PostsModel;

class FrameController extends BaseController
{
    protected $cache;
    protected $slug;
    protected $limit;
    protected $name;
    protected $userModel;
    protected $usersModel;
    protected $frameModel;
    protected $folder_view;
    protected $folder_uploads;
    protected $slug_pagination;
    protected $admin_user;
    protected $user;

    public function __construct()
    {
        load_helpers(['backend']);

        $this->frameModel       = new PostsModel('frames');
        $this->userModel        = new PostsModel('user');
        $this->usersModel       = new UsersModel();
        $this->slug             = 'frame';
        $this->slug_pagination  = 'frame';
        $this->folder_view      = 'frame';
        $this->folder_uploads   = 'public/uploads/frame/';
        $this->name             = 'Người dùng';
        $this->limit            = 20;
        
        $user_id = Session::get('user_id') ?? $_COOKIE['otakusic_amme'];
        $this->user = $this->usersModel->getUserById($user_id);
        if($this->user['role'] != 'admin' && $this->user['role'] != 'creator'){
            redirect(base_url('permission'));
        }
    }

    public function index($paged = 1)
    {
        $this->slug = admin_url('frame');
        $fields = '*';
        $limit = $this->limit;
        
        $where = '1 = 1';
        $params = array();
        $order = 'updated_at DESC';
        if(S_GET('q') != null){
            $where .= " AND name LIKE ?";
            $params[] = "%" .S_GET('q') . "%";
        }
        
        if(S_GET('type') != null){
            $where .= " AND (type = ?)";
            $params[] = S_GET('type');
        }
        
        if(S_GET('shape') != null){
            $where .= " AND (shape = ?)";
            $params[] = S_GET('shape');
        }
        
        if(S_GET('sort') != null){
            $order= S_GET('sort');
        }
        
        // Danh sách Manga
        $frames = $this->frameModel->ListsFields('*', $where, $params, $order, 1, $limit);
      
        $this->data('frames', $frames);
        $this->data('paged', $paged);
        $this->data('slug', $this->slug);
        $this->data('sort', S_GET('sort') ?? '');
        $this->data('type', S_GET('type') ?? '');
        $this->data('keysearch', S_GET('q') ?? '');
        $this->data('title', 'Admin | Danh sách khung hình | Otakusic');
        $result = Render::html('Backend/frame_index', $this->data);
        echo $result;
    }

    public function paged($paged = 1)
    {
        $this->slug = admin_url('frame');
        $fields = '*';
        $limit = $this->limit;
        
        $where = '1 = 1';
        $params = array();
        $order = 'updated_at DESC';
        if(S_GET('q') != null){
            $where .= " AND name LIKE ?";
            $params[] = "%" .S_GET('q') . "%";
        }
        
        if(S_GET('type') != null){
            $where .= " AND (type = ?)";
            $params[] = S_GET('type');
        }
        
        if(S_GET('shape') != null){
            $where .= " AND (shape = ?)";
            $params[] = S_GET('shape');
        }
        
        if(S_GET('sort') != null){
            $order= S_GET('sort');
        }
        
        // Danh sách Manga
        $frames = $this->frameModel->ListsFields('*', $where, $params, $order, $paged, $limit);
      
        $this->data('frames', $frames);
        $this->data('paged', 1);
        $this->data('slug', $this->slug);
        $this->data('sort', S_GET('sort') ?? '');
        $this->data('type', S_GET('type') ?? '');
        $this->data('keysearch', S_GET('q') ?? '');
        $this->data('title', 'Admin | Danh sách khung hình | Otakusic');
        $result = Render::html('Backend/frame_index', $this->data);
        echo $result;
    }

    public function get($id)
    {
        header('Content-Type: application/json; charset=utf-8');
        $frame = $this->frameModel->getById($id);

        echo json_encode([
                'frame' => $frame,
            ]);
    }

    public function add()
    {
        // 1. Header JSON
        header('Content-Type: application/json');
        
        // 2. Khởi tạo response mặc định
        $response = [
            'success' => false,
            'message' => '',
        ];
        $errors = [];

        $data = [
            'name'              => S_POST('name'),
            'frame_key'         => create_slug(S_POST('name')),
            'price'             => S_POST('price') ?? 0,
            'type'              => S_POST('type'),
            'shape'             => S_POST('shape'),
            'status'            => S_POST('status'),
            'required_vip'      => S_POST('required_vip') ?? null,
            'required_level'    => S_POST('required_level') ?? null,
            'created_at'        => date('Y-m-d H:i:s'),
            'updated_at'        => date('Y-m-d H:i:s'),
        ];
        

        $where  = 'frame_key';
        $params = $data['frame_key'];
        $exists = $this->frameModel->getByField($where, $params, '*');
        if (!empty($exists)) {
            http_response_code(422);
            echo json_encode(['success'=> false, 'message'=>'<strong>Tên khung</strong> đã tồn tại!<br>']);
            exit;
        }

        if ($data['name'] === '')       $errors[] = '<strong>Tên khung</strong> không được để trống.<br>';
        if ($data['shape'] === '')       $errors[] = '<strong>Dạng khung</strong> không được để trống.<br>';
        
        if (!in_array($data['status'], ['active','inactive'], true)) {
            $errors[] = '<strong>Trạng thái</strong> không hợp lệ.<br>';
        }
        
        if (!in_array($data['type'], ['vip','free', 'season', 'purchased', 'event', 'level'], true)) {
            $errors[] = '<strong>Loại khung</strong> không hợp lệ.<br>';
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
            
            
        // FILES
        if ($_FILES['picture']["error"] == 0 && $_FILES['picture']["name"] != '') {
            $src = $_FILES['picture']['tmp_name'];
            $originalName = $_FILES['picture']['name'];
            $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

            // Tạo thư mục nếu chưa có
            if (!file_exists($this->folder_uploads)) {
                mkdir($this->folder_uploads, 0777, true);
            }

            // Tạo tên file mới, giữ nguyên định dạng
            do {
                $newName = substr(bin2hex(random_bytes(10)), 0, 10) . '.' . $ext;
                $destination = $this->folder_uploads . $newName;
            } while (file_exists($destination));

            // Di chuyển file upload về đúng vị trí
            if (!move_uploaded_file($src, $destination)) {
                die('Không thể lưu ảnh upload.');
            }

            // Gán tên file vào DB
            $data['picture'] = $newName;
        }


        if( $_FILES['picture']["name"] == ''){
            unset($data['picture']);
        }

        $this->frameModel->insert( $data);
        
    
        echo json_encode($response);
    }

    public function edit($id)
    {
        // 1. Header JSON
        header('Content-Type: application/json');
        
        // 2. Khởi tạo response mặc định
        $response = [
            'success' => false,
            'message' => '',
        ];
        $errors = [];
        
        $data = [
            'name'              => S_POST('name'),
            'frame_key'         => create_slug(S_POST('name')),
            'price'             => S_POST('price') ?? 0,
            'type'              => S_POST('type'),
            'shape'             => S_POST('shape'),
            'status'            => S_POST('status'),
            'required_vip'      => S_POST('required_vip') ?? null,
            'required_level'    => S_POST('required_level') ?? null,
            'created_at'        => date('Y-m-d H:i:s'),
            'updated_at'        => date('Y-m-d H:i:s'),
        ];

        $where  = 'frame_key = ? AND id != ?';
        $params = [$data['frame_key'], $id];
        $exists = $this->frameModel->ListsFields("*", $where, $params, '', 1, 1);
        if (!empty($exists['data'])) {
            http_response_code(422);
            echo json_encode(['success'=>false, 'message'=>'Tên khung đã tồn tại!']);
            exit;
        }

        if ($data['name'] === '')       $errors[] = '<strong>Tên khung</strong> không được để trống.<br>';
        if ($data['shape'] === '')       $errors[] = '<strong>Dạng khung</strong> không được để trống.<br>';
        
        if (!in_array($data['status'], ['active','inactive'], true)) {
            $errors[] = '<strong>Trạng thái</strong> không hợp lệ.<br>';
        }
        
        if (!in_array($data['type'], ['vip','free', 'season', 'purchased', 'event', 'level'], true)) {
            $errors[] = '<strong>Loại khung</strong> không hợp lệ.<br>';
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
        // FILES
        if ($_FILES['picture']["error"] == 0 && $_FILES['picture']["name"] != '') {
            $src = $_FILES['picture']['tmp_name'];
            $originalName = $_FILES['picture']['name'];
            $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

            // Tạo thư mục nếu chưa có
            if (!file_exists($this->folder_uploads)) {
                mkdir($this->folder_uploads, 0777, true);
            }

            // Tạo tên file mới, giữ nguyên định dạng
            do {
                $newName = substr(bin2hex(random_bytes(10)), 0, 10) . '.' . $ext;
                $destination = $this->folder_uploads . $newName;
            } while (file_exists($destination));

            // Di chuyển file upload về đúng vị trí
            if (!move_uploaded_file($src, $destination)) {
                die('Không thể lưu ảnh upload.');
            }

            // Gán tên file vào DB
            $data['picture'] = $newName;

            // Xoá ảnh cũ nếu có
            $hidden_picture = $this->folder_uploads . S_POST('hidden_picture');
            if (file_exists($hidden_picture)) {
                unlink($hidden_picture);
            }
        }
        
        
        $users = $this->userModel->ListsFields('*', 'frame = ?', [S_POST('hidden_picture')], 'id ASC', 1, 100);
        foreach($users['data'] as $user){
            $this->userModel->editPost('otakusic_user', $user['id'], ['frame' => $newName]);
        }
        
        if( $_FILES['picture']["name"] == ''){
            unset($data['picture']);
        }

        $this->frameModel->editPost('otakusic_frames', $id, $data);
        
    
        echo json_encode($response);
    }

    public function status($data)
    {
        header('Content-Type: application/json');
        $data = explode('-', $data);
        $id = $data[1];
        $status = $data[0];
        $current_status = $status == 'active' ? 'inactive' : 'active';
        $this->frameModel->editPost('otakusic_frames', $id, ['status' => $current_status]);
        $response = [
            'success' => true,
            'status'  => $current_status,
        ];
       
        
        // Xuất JSON
        echo json_encode($response);
    }

    public function delete($id)
    {
        $item = $this->frameModel->getById($id);

        if(empty($item)){
            $response = [
                'success' => false,
                'message' => 'Không thể xóa khung này',
            ];
            echo json_encode($response);
            exit;
        } else {
            $this->frameModel->deletePost('otakusic_frames', $id);
            $file = $this->folder_uploads . $item['picture'];
            unlink($file);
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
