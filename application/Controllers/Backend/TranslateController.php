<?php

namespace App\Controllers\Backend;

use System\Core\BaseController;
use System\Libraries\Render;
use System\Libraries\Session;
use App\Models\PostsModel;
use App\Models\UsersModel;

class TranslateController extends BaseController
{
    protected $cache;
    protected $slug;
    protected $limit;
    protected $name;
    protected $translateModel;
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

        $this->translateModel   = new PostsModel('translate_requests');
        $this->userModel        = new UsersModel;
        $this->slug             = 'translate';
        $this->slug_pagination  = 'translate';
        $this->folder_view      = 'translate';
        $this->folder_uploads   = 'public/uploads/trans/';
        $this->name             = 'translate';
        $this->limit            = 10;
        
        $user_id = Session::get('user_id') ?? $_COOKIE['otakusic_amme'];
        $this->user = $this->userModel->getUserById($user_id);
        
        if($this->user['role'] != 'admin' && $this->user['role'] != 'creator'){
            redirect(base_url('permission'));
        }
    }

    public function index($paged = 1)
    {
        $this->slug = admin_url('translate');
        $fields = '*';
        $limit = $this->limit;
        
        $where = '1 = 1';
        $params = array();
        $order = 'created_at DESC';
        if(S_GET('q') != null){
            $where .= " AND (fullname LIKE ? OR user_name LIKE ? OR title LIKE ?)";
            $params[] = "%" .S_GET('q') . "%";
            $params[] = "%" .S_GET('q') . "%";
            $params[] = "%" .S_GET('q') . "%";
        }
        
        if(S_GET('sort') != null){
            $order= S_GET('sort');
        }
        
        // Danh sách Manga
        $translates = $this->translateModel->ListsFields($fields,  $where, $params, $order, 1, $limit);
      
        $this->data('translates', $translates);
        $this->data('paged', 1);
        $this->data('slug', $this->slug);
        $this->data('sort', S_GET('sort') ?? '');
        $this->data('keysearch', S_GET('q') ?? '');
        $this->data('title', 'Admin | Danh sách yêu cầu dịch truyện| Otakusic');
        $result = Render::html('Backend/translate_index', $this->data);
        echo $result;
    }

    public function paged($paged = 1)
    {
        $this->slug = admin_url('translate');
        $fields = '*';
        $limit = $this->limit;
        
        $where = '1 = 1';
        $params = array();
        $order = 'created_at DESC';
        if(S_GET('q') != null){
            $where .= " AND (fullname LIKE ? OR user_name LIKE ? OR title LIKE ?)";
            $params[] = "%" .S_GET('q') . "%";
            $params[] = "%" .S_GET('q') . "%";
            $params[] = "%" .S_GET('q') . "%";
        }
        
        if(S_GET('sort') != null){
            $order= S_GET('sort');
        }
        
        // Danh sách Users
        $translates = $this->translateModel->ListsFields($fields,  $where, $params, $order, $paged, $limit);
        
      
        $this->data('translates', $translates);
        $this->data('paged', $paged);
        $this->data('slug', $this->slug);
        $this->data('sort', S_GET('sort') ?? '');
        $this->data('keysearch', S_GET('q') ?? '');
        $this->data('title', 'Admin | Danh sách yêu cầu dịch truyện| Otakusic');
        $result = Render::html('Backend/translate_index', $this->data);
        echo $result;
    }

    public function get($id)
    {
        header('Content-Type: application/json; charset=utf-8');
        $translates = $this->translateModel->getById($id);

        echo json_encode([
                'translate' => $translates,
            ]);
    }

    public function status($data)
    {
        header('Content-Type: application/json');
        $data = explode('-', $data);
        $id = $data[1];
        $status = $data[0];
        $current_status = $status == 'approved' ? 'pending' : 'approved';
        $this->translateModel->editPost('otakusic_translate_requests', $id, ['status' => $current_status]);
        $response = [
            'success' => true,
            'status'  => $current_status,
        ];
       
        
        // Xuất JSON
        echo json_encode($response);
    }

    public function delete($id)
    {
        $item = $this->translateModel->getById($id);

        if(empty($item)){
            $response = [
                'success' => false,
                'message' => 'Không thể xóa yêu cầu',
            ];
            echo json_encode($response);
            exit;
        } else {
            $this->translateModel->deletePost('otakusic_translate_requests', $id);
            $file = $this->folder_uploads . $item['picture'];
            deleteFile($file);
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
