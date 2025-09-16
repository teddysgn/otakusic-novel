<?php

namespace App\Controllers\Backend;

use System\Core\BaseController;
use System\Libraries\Render;
use System\Libraries\Session;
use App\Models\PostsModel;
use App\Models\TermsModel;
use App\Models\UsersModel;

class NotificationController extends BaseController
{
    protected $slug;
    protected $limit;
    protected $chapterModel;
    protected $novelModel;
    protected $termModel;
    protected $userModel;
    protected $name;
    protected $folder_view;
    protected $folder_uploads;
    protected $admin_user;

    public function __construct()
    {
        load_helpers(['backend']);
        $this->limit            = 50;
        $this->folder_uploads   = 'public/uploads/novel/';
        $this->chapterModel     = new PostsModel('novel_chapters');
        $this->novelModel       = new PostsModel('novel');
        $this->userModel        = new UsersModel;
        $this->termModel        = new TermsModel();
        
        $user_id = Session::get('user_id') ?? $_COOKIE['otakusic_amme'];
        $this->admin_user = $this->userModel->getUserById($user_id);
    }

    public function novel()
    {
        $this->slug = admin_url('notification/novel');
        $fields = '*';
        $limit = $this->limit;
        
        $where = 'type = ? AND (created_role = ? OR created_role = ?) AND DATE(updated_at) = ? ';
        $params = array('self' , 'translator', 'creator', date('Y-m-d'));
        $order = 'updated_at DESC';
        
        
        $user_id = Session::get('user_id') ?? @$_COOKIE['otakusic_amme'];
        $user = $this->userModel->getUserById($user_id);
        
        if($user['role'] == 'author' || $user['role'] == 'translator' ){
            $where .= " AND (created_by = ?)";
            $params[] = $user['id'];
        }
        
        
        if(S_GET('q') != null){
            $where .= " AND (name LIKE ? OR slug LIKE ? OR origin_name LIKE ?)";
            $params[] = "%" .S_GET('q') . "%";
            $params[] = "%" .S_GET('q') . "%";
            $params[] = "%" .S_GET('q') . "%";
        }
        
        // Danh sách novel
        $novels = $this->novelModel->ListsFields($fields,  $where, $params, $order, 1, $limit);
        
        // Danh sách categories
        $categories = $this->termModel->getTerms('*');
        
        usort($categories, function ($a, $b) {
            return strcmp($a['slug'], $b['slug']);  // So sánh chuỗi 'name'
        });
        
        
        
        $this->data('categories', $categories);
        $this->data('user', $user);
        $this->data('novels', $novels);
        $this->data('paged', 1);
        $this->data('slug', $this->slug);
        $this->data('keysearch', S_GET('q') ?? '');
        $this->data('title', 'Admin | Danh sách thông báo | Otakusic');
        
        echo Render::html('Backend/notification_novel', $this->data);
    }
    
    public function chapter()
    {
        $this->slug = admin_url('notification/chapter');
        
        $user_id = Session::get('user_id') ?? @$_COOKIE['otakusic_amme'];
        $user = $this->userModel->getUserById($user_id);
        
        
        $fields = '*';
        $limit = $this->limit;
        $where = 'DATE(updated_at) = ? AND server_name IS NULL';
        $params = array(date('Y-m-d'));
        $order = 'CAST(chapter_name AS DECIMAL(10,2)) DESC';
        
        if(S_GET('q') != null){
            $where .= " AND ((chapter_title LIKE ? OR chapter_name LIKE ? OR novel_slug LIKE ?))";
            $params[] = "%" .S_GET('q') . "%";
            $params[] = "%" .S_GET('q') . "%";
            $params[] = "%" .create_slug(S_GET('q')) . "%";
        }
        

        // Danh sách novel
        $chapters = $this->chapterModel->ListsFields($fields,  $where, $params, $order, 1, $limit);

        $where = 'type = ? AND (created_role = ? OR created_role = ?) AND DATE(updated_at) = ? ';
        $params = array('self' , 'translator', 'creator', date('Y-m-d'));
        $order = 'updated_at DESC';
        
        if(S_GET('q') != null){
            $where .= " AND (name LIKE ? OR slug LIKE ? OR origin_name LIKE ?)";
            $params[] = "%" .S_GET('q') . "%";
            $params[] = "%" .S_GET('q') . "%";
            $params[] = "%" .S_GET('q') . "%";
        }
       
        // Danh sách novel
        $novels = $this->novelModel->ListsFields($fields,  $where, $params, $order, 1, $limit);
      
        $this->data('chapters', $chapters);
        $this->data('novels', $novels);
        $this->data('user', $user);
        $this->data('paged', 1);
        $this->data('slug', $this->slug);
        $this->data('keysearch', S_GET('q') ?? '');
        $this->data('title', 'Admin | Danh sách thông báo | Otakusic');
        
        echo Render::html('Backend/notification_chapter', $this->data);
    }
    
