<?php

namespace App\Controllers\Backend;

use System\Core\BaseController;
use System\Libraries\Render;
use System\Libraries\Session;
use App\Models\PostsModel;
use App\Models\UsersModel;

class CommentsController extends BaseController
{
    protected $cache;
    protected $slug;
    protected $limit;
    protected $name;    
    protected $commentsModel;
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

        $this->commentsModel    = new PostsModel('comments');
        $this->userModel        = new UsersModel;
        $this->slug             = 'comments';
        $this->slug_pagination  = 'comments';
        $this->folder_view      = 'comments';
        $this->folder_uploads   = 'public/uploads/comments/';
        $this->name             = 'comments';
        $this->limit            = 100;
        
        $user_id = Session::get('user_id') ?? $_COOKIE['otakusic_amme'];
        $this->user = $this->userModel->getUserById($user_id);
        
        if($this->user['role'] != 'admin' && $this->user['role'] != 'creator'){
            redirect(base_url('permission'));
        }
    }

    public function index($paged = 1)
    {
        $this->slug = admin_url('comments');
        $fields = '*';
        $limit = $this->limit;
        
        $where = '1 = 1';
        $params = array();
        $order = 'id DESC';
        if(S_GET('q') != null){
            $where .= " AND (fullname LIKE ? OR user_name LIKE ? OR manga_slug LIKE ? OR text LIKE ?)";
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
        $comments = $this->commentsModel->ListsFields($fields,  $where, $params, $order, 1, $limit);
      
        $this->data('comments', $comments);
        $this->data('paged', 1);
        $this->data('slug', $this->slug);
        $this->data('sort', S_GET('sort') ?? '');
        $this->data('keysearch', S_GET('q') ?? '');
        $this->data('title', 'Admin | Danh sách bình luận | Otakusic');
        $result = Render::html('Backend/comments_index', $this->data);
        echo $result;
    }

    public function paged($paged = 1)
    {
        $this->slug = admin_url('comments');
        $fields = '*';
        $limit = $this->limit;
        
        $where = '1 = 1';
        $params = array();
        $order = 'id DESC';
        if(S_GET('q') != null){
            $where .= " AND (fullname LIKE ? OR user_name LIKE ? OR manga_slug LIKE ? OR text LIKE ?)";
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
        
        // Danh sách Comments
        $comments = $this->commentsModel->ListsFields($fields,  $where, $params, $order, $paged, $limit);
        
      
        $this->data('comments', $comments);
        $this->data('paged', $paged);
        $this->data('slug', $this->slug);
        $this->data('sort', S_GET('sort') ?? '');
        $this->data('keysearch', S_GET('q') ?? '');
        $this->data('title', 'Admin | Danh sách bình luận | Otakusic');
        $result = Render::html('Backend/comments_index', $this->data);
        echo $result;
    }

    public function status($data)
    {
        header('Content-Type: application/json');
        $data = explode('-', $data);
        $id = $data[1];
        $status = $data[0];
        $current_status = $status == 'approved' ? 'hidden' : 'approved';
        $this->commentsModel->editPost('otakusic_comments', $id, ['status' => $current_status]);
        $response = [
            'success' => true,
            'status'  => $current_status,
        ];
       
        
        // Xuất JSON
        echo json_encode($response);
    }

    public function delete($id)
    {
        
        $item = $this->commentsModel->getById($id);

        if(empty($item)){
            $response = [
                'success' => false,
                'message' => 'Không thể xóa comment',
            ];
            echo json_encode($response);
            exit;
        } else {
            $this->commentsModel->deletePost( 'otakusic_comments', $id);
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
