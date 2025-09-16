<?php

namespace App\Controllers\Backend;

use System\Core\BaseController;
use System\Libraries\Render;
use System\Libraries\Session;
use App\Models\PostsModel;
use App\Models\UsersModel;

class TranslatorController extends BaseController
{
    protected $cache;
    protected $slug;
    protected $limit;
    protected $name;
    protected $translatorModel;
    protected $userModel;
    protected $usersModel;
    protected $folder_view;
    protected $folder_uploads;
    protected $slug_pagination;
    protected $admin_user;
    protected $user;

    public function __construct()
    {
        error_reporting(0);
        load_helpers(['backend']);

        $this->translatorModel  = new PostsModel('translator');
        $this->chapterModel     = new PostsModel('chapters');
        $this->usersModel       = new UsersModel();
        $this->slug             = 'translator';
        $this->slug_pagination  = 'translator';
        $this->folder_view      = 'translator';
        $this->name             = 'translator';
        $this->limit            = 10;
        
        $user_id = Session::get('user_id') ?? $_COOKIE['otakusic_amme'];
        $this->user = $this->usersModel->getUserById($user_id);
        
        if($this->user['role'] != 'admin' && $this->user['role'] != 'creator'){
            redirect(base_url('permission'));
        }
    }

    public function index($paged = 1)
    {
        $this->slug = admin_url('translator');
        $fields = '*';
        $limit = $this->limit;
        
        $where = '1 = 1';
        $params = array();
        $order = 'created_at DESC';
        if(S_GET('q') != null){
            $where .= " AND (fullname LIKE ? OR user_name LIKE ?)";
            $params[] = "%" .S_GET('q') . "%";
            $params[] = "%" .S_GET('q') . "%";
        }
        
        if(S_GET('sort') != null){
            $order= S_GET('sort');
        }
        
        // Danh sách Manga
        $translators = $this->translatorModel->ListsFields($fields,  $where, $params, $order, 1, $limit);
      
        $this->data('translators', $translators);
        $this->data('paged', 1);
        $this->data('slug', $this->slug);
        $this->data('sort', S_GET('sort') ?? '');
        $this->data('keysearch', S_GET('q') ?? '');
        $this->data('title', 'Admin | Danh sách yêu cầu thành dịch giả| Otakusic');
        $result = Render::html('Backend/translator_index', $this->data);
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
            $where .= " AND (fullname LIKE ? OR user_name LIKE ?)";
            $params[] = "%" .S_GET('q') . "%";
            $params[] = "%" .S_GET('q') . "%";
        }
        
        if(S_GET('sort') != null){
            $order= S_GET('sort');
        }
        
        // Danh sách Users
        $translators = $this->translatorModel->ListsFields($fields,  $where, $params, $order, 1, $limit);
        
      
        $this->data('translators', $translators);
        $this->data('paged', $paged);
        $this->data('slug', $this->slug);
        $this->data('sort', S_GET('sort') ?? '');
        $this->data('keysearch', S_GET('q') ?? '');
        $this->data('title', 'Admin | Danh sách yêu cầu thành dịch giả| Otakusic');
        $result = Render::html('Backend/translator_index', $this->data);
        echo $result;
    }

    public function status($data)
    {
        header('Content-Type: application/json');
        $data = explode('-', $data);
        $id = $data[1];
        $status = $data[0];
        $current_status = $status == 'approved' ? 'pending' : 'approved';
        $this->translatorModel->editPost('otakusic_translator', $id, ['status' => $current_status]);
        $translators = $this->translatorModel->getById($id);
        $this->userModel->editPost('otakusic_user', $translators['user_id'], ['role' => 'translator']);
        $response = [
            'success' => true,
            'status'  => $current_status,
        ];
       
        
        // Xuất JSON
        echo json_encode($response);
    }

    public function delete($id)
    {
        $item = $this->translatorModel->getById($id);

        if(empty($item)){
            $response = [
                'success' => false,
                'message' => 'Không thể xóa yêu cầu',
            ];
            echo json_encode($response);
            exit;
        } else {
            $this->translatorModel->deletePost('otakusic_translator', $id);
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
