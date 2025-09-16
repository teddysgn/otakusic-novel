<?php

namespace App\Controllers\Backend;

use System\Core\BaseController;
use System\Libraries\Render;
use System\Libraries\Session;
use App\Models\PostsModel;
use App\Models\TermsModel;
use App\Models\UsersModel;

class ChapterController extends BaseController
{
    protected $slug;
    protected $limit;
    protected $chapterModel;
    protected $novelModel;
    protected $name;
    protected $folder_view;
    protected $folder_uploads;
    protected $userModel;
    protected $admin_user;

    public function __construct()
    {
        load_helpers(['backend']);
        $this->limit            = 50;
        $this->chapterModel     = new PostsModel('novel_chapters');
        $this->novelModel       = new PostsModel('novel');
        $this->userModel        = new UsersModel();
        $this->folder_uploads   = 'public/uploads/chapter/';
    }

    public function index($id)
    {
        $this->slug = manga_form($id);
        $fields = '*';
        $limit = $this->limit;
        $where = 'novel_id LIKE ?';
        $params = array($id);
        $order = 'CAST(chapter_name AS DECIMAL(10,2)) DESC';
        
        if(S_GET('sort') != null){
            switch(S_GET('sort')){
                case 'chapter_name ASC':
                    $order = 'CAST(chapter_name AS DECIMAL(10,2)) ASC';
                    break;
                case 'chapter_name DESC':
                    $order = 'CAST(chapter_name AS DECIMAL(10,2)) DESC';
                    break;
                case 'updated_at DESC':
                    $order = 'updated_at DESC';
                    break;
                default:
                    $order= $_GET['sort'];
                    break;
            }
        }
    

        if(S_GET('q') != null){
            $where .= " AND ((chapter_title LIKE ? OR chapter_name LIKE ?))";
            $params[] = "%" .S_GET('q') . "%";
            $params[] = "%" .S_GET('q') . "%";
        }
        
        $user_id = Session::get('user_id') ?? @$_COOKIE['otakusic_novel'];
        $user = $this->userModel->getUserById($user_id);
        
        // Danh sách novel
        $chapters = $this->chapterModel->ListsFields($fields,  $where, $params, $order, 1, $limit);
        $total = $this->chapterModel->ListsFields($fields,  $where, $params, $order, 1, 10000);
        $totalChapters = count($total['data']);

        $novel = $this->novelModel->getById($id);
        
        $this->data('chapters', $chapters);
        $this->data('user', $user);
        $this->data('totalChapters', $totalChapters);
        $this->data('novel', $novel);
        $this->data('paged', 1);
        $this->data('slug', $this->slug);
        $this->data('sort', S_GET('sort') ?? '');
        $this->data('keysearch', S_GET('q') ?? '');
        $this->data('title', 'Admin | Danh sách Chapter | Otakusic');
        
       
        
        if(S_GET('type') == null){
            echo $result = Render::html('Backend/chapter_index', $this->data);
        } else if(S_GET('type') == 'api'){
            echo $result = Render::html('Backend/chapter_admin', $this->data);
        }
    }
    
