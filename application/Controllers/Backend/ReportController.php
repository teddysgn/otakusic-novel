<?php

namespace App\Controllers\Backend;

use System\Core\BaseController;
use System\Libraries\Render;
use System\Libraries\Session;
use App\Models\PostsModel;
use App\Models\UsersModel;

class ReportController extends BaseController
{
    protected $cache;
    protected $slug;
    protected $limit;
    protected $name;
    protected $reportModel;
    protected $mangaModel;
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
        $this->reportModel      = new PostsModel('report');
        $this->mangaModel       = new PostsModel('manga');
        $this->slug             = 'vip';
        $this->slug_pagination  = 'vip';
        $this->folder_view      = 'vip';
        $this->folder_uploads   = 'public/uploads/vip/';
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
        $this->slug = admin_url('report');
        $fields = '*';
        $limit = $this->limit;
        
        $where = '1 = 1';
        $params = array();
        $order = 'created_at DESC';
        if(S_GET('q') != null){
            $where .= " AND (description LIKE ? OR name LIKE ?)";
            $params[] = "%" .S_GET('q') . "%";
            $params[] = "%" .S_GET('q') . "%";
        }
        
        if(S_GET('status') != null){
            $where .= " AND status = ?";
            $params[] = S_GET('status');
        }
        
        if(S_GET('type') != null){
            $where .= " AND type = ?";
            $params[] = S_GET('type');
        }
        
        // Danh sách Manga
        $reports = $this->reportModel->ListsFields($fields,  $where, $params, $order, 1, $limit);
      
        $this->data('reports', $reports);
        $this->data('paged', 1);
        $this->data('slug', $this->slug);
        $this->data('status', S_GET('status') ?? '');
        $this->data('type', S_GET('type') ?? '');
        $this->data('keysearch', S_GET('q') ?? '');
        $this->data('title', 'Admin | Danh sách báo cáo | Otakusic');
        $result = Render::html('Backend/report_index', $this->data);
        echo $result;
    }

    public function paged($paged = 1)
    {
        $this->slug = admin_url('report');
        $fields = '*';
        $limit = $this->limit;
        
        $where = '1 = 1';
        $params = array();
        $order = 'created_at DESC';
        
        if(S_GET('q') != null){
            $where .= " AND (description LIKE ? OR name LIKE ?)";
            $params[] = "%" .S_GET('q') . "%";
            $params[] = "%" .S_GET('q') . "%";
        }
        
        if(S_GET('status') != null){
            $where .= " AND status = ?";
            $params[] = S_GET('status');
        }
        
        if(S_GET('type') != null){
            $where .= " AND type = ?";
            $params[] = S_GET('type');
        }
        
        // Danh sách Users
        $reports = $this->reportModel->ListsFields($fields,  $where, $params, $order, $paged, $limit);
      
        $this->data('reports', $reports);
        $this->data('paged', $paged);
        $this->data('slug', $this->slug);
        $this->data('type', S_GET('type') ?? '');
        $this->data('status', S_GET('status') ?? '');
        $this->data('keysearch', S_GET('q') ?? '');
        $this->data('title', 'Admin | Danh sách báo cáo | Otakusic');
        $result = Render::html('Backend/report_index', $this->data);
        echo $result;
    }


    public function status($data)
    {
        header('Content-Type: application/json');
        $data = explode('-', $data);
        $id = $data[1];
        $status = $data[0];
        $current_status = $status == 'approved' ? 'pending' : 'approved';
        
        $this->reportModel->editPost('otakusic_report', $id, [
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
        $item = $this->reportModel->getById($id);

        if(empty($item)){
            $response = [
                'success' => false,
                'message' => 'Không thể xóa báo cáo',
            ];
            echo json_encode($response);
            exit;
        } else {
            $this->reportModel->deletePost( 'otakusic_report', $id);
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
