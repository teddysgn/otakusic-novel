<?php

namespace App\Controllers\Backend;

use System\Core\BaseController;
use System\Libraries\Render;
use System\Libraries\Session;
use App\Models\PostsModel;
use App\Models\TermsModel;
use App\Models\UsersModel;

class NovelController extends BaseController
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
        
        $user_id = Session::get('user_id') ?? $_COOKIE['otakusic_novel'];
        $this->admin_user = $this->userModel->getUserById($user_id);
        
        $totalNovels = $this->novelModel->countPosts('otakusic_novel');
        
        $this->data('totalNovels', $totalNovels);
    }

    public function form($id)
    {
        $this->slug = novel_form($id );
        $fields = '*';
        $limit = $this->limit;
        
        $where = 'novel_id LIKE ?';
        $params = array($id);
        $order = 'updated_at DESC';
        
        if(S_GET('sort') != null){
            switch(S_GET('sort')){
                case 'chapter_name ASC':
                    $order = 'CAST(chapter_name AS DECIMAL(10,2)) ASC';
                    break;
                case 'chapter_name DESC':
                    $order = 'CAST(chapter_name AS DECIMAL(10,2)) DESC';
                    break;
                default:
                    $order= $_GET['sort'];
                    break;
            }
            
        }

        if(S_GET('q') != null){
            $where .= " AND ((chapter_title LIKE ? OR chapter_name LIKE ? OR translator LIKE ?))";
            $params[] = "%" .S_GET('q') . "%";
            $params[] = "%" .S_GET('q') . "%";
            $params[] = "%" .S_GET('q') . "%";
        }
        
        // Danh sách novel
        $chapters = $this->chapterModel->ListsFields($fields,  $where, $params, $order, 1, $limit);

        $novel = $this->novelModel->getById($id);
        
        $this->data('chapters', $chapters);
        $this->data('novel', $novel);
        $this->data('paged', 1);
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

    public function index($paged = 1)
    {
        $this->slug = admin_url('novel');
        $fields = '*';
        $limit = $this->limit;
        
        $where = '1 = 1';
        $params = array();
        $order = 'updated_at DESC';
        if(S_GET('q') != null){
            $where .= " AND (name LIKE ? OR slug LIKE ? OR origin_name LIKE ? OR translator LIKE ?)";
            $params[] = "%" .S_GET('q') . "%";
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
            $where .= " AND created_role = ?";
            $params[] = S_GET('role');
        }
        
        if(S_GET('sort') != null){
            $order= S_GET('sort');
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
        
        $user_id = Session::get('user_id') ?? @$_COOKIE['otakusic_novel'];
        $user = $this->userModel->getUserById($user_id);
        
        $translators = $this->userModel->getUsersPage('role = ? AND status = ?', ['translator', 'active'], 'id DESC', 1, 100);
        
        if($user['role'] == 'author' || $user['role'] == 'translator' ){
            $where .= " AND (created_by = ?)";
            $params[] = $user['id'];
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
        $this->data('translators', $translators);
        $this->data('novels', $novels);
        $this->data('paged', $paged);
        $this->data('slug', $this->slug);
        $this->data('sort', S_GET('sort') ?? '');
        $this->data('featured', S_GET('featured') ?? '');
        $this->data('finish', S_GET('finish') ?? '');
        $this->data('keysearch', S_GET('q') ?? '');
        $this->data('type', S_GET('type') ?? '');
        $this->data('title', 'Admin | Danh sách truyện | Otakusic');
        
        if($this->admin_user['role'] == 'admin' || $this->admin_user['role'] == 'creator' ){
            $result = Render::html('Backend/novel_index', $this->data);
        } else {
            $result = Render::html('Backend/novel_translator', $this->data);
        }
        
        echo $result;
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
            $where .= " AND (name LIKE ? OR slug LIKE ? OR origin_name LIKE ? OR translator LIKE ?)";
            $params[] = "%" .S_GET('q') . "%";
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
        
        $user_id = Session::get('user_id') ?? @$_COOKIE['otakusic_novel'];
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

    public function edit($id)
    {
        header('Content-Type: application/json; charset=utf-8');
        $response = [
            'success' => false,
            'message' => '',
        ];
        $errors = [];
    
        $slug_categories = [];
        $categories = [];
        if (!empty($_POST['categories']) && is_array($_POST['categories'])) {
            foreach ($_POST['categories'] as $item) {
                list($slug, $label) = explode(' - ', $item, 2);
                $slug_categories[] = trim($slug);
                $categories[] = trim($label);
            }
        }
    
        $user_id = Session::get('user_id') ?? @$_COOKIE['otakusic_novel'];
        $user = $this->userModel->getUserById($user_id);
    
        $data = [
            'name' => S_POST('name'),
            'origin_name' => S_POST('origin_name'),
            'slug' => create_slug(S_POST('name')),
            'featured' => S_POST('featured') ?? 'no',
            'finish' => S_POST('finish') ?? 'ongoing',
            'author' => S_POST('author'),
            'translator' => S_POST('translator'),
            'categories' => implode(', ', $categories),
            'slug_categories' => implode(', ', $slug_categories),
            'release_year' => S_POST('release_year'),
            'content' => $_POST['content'],
            'latest_chapter' => $_POST['latest_chapter'] ?? 1,
            'updated_at' => date('Y-m-d H:i:s'),
            'updated_by' => $user['id'],
            'updated_role' => $user['role'],
        ];
    
        $fields = '*';
        $where = 'slug = ? AND id != ?';
        $params = [$data['slug'], $id];
        $exists = $this->novelModel->ListsFields($fields, $where, $params, '', 1, 1);
    
        if (!empty($exists['data'])) {
            http_response_code(422);
            echo json_encode(['success'=>false, 'message'=>'<strong>Truyện</strong> đã tồn tại!<br>']);
            exit;
        }
    
        if ($data['name'] === '') $errors[] = '<strong>Tên truyện</strong> không được để trống.<br>';
        if ($data['content'] === '') $errors[] = '<strong>Mô tả</strong> không được để trống.<br>';
        
        if (!is_array($_POST['categories']) || count($_POST['categories']) === 0) {
            $errors[] = 'Phải chọn ít nhất một <strong>thể loại</strong>.<br>';
        }
        if($data['release_year'] != null){
            if ($data['release_year'] < 1900 || $data['release_year'] > intval(date('Y'))) {
                $errors[] = '<strong>Năm phát hành</strong> không hợp lệ.<br>';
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
    
        // FILES
        if ($_FILES['picture']["error"] === 0 && $_FILES['picture']["name"] !== '') {
            $src = $_FILES['picture']['tmp_name'];
            $originalName = $_FILES['picture']['name'];
            $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
    
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $src);
            finfo_close($finfo);
    
            $allowedMimes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            if (!in_array($mime, $allowedMimes)) {
                die('Tệp tải lên không phải ảnh hợp lệ.');
            }
    
            $folder = $this->folder_uploads . $data['slug'];
            if (!file_exists($folder)) {
                mkdir($folder, 0777, true);
            }
    
            do {
                $newName = substr(bin2hex(random_bytes(10)), 0, 10) . '.' . $ext;
                $destination = $folder . '/' . $newName;
            } while (file_exists($destination));
    
            if (!move_uploaded_file($src, $destination)) {
                die('Không thể lưu ảnh upload.');
            }
    
            // GẮN WATERMARK
            $imagePath = $destination;
            $logoPath = $_SERVER['DOCUMENT_ROOT'] . '/public/uploads/logo/logo.png';
    
            if (file_exists($logoPath)) {
                $mimeImage = mime_content_type($imagePath);
                switch ($mimeImage) {
                    case 'image/jpeg': $image = imagecreatefromjpeg($imagePath); break;
                    case 'image/png':  $image = imagecreatefrompng($imagePath); break;
                    case 'image/gif':  $image = imagecreatefromgif($imagePath); break;
                    case 'image/webp': $image = imagecreatefromwebp($imagePath); break;
                    default: $image = false;
                }
    
                if ($image) {
                    $logo = imagecreatefrompng($logoPath);
                    $imageWidth = imagesx($image);
                    $imageHeight = imagesy($image);
                    $logoWidth = imagesx($logo);
                    $logoHeight = imagesy($logo);
    
                    $newLogoWidth = intval($imageWidth * 0.2);
                    $newLogoHeight = intval(($newLogoWidth / $logoWidth) * $logoHeight);
    
                    $resizedLogo = imagecreatetruecolor($newLogoWidth, $newLogoHeight);
                    imagealphablending($resizedLogo, false);
                    imagesavealpha($resizedLogo, true);
                    imagecopyresampled($resizedLogo, $logo, 0, 0, 0, 0, $newLogoWidth, $newLogoHeight, $logoWidth, $logoHeight);
    
                    $destX = 10;
                    $destY = 10;
                    imagecopy($image, $resizedLogo, $destX, $destY, 0, 0, $newLogoWidth, $newLogoHeight);
    
                    switch ($mimeImage) {
                        case 'image/jpeg': imagejpeg($image, $imagePath, 90); break;
                        case 'image/png':  imagepng($image, $imagePath, 6); break;
                        case 'image/gif':  imagegif($image, $imagePath); break;
                        case 'image/webp': imagewebp($image, $imagePath, 90); break;
                    }
    
                    imagedestroy($image);
                    imagedestroy($logo);
                    imagedestroy($resizedLogo);
                }
            }
    
            $data['thumb_url'] = $newName;
    
            $hidden_picture = $folder . '/' . S_POST('hidden_picture');
            if ($id != '' && file_exists($hidden_picture)) {
                @unlink($hidden_picture);
            }
        }
    
        if ($_FILES['picture']["name"] == '') {
            unset($data['thumb_url']);
        }
    
        $item = $this->novelModel->getById($id);
    
        if ($data['slug'] != $item['slug']) {
            $oldDir = 'public/uploads/chapter/' . $item['slug'];
            $newDir = 'public/uploads/chapter/' . $data['slug'];
            if (is_dir($oldDir)) rename($oldDir, $newDir);
    
            $oldDir = 'public/uploads/novel/' . $item['slug'];
            $newDir = 'public/uploads/novel/' . $data['slug'];
            if (is_dir($oldDir)) rename($oldDir, $newDir);
    
            $this->chapterModel->editChapterTable($item['slug'], ['novel_slug' => $data['slug']]);
        }
    
        $this->novelModel->editPost('otakusic_novel', $id, $data);
        echo json_encode($response);
    }
    
    public function add()
    {
        header('Content-Type: application/json; charset=utf-8');
        $response = [
            'success' => false,
            'message' => '',
        ];
        $errors = [];
    
        $slug_categories = [];
        $categories = [];
        if (!empty($_POST['categories']) && is_array($_POST['categories'])) {
            foreach ($_POST['categories'] as $item) {
                list($slug, $label) = explode(' - ', $item, 2);
                $slug_categories[] = trim($slug);
                $categories[] = trim($label);
            }
        }
    
        $user_id = Session::get('user_id') ?? @$_COOKIE['otakusic_novel'];
        $user = $this->userModel->getUserById($user_id);
    
        $data = [
            'id'                => randomString(24),
            'name'              => S_POST('name'),
            'origin_name'       => S_POST('origin_name'),
            'slug'              => create_slug(S_POST('name')),
            'status'            => S_POST('status') ?? 'inactive',
            'featured'          => S_POST('featured') ?? 'no',
            'finish'            => S_POST('finish') ?? 'ongoing',
            'author'            => S_POST('author'),
            'translator'        => S_POST('translator'),
            'categories'        => implode(', ', $categories),
            'slug_categories'   => implode(', ', $slug_categories),
            'release_year'      => S_POST('release_year'),
            'content'           => $_POST['content'],
            'latest_chapter'    => 1,
            'updated_at'        => date('Y-m-d H:i:s'),
            'updated_by'        => $user['id'],
            'updated_role'      => $user['role'],
            'created_at'        => date('Y-m-d H:i:s'),
            'created_by'        => $user['id'],
            'created_role'      => 'translator',
            'type'              => 'self',
            'view_count'        => 0,
        ];
        
        if ($data['translator'] != 'Mồn Lèo Biết Bay'){
            $data['view_fake'] = 0;
        }
    
        if ($data['name'] === '')       $errors[] = '<strong>Tên truyện</strong> không được để trống.<br>';
        if ($data['content'] === '')    $errors[] = '<strong>Mô tả</strong> không được để trống.<br>';
        if (!in_array($data['status'], ['active','inactive'], true)) {
            $errors[] = '<strong>Trạng thái</strong> không hợp lệ.<br>';
        }
        if (!is_array($_POST['categories']) || count($_POST['categories']) === 0) {
            $errors[] = 'Phải chọn ít nhất một <strong>thể loại</strong>.<br>';
        }
        if($data['release_year'] != null){
            if ($data['release_year'] < 1900 || $data['release_year'] > intval(date('Y'))) {
                $errors[] = '<strong>Năm phát hành</strong> không hợp lệ.<br>';
            }
        }
    
        $checkName = $this->novelModel->getPostBySlug('otakusic_novel', $data['slug']);
        if(!empty($checkName)) {
            $errors[] = '<strong>Tên truyện</strong> đã tồn tại!<br>';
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
    
        // FILES
        if ($_FILES['picture']["error"] === 0 && $_FILES['picture']["name"] !== '') {
            $src = $_FILES['picture']['tmp_name'];
            $originalName = $_FILES['picture']['name'];
            $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
    
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $src);
            finfo_close($finfo);
    
            $allowedMimes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            if (!in_array($mime, $allowedMimes)) {
                die('Tệp tải lên không phải ảnh hợp lệ.');
            }
    
            $folder = $this->folder_uploads . $data['slug'];
            if (!file_exists($folder)) {
                mkdir($folder, 0777, true);
            }
    
            do {
                $newName = substr(bin2hex(random_bytes(10)), 0, 10) . '.' . $ext;
                $destination = $folder . '/' . $newName;
            } while (file_exists($destination));
    
            if (!move_uploaded_file($src, $destination)) {
                die('Không thể lưu ảnh upload.');
            }
    
            // GẮN WATERMARK
            $imagePath = $destination;
            $logoPath = $_SERVER['DOCUMENT_ROOT'] . '/public/uploads/logo/logo.png';
    
            if (file_exists($logoPath)) {
                $mimeImage = mime_content_type($imagePath);
                switch ($mimeImage) {
                    case 'image/jpeg': $image = imagecreatefromjpeg($imagePath); break;
                    case 'image/png':  $image = imagecreatefrompng($imagePath); break;
                    case 'image/gif':  $image = imagecreatefromgif($imagePath); break;
                    case 'image/webp': $image = imagecreatefromwebp($imagePath); break;
                    default: $image = false;
                }
    
                if ($image) {
                    $logo = imagecreatefrompng($logoPath);
                    $imageWidth = imagesx($image);
                    $imageHeight = imagesy($image);
                    $logoWidth = imagesx($logo);
                    $logoHeight = imagesy($logo);
    
                    $newLogoWidth = intval($imageWidth * 0.2);
                    $newLogoHeight = intval(($newLogoWidth / $logoWidth) * $logoHeight);
    
                    $resizedLogo = imagecreatetruecolor($newLogoWidth, $newLogoHeight);
                    imagealphablending($resizedLogo, false);
                    imagesavealpha($resizedLogo, true);
                    imagecopyresampled($resizedLogo, $logo, 0, 0, 0, 0, $newLogoWidth, $newLogoHeight, $logoWidth, $logoHeight);
    
                    $destX = 10;
                    $destY = 10;
                    imagecopy($image, $resizedLogo, $destX, $destY, 0, 0, $newLogoWidth, $newLogoHeight);
    
                    switch ($mimeImage) {
                        case 'image/jpeg': imagejpeg($image, $imagePath, 90); break;
                        case 'image/png':  imagepng($image, $imagePath, 6); break;
                        case 'image/gif':  imagegif($image, $imagePath); break;
                        case 'image/webp': imagewebp($image, $imagePath, 90); break;
                    }
    
                    imagedestroy($image);
                    imagedestroy($logo);
                    imagedestroy($resizedLogo);
                }
            }
    
            $data['thumb_url'] = $newName;
        }
    
        if( $_FILES['picture']["name"] == ''){
            unset($data['thumb_url']);
        }
    
        $this->novelModel->addPost('otakusic_novel', $data);
        echo json_encode($response);
    }
    
    public function status($data)
    {
        header('Content-Type: application/json');
        $data = explode('-', $data);
        $id = $data[1];
        $status = $data[0];
        $current_status = $status == 'active' ? 'inactive' : 'active';
        $this->novelModel->editPost('otakusic_novel', $id, ['status' => $current_status]);
        
        // $novel = $this->novelModel->getById($id);
        // if($novel['updated_role'] == 'translator' && $current_status == 'active'){
        //     $user = $this->userModel->getById($novel['updated_by']);
        //     $this->userModel->editPost('otakusic_user', $novel['updated_by'], ['gold' => $user['gold'] + 20]);
        // }
        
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
                $this->chapterModel->deletePostCustom('otakusic_novel_chapters', "novel_slug", $novel['slug']);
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
