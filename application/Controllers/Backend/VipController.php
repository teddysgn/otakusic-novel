<?php

namespace App\Controllers\Backend;

use System\Core\BaseController;
use System\Libraries\Render;
use System\Libraries\Session;
use App\Models\PostsModel;
use App\Models\UsersModel;

class VipController extends BaseController
{
    protected $cache;
    protected $slug;
    protected $limit;
    protected $name;
    protected $vipModel;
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
        $this->vipModel         = new PostsModel('vip_requests');
        $this->slug             = 'vip';
        $this->slug_pagination  = 'vip';
        $this->folder_view      = 'vip';
        $this->folder_uploads   = 'public/uploads/vip/';
        $this->name             = 'Vip';
        $this->limit            = 10;
        
        $user_id                = Session::get('user_id') ?? $_COOKIE['otakusic_amme'];
        $this->user             = $this->userModel->getUserById($user_id);
        
        if($this->user['role'] != 'admin' && $this->user['role'] != 'creator'){
            redirect(base_url('permission'));
        }
    }

    public function index($paged = 1)
    {
        $this->slug = admin_url('vip');
        $fields = '*';
        $limit = $this->limit;
        
        $where = '1 = 1';
        $params = array();
        $order = 'created_at DESC';
        if(S_GET('q') != null){
            $where .= " AND (fullname LIKE ? OR user_name LIKE ? OR current_vip LIKE ? OR vip_level LIKE ?)";
            $params[] = "%" .S_GET('q') . "%";
            $params[] = "%" .S_GET('q') . "%";
            $params[] = "%" .S_GET('q') . "%";
            $params[] = "%" .S_GET('q') . "%";
        }
        
        if(S_GET('sort') != null){
            $order= S_GET('sort');
        }
        
        // Danh sách Manga
        $vips = $this->vipModel->ListsFields($fields,  $where, $params, $order, 1, $limit);
      
        $this->data('vips', $vips);
        $this->data('paged', 1);
        $this->data('slug', $this->slug);
        $this->data('sort', S_GET('sort') ?? '');
        $this->data('keysearch', S_GET('q') ?? '');
        $this->data('title', 'Admin | Danh sách yêu cầu nâng vip | Otakusic');
        $result = Render::html('Backend/vip_index', $this->data);
        echo $result;
    }

    public function paged($paged = 1)
    {
        $this->slug = admin_url('vip');
        $fields = '*';
        $limit = $this->limit;
        
        $where = '1 = 1';
        $params = array();
        $order = 'created_at DESC';
        if(S_GET('q') != null){
            $where .= " AND (fullname LIKE ? OR user_name LIKE ? OR current_vip LIKE ? OR vip_level LIKE ?)";
            $params[] = "%" .S_GET('q') . "%";
            $params[] = "%" .S_GET('q') . "%";
            $params[] = "%" .S_GET('q') . "%";
            $params[] = "%" .S_GET('q') . "%";
        }
        
        if(S_GET('sort') != null){
            $order= S_GET('sort');
        }
        
        // Danh sách Users
        $vips = $this->vipModel->ListsFields($fields,  $where, $params, $order, $paged, $limit);
        
      
        $this->data('vips', $vips);
        $this->data('paged', $paged);
        $this->data('slug', $this->slug);
        $this->data('sort', S_GET('sort') ?? '');
        $this->data('keysearch', S_GET('q') ?? '');
        $this->data('title', 'Admin | Danh sách yêu cầu nâng vip | Otakusic');
        $result = Render::html('Backend/vip_index', $this->data);
        echo $result;
    }


    public function status($data)
    {
        header('Content-Type: application/json');
        $data = explode('-', $data);
        $id = $data[1];
        $status = $data[0];
        $current_status = $status == 'approved' ? 'pending' : 'approved';
        $item = $this->vipModel->getById($id);
        
        $this->vipModel->editPost('otakusic_vip_requests', $id, [
            'status' => $current_status,
            ]);
        $this->userModel->updateUser($item['user_id'], [
            'vip' => $item['vip_level'],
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
        
        $item = $this->vipModel->getById($id);

        if(empty($item)){
            $response = [
                'success' => false,
                'message' => 'Không thể xóa yêu cầu',
            ];
            echo json_encode($response);
            exit;
        } else {
            $this->vipModel->deletePost( 'otakusic_vip_requests', $id);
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
