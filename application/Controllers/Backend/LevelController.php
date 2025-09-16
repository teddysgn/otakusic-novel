<?php

namespace App\Controllers\Backend;

use System\Core\BaseController;
use System\Libraries\Render;
use System\Libraries\Session;
use App\Models\PostsModel;
use App\Models\TermsModel;
use App\Models\UsersModel;

class LevelController extends BaseController
{
    protected $slug;
    protected $limit;
    protected $levelModel;
    protected $userModel;
    protected $name;
    protected $folder_view;
    protected $folder_uploads;
    protected $admin_user;

    public function __construct()
    {
        load_helpers(['backend']);
        $this->limit            = 50;
        $this->folder_uploads   = 'public/uploads/level/';
        $this->userModel        = new UsersModel();
        $this->levelModel       = new PostsModel('level');
        
        $user_id = Session::get('user_id') ?? $_COOKIE['otakusic_amme'];
        $this->admin_user = $this->userModel->getUserById($user_id);
        
        $this->data('admin_user', $this->admin_user);
    }

    public function index($paged = 1)
    {
        $this->slug = admin_url('level');
        $fields = '*';
        $limit = $this->limit;
        
        $where = '1 = 1';
        $params = array();
        $order = 'level ASC';
        if(S_GET('q') != null){
            $where .= " AND (name LIKE ? OR level LIKE ?)";
            $params[] = "%" .S_GET('q') . "%";
            $params[] = "%" .S_GET('q') . "%";
        }
        
        if(S_GET('sort') != null){
            $order= S_GET('sort');
        }
       
        // Danh sách Manga
        $levels = $this->levelModel->ListsFields($fields,  $where, $params, $order, 1, $limit);
       
        
        $this->data('levels', $levels);
        $this->data('paged', $paged);
        $this->data('keysearch', S_GET('q') ?? '');
        $this->data('slug', $this->slug);
        $this->data('sort', S_GET('sort') ?? '');
        $this->data('title', 'Admin | Danh sách level | Otakusic');
        
        $result = Render::html('Backend/level_index', $this->data);
        
        echo $result;
    }
    
    public function paged($paged)
    {
        $this->slug = admin_url('level');
        $fields = '*';
        $limit = $this->limit;
        
        $where = '1 = 1';
        $params = array();
        $order = 'level ASC';
        if(S_GET('q') != null){
            $where .= " AND (name LIKE ? OR level LIKE ?)";
            $params[] = "%" .S_GET('q') . "%";
            $params[] = "%" .S_GET('q') . "%";
        }
        
        if(S_GET('sort') != null){
            $order= S_GET('sort');
        }
       
        // Danh sách Manga
        $levels = $this->levelModel->ListsFields($fields,  $where, $params, $order, $paged, $limit);
       
        
        $this->data('levels', $levels);
        $this->data('paged', $paged);
        $this->data('keysearch', S_GET('q') ?? '');
        $this->data('slug', $this->slug);
        $this->data('sort', S_GET('sort') ?? '');
        $this->data('title', 'Admin | Danh sách level | Otakusic');
        
        echo $result = Render::html('Backend/level_index', $this->data);
    }

    public function get($slug)
    {
        header('Content-Type: application/json; charset=utf-8');
        $level = $this->levelModel->getById($slug);

        echo json_encode([
                'level' => $level,
            ]);
    }

    public function edit($id)
    {
        header('Content-Type: application/json');
    
        $data = [
            'name'                  => S_POST('name'),
            'experience_required'   => S_POST('experience_required'),
        ];

         $response = [
                'success' => true,
                'message' => 'Cập nhật thành công!!!',
            ];
        
        $this->levelModel->editPost('otakusic_level', $id, $data);
        
    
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
        
        $data = [
            'id'                    => S_POST('level'),
            'level'                 => S_POST('level'),
            'name'                  => S_POST('name'),
            'experience_required'   => S_POST('experience_required'),
        ];
        
        $checkName = $this->levelModel->getById($data['level']);
      
        if(!empty($checkName)) {
            $errors[] = '<strong>Level</strong> đã tồn tại!<br>';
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

        $this->levelModel->addPost('otakusic_level', $data);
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
            
            $this->levelModel->deletePost('otakusic_level', $id);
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
