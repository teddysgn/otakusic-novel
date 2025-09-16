<?php

namespace App\Controllers\Backend;

use System\Core\BaseController;
use System\Libraries\Render;
use System\Libraries\Session;
use App\Models\UsersModel;
use App\Models\PostsModel;

class UserController extends BaseController
{
    protected $cache;
    protected $slug;
    protected $limit;
    protected $name;
    protected $userModel;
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
        $this->slug             = 'user';
        $this->slug_pagination  = 'user';
        $this->folder_view      = 'user';
        $this->folder_uploads   = 'public/uploads/user/';
        $this->name             = 'Người dùng';
        $this->limit            = 10;
        
        $user_id = Session::get('user_id') ?? $_COOKIE['otakusic_amme'];
        $this->user = $this->userModel->getUserById($user_id);
        
        if($this->user['role'] != 'admin' && $this->user['role'] != 'creator'){
            redirect(base_url('permission'));
        }
    }

    public function index($paged = 1)
    {
        $this->slug = admin_url('user');
        $fields = '*';
        $limit = $this->limit;
        
        $where = 'role <> ?';
        $params = array('creator');
        $order = 'updated_at DESC';
        if(S_GET('q') != null){
            $where .= " AND (fullname LIKE ? OR username LIKE ?)";
            $params[] = "%" .S_GET('q') . "%";
            $params[] = "%" .S_GET('q') . "%";
        }
        
        if(S_GET('role') != null){
            $where .= " AND (role = ?)";
            $params[] = S_GET('role');
        }
        
        if(S_GET('gender') != null){
            $where .= " AND (gender = ?)";
            $params[] = S_GET('gender');
        }
        
        if(S_GET('sort') != null){
            $order= S_GET('sort');
        }
        
        // Danh sách Manga
        $users = $this->userModel->getUsersPage($where, $params, $order, 1, $limit);
      
        $this->data('users', $users);
        $this->data('paged', 1);
        $this->data('slug', $this->slug);
        $this->data('sort', S_GET('sort') ?? '');
        $this->data('role', S_GET('role') ?? '');
        $this->data('keysearch', S_GET('q') ?? '');
        $this->data('title', 'Admin | Danh sách người dùng | amme');
        $result = Render::html('Backend/user_index', $this->data);
        echo $result;
    }

    public function paged($paged = 1)
    {
        $this->slug = admin_url('user');
        $fields     = '*';
        $limit      = $this->limit;
        
        $where      = 'role <> ?';
        $params     = array('creator');
        $order      = 'updated_at DESC';
        if(S_GET('q') != null){
            $where .= " AND (fullname LIKE ? OR username LIKE ?)";
            $params[] = "%" .S_GET('q') . "%";
            $params[] = "%" .S_GET('q') . "%";
        }
        
        if(S_GET('role') != null){
            $where .= " AND (role = ?)";
            $params[] = S_GET('role');
        }
        
        if(S_GET('gender') != null){
            $where .= " AND (gender = ?)";
            $params[] = S_GET('gender');
        }
        
        if(S_GET('sort') != null){
            $order= S_GET('sort');
        }
     
        // Danh sách Users
        $users = $this->userModel->getUsersPage($where, $params, $order, $paged, $limit);
        
      
        $this->data('users', $users);
        $this->data('paged', $paged);
        $this->data('slug', $this->slug);
        $this->data('sort', S_GET('sort') ?? '');
        $this->data('role', S_GET('role') ?? '');
        $this->data('keysearch', S_GET('q') ?? '');
        $this->data('title', 'Admin | Danh sách người dùng | amme');
        $result = Render::html('Backend/user_index', $this->data);
        echo $result;
    }

    public function get($id)
    {
        header('Content-Type: application/json; charset=utf-8');
        $user = $this->userModel->getUserById($id);

        echo json_encode([
                'user' => $user,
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
            'username'          => S_POST('username'),
            'fullname'          => S_POST('fullname'),
            'password'          => md5(S_POST('password')),
            'status'            => S_POST('status'),
            'birthdate'         => S_POST('birthdate'),
            'phone'             => S_POST('phone'),
            'vip'               => S_POST('vip'),
            'silver'            => S_POST('silver'),
            'gold'              => S_POST('gold'),
            'role'              => S_POST('role'),
            'created_at'        => date('Y-m-d H:i:s'),
            'created_by'        => Session::get('user')['username'],
        ];
        

        $where  = 'username = ?';
        $params = [$data['username']];
        $exists = $this->userModel->getUsers( $where, $params, '', 1, 1);
        if (!empty($exists)) {
            http_response_code(422);
            echo json_encode(['success'=> false, 'message'=>'<strong>Username</strong> đã tồn tại!<br>']);
            exit;
        }

        if ($data['username'] === '')       $errors[] = '<strong>Username</strong> không được để trống.<br>';
        if ($data['password'] === '')     $errors[] = '<strong>Password</strong> không được để trống.<br>';
        if ($data['fullname'] === '')     $errors[] = '<strong>Họ tên</strong> không được để trống.<br>';
        if ($data['phone'] === '')    $errors[] = '<strong>Số điện thoại</strong> không được để trống.<br>';
        if ($data['role'] === '')    $errors[] = '<strong>Phân quyền</strong> không được để trống.<br>';
        
        if ($data['birthdate'] !== '') {
            if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $data['birthdate'])) {
                return $this->error('Ngày sinh không hợp lệ.');
            }

            $today = date('Y-m-d');
            if ($data['birthdate'] > $today) {
                $errors[] = '<strong>Ngày sinh</strong> không hợp lệ.<br>';
            }
        } 
        
        if (!in_array($data['status'], ['active','inactive'], true)) {
            $errors[] = '<strong>Trạng thái</strong> không hợp lệ.<br>';
        }
        if ($_POST['vip'] < 0) {
            $errors[] = '<strong>Vip không</strong> hợp lệ.<br>';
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
            
            
        // FILES
        if ($_FILES['avatar']["error"] == 0 && $_FILES['avatar']["name"] != '') {
            $src = $_FILES['avatar']['tmp_name'];
            $originalName = $_FILES['avatar']['name'];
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
            $data['avatar'] = $newName;
        }


        if( $_FILES['avatar']["name"] == ''){
            unset($data['avatar']);
        }

        $this->userModel->addUser( $data);
        
    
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
            'username'          => S_POST('username'),
            'fullname'          => S_POST('fullname'),
            'status'            => S_POST('status'),
            'birthdate'         => S_POST('birthdate'),
            'phone'             => S_POST('phone'),
            'vip'               => S_POST('vip'),
            'silver'            => S_POST('silver'),
            'gold'              => S_POST('gold'),
            'role'              => S_POST('role'),
            'updated_at'        => date('Y-m-d H:i:s'),
        ];
        
        if(S_POST('password') != ''){
            $data['password'] = md5(S_POST('password'));
        }

        $where  = 'username = ? AND id != ?';
        $params = [$data['username'], $id];
        $exists = $this->userModel->getUsers( $where, $params, '', 1, 1);
        if (!empty($exists)) {
            http_response_code(422);
            echo json_encode(['success'=>false, 'message'=>'Username đã tồn tại!']);
            exit;
        }

        if ($data['username'] === '')       $errors[] = '<strong>Username</strong> không được để trống.<br>';
        if ($data['fullname'] === '')     $errors[] = '<strong>Họ tên</strong> không được để trống.<br>';
        if ($data['phone'] === '')    $errors[] = '<strong>Số điện thoại</strong> không được để trống.<br>';
        if ($data['role'] === '')    $errors[] = '<strong>Phân quyền</strong> không được để trống.<br>';
        
        if ($data['birthdate'] !== '') {
            if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $data['birthdate'])) {
                return $this->error('Ngày sinh không hợp lệ.');
            }

            $today = date('Y-m-d');
            if ($data['birthdate'] > $today) {
                $errors[] = '<strong>Ngày sinh</strong> không hợp lệ.<br>';
            }
        } 
        if (!in_array($data['status'], ['active','inactive'], true)) {
            $errors[] = '<strong>Trạng thái</strong> không hợp lệ.<br>';
        }
        if ($_POST['vip'] < 0) {
            $errors[] = '<strong>Vip không</strong> hợp lệ.<br>';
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
        if ($_FILES['avatar']["error"] == 0 && $_FILES['avatar']["name"] != '') {
            $src = $_FILES['avatar']['tmp_name'];
            $originalName = $_FILES['avatar']['name'];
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
            $data['avatar'] = $newName;

            // Xoá ảnh cũ nếu có
            $hidden_picture = $this->folder_uploads . S_POST('hidden_picture');
            if (file_exists($hidden_picture)) {
                unlink($hidden_picture);
            }
        }


        if( $_FILES['avatar']["name"] == ''){
            unset($data['avatar']);
        }

        $this->userModel->updateUser($id, $data);
        
    
        echo json_encode($response);
    }

    public function status($data)
    {
        header('Content-Type: application/json');
        $data = explode('-', $data);
        $id = $data[1];
        $status = $data[0];
        $current_status = $status == 'active' ? 'inactive' : 'active';
        $this->userModel->updateUser($id, ['status' => $current_status]);
        $response = [
            'success' => true,
            'status'  => $current_status,
        ];
       
        
        // Xuất JSON
        echo json_encode($response);
    }

    public function delete($id)
    {
        $item = $this->userModel->getUserById($id);

        if(empty($item)){
            $response = [
                'success' => false,
                'message' => 'Không thể xóa truyện',
            ];
            echo json_encode($response);
            exit;
        } else {
            $this->userModel->deleteUser( $id);
            $file = $this->folder_uploads . $item['avatar'];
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
