<?php

namespace App\Controllers\Backend;

use System\Core\BaseController;
use System\Libraries\Render;
use System\Libraries\Session;
use App\Models\PostsModel;
use App\Models\UsersModel;

class ReceiveController extends BaseController
{
    protected $slug;
    protected $limit;
    protected $name;
    protected $receiveModel;
    protected $userModel;
    protected $folder_view;
    protected $folder_uploads;
    protected $slug_pagination;
    protected $admin_user;
    protected $user;

    public function __construct()
    {
        load_helpers(['backend']);
        $this->userModel        = new UsersModel();
        $this->receiveModel     = new PostsModel('receive');
        $this->slug             = 'vip';
        $this->slug_pagination  = 'vip';
        $this->folder_view      = 'vip';
        $this->folder_uploads   = 'public/uploads/receive/';
        $this->name             = 'Chuyển tiền';
        $this->limit            = 10;
        
        $user_id = Session::get('user_id') ?? $_COOKIE['otakusic_amme'];
        $this->user = $this->userModel->getUserById($user_id);
        
        if($this->user['role'] != 'admin' && $this->user['role'] != 'creator'){
            redirect(base_url('permission'));
        }
    }

    public function index($paged = 1)
    {
        $this->slug = admin_url('receive');
        $fields = '*';
        $limit = $this->limit;
        
        $where = '1 = 1';
        $params = array();
        $order = 'created_at DESC';
        if(S_GET('q') != null){
            $where .= " AND (fullname LIKE ? OR bank_user LIKE ? OR bank_number LIKE ? OR bank_name LIKE ?)";
            $params[] = "%" .S_GET('q') . "%";
            $params[] = "%" .S_GET('q') . "%";
            $params[] = "%" .S_GET('q') . "%";
            $params[] = "%" .S_GET('q') . "%";
        }
        
        if(S_GET('sort') != null){
            $order= S_GET('sort');
        }
        
        if(S_GET('status') != null){
            $where .= " AND status = ?";
            $params[] = S_GET('status');
        }
        
        // Danh sách Manga
        $receives = $this->receiveModel->ListsFields($fields,  $where, $params, $order, 1, $limit);
      
        $this->data('receives', $receives);
        $this->data('paged', 1);
        $this->data('slug', $this->slug);
        $this->data('sort', S_GET('sort') ?? '');
        $this->data('keysearch', S_GET('q') ?? '');
        $this->data('title', 'Admin | Danh sách yêu cầu chuyển tiền | Otakusic');
        $result = Render::html('Backend/receive_index', $this->data);
        echo $result;
    }

    public function paged($paged = 1)
    {
        $this->slug = admin_url('receive');
        $fields = '*';
        $limit = $this->limit;
        
        $where = '1 = 1';
        $params = array();
        $order = 'created_at DESC';
        if(S_GET('q') != null){
            $where .= " AND (fullname LIKE ? OR bank_user LIKE ? OR bank_number LIKE ? OR bank_name LIKE ?)";
            $params[] = "%" .S_GET('q') . "%";
            $params[] = "%" .S_GET('q') . "%";
            $params[] = "%" .S_GET('q') . "%";
            $params[] = "%" .S_GET('q') . "%";
        }
        
        if(S_GET('sort') != null){
            $order= S_GET('sort');
        }
        
        if(S_GET('status') != null){
            $where .= " AND status = ?";
            $params[] = S_GET('status');
        }
        
        // Danh sách Manga
        $receives = $this->receiveModel->ListsFields($fields,  $where, $params, $order, $paged, $limit);
      
        $this->data('receives', $receives);
        $this->data('paged', $paged);
        $this->data('slug', $this->slug);
        $this->data('sort', S_GET('sort') ?? '');
        $this->data('keysearch', S_GET('q') ?? '');
        $this->data('title', 'Admin | Danh sách yêu cầu chuyển tiền | Otakusic');
        $result = Render::html('Backend/receive_index', $this->data);
        echo $result;
    }


    public function status($data)
    {
        header('Content-Type: application/json');
        $data = explode('-', $data);
        $id = $data[1];
        $status = $data[0];
        $current_status = $status == 'approved' ? 'pending' : 'approved';
        
        $this->receiveModel->editPost('otakusic_receive', $id, [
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
        
        $item = $this->receiveModel->getById($id);

        if(empty($item)){
            $response = [
                'success' => false,
                'message' => 'Không thể xóa yêu cầu',
            ];
            echo json_encode($response);
            exit;
        } else {
            $this->receiveModel->deletePost( 'otakusic_receive', $id);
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