    public function paged($id, $paged = 1)
    {
        $this->slug = novel_form($id );
        $fields = '*';
        $limit = $this->limit;
        
        $where = 'novel_id LIKE ?';
        $params = array($id);
        $order = 'CAST(chapter_name AS DECIMAL(10,2)) DESC';
        
        if(S_GET('sort') != null){
            switch(S_GET('sort')){
                case 'chapter_name ASC':
                    $order = 'CAST(chapter_name AS DECIMAL(10,2)) ASC';
                    break;
                case 'chapter_name DESC':
                    $order = 'CAST(chapter_name AS DECIMAL(10,2)) DESC';
                    break;
                case 'updated_at DESC':
                    $order = 'updated_at DESC';
                    break;
                default:
                    $order= $_GET['sort'];
                    break;
            }
            
        }

        if(S_GET('q') != null){
            $where .= " AND ((chapter_title LIKE ? OR chapter_name LIKE ?))";
            $params[] = "%" .S_GET('q') . "%";
            $params[] = "%" .S_GET('q') . "%";
        }
        
        // Danh sách novel
        $chapters = $this->chapterModel->ListsFields($fields,  $where, $params, $order, $paged, $limit);
        $total = $this->chapterModel->ListsFields($fields,  $where, $params, $order, 1, 10000);
        $totalChapters = count($total['data']);

        $novel = $this->novelModel->getById($id);
        
        $user_id = Session::get('user_id') ?? @$_COOKIE['otakusic_novel'];
        $user = $this->userModel->getUserById($user_id);
        
        $this->data('chapters', $chapters);
        $this->data('user', $user);
        $this->data('totalChapters', $totalChapters);
        $this->data('novel', $novel);
        $this->data('paged', $paged);
        $this->data('slug', $this->slug);
        $this->data('sort', S_GET('sort') ?? '');
        $this->data('keysearch', S_GET('q') ?? '');
        $this->data('title', 'Admin | Danh sách Chapter | Otakusic');
        
        if($novel['type'] == 'self'){
            $result = Render::html('Backend/chapter_index', $this->data);
        } else if($novel['type'] == 'crawl') {
            $result = Render::html('Backend/chapter_admin', $this->data);
        }
        
        echo $result;
    }

    public function get($id)
    {
        header('Content-Type: application/json; charset=utf-8');
        $chapter = $this->chapterModel->getById($id);

        $chapter['public_at'] = date('d/m/Y H:i');

        echo json_encode($chapter);
    }