    public function paged($paged)
    {
        $this->slug = admin_url('novel');
        $fields = '*';
        $limit = $this->limit;
        $where = '1 = 1';
        $params = array();
        $order = 'updated_at DESC';
        if(S_GET('q') != null){
            $where .= " AND (name LIKE ? OR slug LIKE ? OR origin_name LIKE ?)";
            $params[] = "%" .S_GET('q') . "%";
            $params[] = "%" .S_GET('q') . "%";
            $params[] = "%" .S_GET('q') . "%";
        }
        
        if(S_GET('featured') != null){
            $where .= " AND (featured = ?)";
            $params[] = S_GET('featured');
        }

        if(S_GET('type') != null){
            $where .= " AND type = ?";
            $params[] = S_GET('type');
        }
        
        if(S_GET('finish') != null){
            $where .= " AND finish = ?";
            $params[] = S_GET('finish');
        }
        
        if(S_GET('role') != null){
            $where .= " AND updated_role = ?";
            $params[] = S_GET('role');
        }
         
        if(S_GET('sort') != null){
            $order= S_GET('sort');
        }
        
        if($this->admin_user['role'] == 'author' || $this->admin_user['role'] == 'translator' ){
            $where .= " AND (updated_by = ?)";
            $params[] = Session::get('user_id');
        }
        
        if(S_GET('time') != null){
            switch (S_GET('time')) {
                case 'today':
                    $where .= " AND DATE(updated_at) = ?";
                    $params[] = date('Y-m-d');
                    break;
                case 'week':
                    $where .= " AND YEARWEEK(updated_at, 1) = ?";
                    $params[] = date('oW');
                    break;
                case 'month':
                    $where .= " AND YEAR(updated_at) = ? AND MONTH(updated_at) = ?";
                    $params[] = date('Y');
                    $params[] = date('n');
                    break;
            }
        }
        
        // Danh sách Movies
        $novels = $this->novelModel->ListsFields($fields,  $where, $params, $order, $paged, $limit);
        // Danh sách categories
        $categories = $this->termModel->getTerms('*');
        
        usort($categories, function ($a, $b) {
            return strcmp($a['slug'], $b['slug']);  // So sánh chuỗi 'name'
        });
        
        $user_id = Session::get('user_id') ?? @$_COOKIE['otakusic_amme'];
        $user = $this->userModel->getUserById($user_id);
        
        $totalnovels = $this->novelModel->countPosts('otakusic_novel');
        
        $this->data('novels', $novels);
        $this->data('user', $user);
        $this->data('totalnovels', $totalnovels);
        $this->data('categories', $categories);
        $this->data('paged', $paged);
        $this->data('slug', $this->slug);
        $this->data('keysearch', S_GET('q') ?? '');
        $this->data('featured', S_GET('featured') ?? '');
        $this->data('finish', S_GET('finish') ?? '');
        $this->data('sort', S_GET('sort') ?? '');
        $this->data('type', S_GET('type') ?? '');
        $this->data('title', 'Admin | Danh sách truyện | Otakusic');
        $result = Render::html('Backend/novel_index', $this->data);
        echo $result;
    }

    public function get($slug)
    {
        header('Content-Type: application/json; charset=utf-8');
        $novel = $this->novelModel->getBySlug($slug);

        $categories = $this->termModel->getTerms('*');
        
        usort($categories, function ($a, $b) {
            return strcmp($a['slug'], $b['slug']);  // So sánh chuỗi 'name'
        });

        echo json_encode([
                'novel' => $novel,
                'categories' => $categories
            ]);
    }
    
    public function status($data)
    {
        header('Content-Type: application/json');
        $data = explode('-', $data);
        $id = $data[1];
        $status = $data[0];
        $current_status = $status == 'active' ? 'inactive' : 'active';
        $this->novelModel->editPost('otakusic_novel', $id, ['status' => $current_status]);
        
        
        $novel = $this->novelModel->getById($id);
        if($novel['updated_role'] == 'translator' && $current_status == 'active'){
            $user = $this->userModel->getById($novel['updated_by']);
            $this->userModel->editPost('otakusic_user', $novel['updated_by'], ['gold' => $user['gold'] + 20]);
        }
        
        $response = [
            'success' => true,
            'status'  => $current_status,
        ];
        
        // Xuất JSON
        echo json_encode($response);
    }
    
    public function featured($data)
    {
        header('Content-Type: application/json');
        $data = explode('-', $data);
        $id = $data[1];
        $featured = $data[0];
        $current_featured = $featured == 'yes' ? 'no' : 'yes';
        $this->novelModel->editPost('otakusic_novel', $id, ['featured' => $current_featured]);
        $response = [
            'success' => true,
            'featured'  => $current_featured,
        ];
       
        // Xuất JSON
        echo json_encode($response);
    }
    
    public function finish($data)
    {
        header('Content-Type: application/json');
        $data = explode('-', $data);
        $id = $data[1];
        $finish = $data[0];
        $current_finish = $finish == 'completed' ? 'ongoing' : 'completed';
        $this->novelModel->editPost('otakusic_novel', $id, ['finish' => $current_finish]);
        $response = [
            'success' => true,
            'finish'  => $current_finish,
        ];
       
        // Xuất JSON
        echo json_encode($response);
    }

    public function delete($id)
    {
        $item = $this->novelModel->getById($id);

        if(empty($item)){
            
            $response = [
                'success' => false,
                'message' => 'Không thể xóa truyện',
            ];
            echo json_encode($response);
            exit;
        } else {
            $dir = $this->folder_uploads . $item['slug'];
            $novels = $this->novelModel->ListsFields('slug',  "slug = ?", [$item['slug']], '', 1, 2000);
            foreach($novels['data'] as $novel){
                $this->chapterModel->deletePostCustom('otakusic_chapters', "novel_slug", $novel['slug']);
            }
            
            $this->novelModel->deletePost('otakusic_novel', $id);
            deleteDirectory($dir);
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
