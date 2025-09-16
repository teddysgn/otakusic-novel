<?php

namespace App\Controllers\Backend;

use System\Core\BaseController;
use System\Libraries\Render;
use System\Libraries\Session;
use App\Models\PostsModel;
use App\Models\UsersModel;

class TaskController extends BaseController
{
    protected $cache;
    protected $slug;
    protected $limit;
    protected $name;
    protected $taskModel;
    protected $usertaskModel;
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
        $this->taskModel        = new PostsModel('tasks');
        $this->userTaskModel    = new PostsModel('user_tasks');
        $this->slug             = 'task';
        $this->slug_pagination  = 'task';
        $this->folder_view      = 'task';
        $this->folder_uploads   = 'public/uploads/task/';
        $this->name             = 'Task';
        $this->limit            = 20;
        
        $user_id = Session::get('user_id') ?? $_COOKIE['otakusic_amme'];
        $this->user = $this->userModel->getUserById($user_id);
        
        if($this->user['role'] != 'admin' && $this->user['role'] != 'creator'){
            redirect(base_url('permission'));
        }
    }

    public function index($paged = 1)
    {
        $this->slug = admin_url('task');
        $fields = '*';
        $limit = $this->limit;
        
        $where = '1 = 1';
        $params = array();
        $order = 'name ASC';
        if(S_GET('q') != null){
            $where .= " AND (name LIKE ? OR description LIKE ?)";
            $params[] = "%" .S_GET('q') . "%";
            $params[] = "%" .S_GET('q') . "%";
        }
        
        if(S_GET('status') != null){
            $where .= " AND status = ?";
            $params[] = S_GET('status');
        }
        
        if(S_GET('action_type') != null){
            $where .= " AND action_type = ?";
            $params[] = S_GET('action_type');
        }
        
        if(S_GET('type') != null){
            $where .= " AND type = ?";
            $params[] = S_GET('type');
        }
        
        if(S_GET('sort') != null){
            $order = S_GET('sort');
        }
        
        
        $tasks = $this->taskModel->ListsFields("*", $where, $params, $order, 1, $limit);
       
      
        $this->data('tasks', $tasks);
        $this->data('paged', 1);
        $this->data('slug', $this->slug);
        $this->data('status', S_GET('status') ?? '');
        $this->data('sort', S_GET('sort') ?? '');
        $this->data('action_type', S_GET('action_type') ?? '');
        $this->data('type', S_GET('type') ?? '');
        $this->data('keysearch', S_GET('q') ?? '');
        $this->data('title', 'Admin | Danh sách nhiệm vụ | Otakusic');
        $result = Render::html('Backend/task_index', $this->data);
        echo $result;
    }

    public function paged($paged = 1)
    {
        $this->slug = admin_url('task');
        $fields = '*';
        $limit = $this->limit;
        
        $where = '1 = 1';
        $params = array();
        $order = 'name ASC';
        if(S_GET('q') != null){
            $where .= " AND (name LIKE ? OR description LIKE ?)";
            $params[] = "%" .S_GET('q') . "%";
            $params[] = "%" .S_GET('q') . "%";
        }
        
        if(S_GET('status') != null){
            $where .= " AND status = ?";
            $params[] = S_GET('status');
        }
        
        if(S_GET('action_type') != null){
            $where .= " AND action_type = ?";
            $params[] = S_GET('action_type');
        }
        
        if(S_GET('type') != null){
            $where .= " AND type = ?";
            $params[] = S_GET('type');
        }
        
        if(S_GET('sort') != null){
            $order = S_GET('sort');
        }
        
        
        $tasks = $this->taskModel->ListsFields("*", $where, $params, $order, $paged, $limit);
       
      
        $this->data('tasks', $tasks);
        $this->data('paged', $paged);
        $this->data('slug', $this->slug);
        $this->data('status', S_GET('status') ?? '');
        $this->data('sort', S_GET('sort') ?? '');
        $this->data('action_type', S_GET('action_type') ?? '');
        $this->data('type', S_GET('type') ?? '');
        $this->data('keysearch', S_GET('q') ?? '');
        $this->data('title', 'Admin | Danh sách nhiệm vụ | Otakusic');
        $result = Render::html('Backend/task_index', $this->data);
        echo $result;
    }

    public function get($id)
    {
        header('Content-Type: application/json; charset=utf-8');
        $task = $this->taskModel->getById($id);

        echo json_encode([
                'task' => $task,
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
            'description'       => S_POST('description'),
            'xp_reward'         => S_POST('xp_reward'),
            'silver_reward'     => S_POST('silver_reward'),
            'status'            => S_POST('status'),
            'action_type'       => S_POST('action_type'),
            'type'              => S_POST('type'),
            'level_required'    => S_POST('level_required'),
            'target_url'        => S_POST('target_url') ?? null,
            'goal'              => S_POST('goal') ?? 1,
            'created_at'        => date('Y-m-d H:i:s'),
            'updated_at'        => date('Y-m-d H:i:s'),
        ];

        if ($data['name'] === '')       $errors[] = '<strong>Tên</strong> không được để trống.<br>';
        if ($data['description'] === '')     $errors[] = '<strong>Mô tả</strong> không được để trống.<br>';
        if ($data['xp_reward'] === '')     $errors[] = '<strong>Kinh nghiệm</strong> không được để trống.<br>';
        
        if (!in_array($data['status'], ['active','inactive'], true)) {
            $errors[] = '<strong>Trạng thái</strong> không hợp lệ.<br>';
        }
        
        if (!in_array($data['action_type'], ['read_specific', 'read_any', 'share_specific', 'share_any', 'search', 'login', 'level', 'update'], true)) {
            $errors[] = '<strong>Loại nhiệm vụ</strong> không hợp lệ.<br>';
        }
        
        if(in_array($data['action_type'], ['read_specific', 'share_specific', 'search'], true)){
            if($data['goal'] > 1){
                 $errors[] = '<strong>Số lượng</strong> không phù hợp.<br>';
            }
            
            if($data['target_url'] === ''){
                $errors[] = '<strong>Link/Từ khóa</strong> không được để trống.<br>';
            }
        }
        
        if($data['action_type'] == 'level'){
            if ((int)$data['level_required'] <= 1) {
                $errors[] = '<strong>Level yêu cầu</strong> không phù hợp (phải lớn hơn 1).<br>';
            }
        } else {
            if ((int)$data['level_required'] > 0) {
                $errors[] = '<strong>Level yêu cầu</strong> không dành cho loại nhiệm vụ này.<br>';
            }
        }
        
        if(!in_array($data['action_type'], ['read_any','share_any'], true) && $data['goal'] === 1){
            $errors[] = '<strong>Số lượng</strong> không phù hợp.<br>';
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

        $this->taskModel->insert($data);
        
    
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
            'description'       => S_POST('description'),
            'xp_reward'         => S_POST('xp_reward'),
            'silver_reward'     => S_POST('silver_reward'),
            'status'            => S_POST('status'),
            'action_type'       => S_POST('action_type'),
            'type'              => S_POST('type'),
            'level_required'    => S_POST('level_required'),
            'target_url'        => S_POST('target_url') ?? null,
            'goal'              => S_POST('goal') ?? 1,
            'created_at'        => date('Y-m-d H:i:s'),
            'updated_at'        => date('Y-m-d H:i:s'),
        ];

        if ($data['name'] === '')       $errors[] = '<strong>Tên</strong> không được để trống.<br>';
        if ($data['description'] === '')     $errors[] = '<strong>Mô tả</strong> không được để trống.<br>';
        if ($data['xp_reward'] === '')     $errors[] = '<strong>Kinh nghiệm</strong> không được để trống.<br>';
        
        if (!in_array($data['status'], ['active','inactive'], true)) {
            $errors[] = '<strong>Trạng thái</strong> không hợp lệ.<br>';
        }

        // Kiểm tra loại nhiệm vụ
        $validActions = ['read_specific', 'read_any', 'share_specific', 'share_any', 'search', 'login', 'level', 'update'];
        if (!in_array($data['action_type'], $validActions, true)) {
            $errors[] = '<strong>Loại nhiệm vụ</strong> không hợp lệ.<br>';
        }
        
        // Các loại cần target_url và chỉ cho phép goal <= 1
        if (in_array($data['action_type'], ['read_specific', 'share_specific', 'search'], true)) {
            if ((int)$data['goal'] > 1) {
                $errors[] = '<strong>Số lượng</strong> không phù hợp (tối đa là 1).<br>';
            }
            if (trim($data['target_url']) === '') {
                $errors[] = '<strong>Link/Từ khóa</strong> không được để trống.<br>';
            }
        }
        
        // Các loại không cần target_url và goal > 1
        if (in_array($data['action_type'], ['read_any', 'share_any'], true)) {
            if ((int)$data['goal'] <= 1) {
                $errors[] = '<strong>Số lượng</strong> không phù hợp (phải lớn hơn 1).<br>';
            }
            if (!empty($data['target_url'])) {
                $errors[] = '<strong>Link/Từ khóa</strong> không được nhập với loại nhiệm vụ này.<br>';
            }
        }
        
        if($data['action_type'] == 'level'){
            if ((int)$data['level_required'] <= 1) {
                $errors[] = '<strong>Level yêu cầu</strong> không phù hợp (phải lớn hơn 1).<br>';
            }
        } else {
            if ((int)$data['level_required'] > 0) {
                $errors[] = '<strong>Level yêu cầu</strong> không dành cho loại nhiệm vụ này.<br>';
            }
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

        $this->taskModel->editPost('otakusic_tasks', $id, $data);
        
    
        echo json_encode($response);
    }

    public function status($data)
    {
        header('Content-Type: application/json');
        $data = explode('-', $data);
        $id = $data[1];
        $status = $data[0];
        $current_status = $status == 'active' ? 'inactive' : 'active';
        
        $this->taskModel->editPost('otakusic_tasks', $id, [
                'status' => $current_status,
            ]);
            
        $response = [
            'success' => true,
            'status'  => $current_status,
        ];
       
        
        // Xuất JSON
        echo json_encode($response);
    }
    
    public function delete($id)
    {
        $item = $this->taskModel->getById($id);
        $userTasks = $this->userTaskModel->ListsFields("*", "task_id = ?", [$id], 'id DESC', 1, 100);
        foreach($userTasks['data'] as $userTask){
            $this->userTaskModel->deletePost('otakusic_user_tasks', $userTask['id']);
        }

        if(empty($item)){
            $response = [
                'success' => false,
                'message' => 'Không thể xóa nhiệm vụ',
            ];
            echo json_encode($response);
            exit;
        } else {
            $this->taskModel->deletePost('otakusic_tasks', $id);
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