    public function edit($id)
    {
        $errors = [];
    
        $newName = S_POST('chapter_name');
        $newSlug = create_slug($newName);
        $data = [
            'chapter_name'  => $newName,
            'chapter_title' => S_POST('chapter_title'),
            'chapter_slug'  => $newSlug,
            'content'       => $_POST['content'],
            'novel_slug'    => S_POST('novel_slug'),
            'novel_id'      => S_POST('novel_id'),
            'view'          => S_POST('view') ?? 0,
            'updated_at'    => date('Y-m-d H:i:s'),
        ];
        
        if(S_POST('public_at') != null){
            $data['public_at'] = \DateTime::createFromFormat('d/m/Y H:i', S_POST('public_at'))->format('Y-m-d H:i:s');
            $data['status'] = 'inactive';
        } else {
            $data['public_at'] = date('Y-m-d H:i:s');
            $data['status'] = 'active';
        }
    
        if ($data['chapter_name'] === '') {
            $errors[] = '<strong>Tên Chapter</strong> không được để trống.';
        }
    
        $exists = $this->chapterModel->ListsFields('*', 'novel_slug = ? AND chapter_slug = ? AND id != ?', [$data['novel_slug'], $newSlug, $id], '', 1, 1);
        if (!empty($exists['data'])) {
            $errors[] = '<strong>Chapter</strong> đã tồn tại!';
        }
    
        if (!empty($errors)) {
            Session::flash('error', $errors);
            header('Location: ' . $_SERVER['HTTP_REFERER']);
            exit;
        }
    
        $chapter = $this->chapterModel->getById($id);
        $novel   = $this->novelModel->getBySlug($data['novel_slug']);
    
        $oldSlug = $chapter['chapter_slug'];
        $data['chapter_slug'] = ($oldSlug !== $newSlug) ? $newSlug : $oldSlug;
    
        $this->chapterModel->editPost('otakusic_novel_chapters', $id, $data);
        $this->novelModel->editPost('otakusic_novel', $novel['id'], ['updated_at' => date('Y-m-d H:i:s')]);
    
        Session::flash('success', 'Cập nhật chapter thành công!');
        redirect($_SERVER['HTTP_REFERER']); // hoặc redirect('/admin/chapters')
    }

    
    public function add()
    {
        $errors = [];
        $data = [
            'chapter_name'      => S_POST('chapter_name'),
            'chapter_title'     => S_POST('chapter_title'),
            'chapter_slug'      => create_slug(S_POST('chapter_name')),
            'novel_slug'        => S_POST('novel_slug'),
            'novel_id'          => S_POST('novel_id'),
            'content'           => $_POST['content'],
            'view'              => S_POST('view') ?? 0,
            'updated_at'        => date('Y-m-d H:i:s'),
            'created_at'        => date('Y-m-d H:i:s'),
        ];
        
        
        if(S_POST('public_at') != null){
            $data['public_at'] = \DateTime::createFromFormat('d/m/Y H:i', S_POST('public_at'))->format('Y-m-d H:i:s');
            $data['status'] = 'inactive';
        } else {
            $data['public_at'] = date('Y-m-d H:i:s');
            $data['status'] = 'active';
        }
    
        if ($data['chapter_name'] === '') {
            $errors[] = '<strong>Tên Chapter</strong> không được để trống.<br>';
        }
        
    
        $fields = '*';
        $where = 'novel_slug = ? AND chapter_slug = ?';
        $params = [$data['novel_slug'], $data['chapter_slug']];
        $checkName = $this->chapterModel->ListsFields($fields, $where, $params, '', 1, 10);
    
        if (!empty($checkName['data'])) {
            $errors[] = '<strong>Chapter</strong> truyện đã tồn tại!.<br>';
        }
    
        if (!empty($errors)) {
            Session::flash('error', implode(' ', $errors));
            redirect($_SERVER['HTTP_REFERER']); // hoặc redirect('/admin/chapters')
            exit;
        }
    
        $novel = $this->novelModel->getBySlug($data['novel_slug']);
    
        // Thư mục upload
        $uploadBase = $this->folder_uploads . $data['novel_slug'] . '/' . $data['chapter_slug'] . '/';
        if (!is_dir($uploadBase)) {
            mkdir($uploadBase, 0777, true);
        }
        
        $this->chapterModel->addPost('otakusic_novel_chapters', $data);
    
        if ((int)$novel['latest_chapter'] <= (int)$data['chapter_name']) {
            $this->novelModel->editPost('otakusic_novel', $novel['id'], [
                'latest_chapter'    => $data['chapter_name'],
            ]);
        }
        
        $this->novelModel->editPost('otakusic_novel', $novel['id'], [
            'updated_at'        => date('Y-m-d H:i:s'),
        ]);
    
        Session::flash('success', 'Thêm chapter thành công!');
        redirect($_SERVER['HTTP_REFERER']); // hoặc redirect('/admin/chapters')
    }

    private function deleteDir($dirPath) {
        if (!is_dir($dirPath)) return;
        $objects = scandir($dirPath);
        foreach ($objects as $object) {
            if ($object != "." && $object != "..") {
                $filePath = $dirPath . "/" . $object;
                if (is_dir($filePath))
                    $this->deleteDir($filePath);
                else
                    unlink($filePath);
            }
        }
        rmdir($dirPath);
    }

    public function delete($id)
    {
        $item = $this->chapterModel->getById($id);

        if(empty($item)){
            $response = [
                'success' => false,
                'message' => 'Không thể xóa chapter',
            ];
            echo json_encode($response);
            exit;
        } else {
            $this->chapterModel->deletePost('otakusic_novel_chapters', $id);
        }
        
        $response = [
            'success' => true,
            'message'      => 'Xóa thành công',
            'id'        => $id
        ];
        
        // Xuất JSON
        echo json_encode($response);
    }
    
    public function status($data)
    {
        header('Content-Type: application/json');
        $data = explode('-', $data);
        $id = $data[1];
        $status = $data[0];
        $current_status = $status == 'active' ? 'inactive' : 'active';
        $this->chapterModel->editPost('otakusic_novel_chapters', $id, ['status' => $current_status]);
        
        
        $response = [
            'success' => true,
            'status'  => $current_status,
        ];
        
        // Xuất JSON
        echo json_encode($response);
    }
}
