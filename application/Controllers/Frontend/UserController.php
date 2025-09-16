<?php

namespace App\Controllers\Frontend;

use System\Core\BaseController;
use System\Libraries\Render;
use App\Libraries\Fastlang as Flang;
use App\Models\PostsModel;
use System\Libraries\Session;
use System\Drivers\Cache\UriCache;
use App\Models\UsersModel;
use System\Libraries\Validate;

class UserController extends BaseController
{
    protected $assets;
    protected $cache;
    protected $settings;
    protected $folder_uploads;
    protected $novelModel;
    protected $contentModel;
    protected $translateModel;
    protected $vipModel;
    protected $usersModel;
    protected $receiveModel;
    protected $translatorModel;
    protected $levelModel;
    protected $requestGroupModel;
    protected $frameModel;
    protected $notificationModel;
    protected $userNoteModel;

    public function __construct()
    {
        load_helpers(['images']);
        load_helpers(['frontend']);
        
        $this->folder_uploads       = 'public/uploads/user/';
        $this->novelModel           = new PostsModel('novel');
        $this->contentModel         = new PostsModel('user_content');
        $this->translateModel       = new PostsModel('translate_requests');
        $this->vipModel             = new PostsModel('vip_requests');
        $this->receiveModel         = new PostsModel('receive');
        $this->translatorModel      = new PostsModel('translator');
        $this->levelModel           = new PostsModel('level');
        $this->requestGroupModel    = new PostsModel('group_requests');
        $this->frameModel           = new PostsModel('frames');
        $this->usersModel           = new UsersModel();
        $this->notificationModel    = new PostsModel('notifications');
        $this->userNoteModel        = new PostsModel('user_note');

        $cache_gzip = option('cache_gzip') ?? 0;
        $this->cache = new UriCache($cache_gzip, 'html');
        $this->cache->cacheLogin(true); //Van cho Caching cho du nguoi dung Login
        $this->cache->cacheMobile(false); //Dung response thi ko can cache mobile tru khi viet 2 giao dien mobile pc khac nhau.
        
        if(Session::get('user_id') != null){
            $this->usersModel->updateUser(Session::get('user_id'), ['last_online' => date('Y-m-d H:i:s')]);
        }
    }
    
    public function profile()
    {
        $user_id = Session::get('user_id') ?? ($_COOKIE['otakusic_novel'] ?? null);
        
        // Thông tin của user
        $usersModel = new UsersModel();
        $user = $usersModel->getUserById($user_id);
        
        // Level của user
        $levels = $this->levelModel->ListsFields('*', "", [], 'experience_required ASC', 1, 100);
        $level = $this->levelModel->ListsFields('*', "experience_required <= ?", [$user['experience']], 'experience_required DESC', 1, 1);
        $nextLevel = $this->levelModel->ListsFields('*', "experience_required >= ?", [$user['experience']], 'experience_required ASC', 1, 1);

        
        // Danh sách lịch sử
        $history_ids = [];
        $history = $this->contentModel->getAllPostsByQuery(
            'otakusic_user_content', 
            " WHERE user_id = " . (int)$user_id . " AND type = 'history' ORDER BY created_at DESC",
            'novel_id'
        );
        
        $history_ids = array_column($history, 'novel_id');

        // Danh sách đã lưu
        $saved_ids = [];
        $saved = $this->contentModel->getAllPostsByQuery(
            'otakusic_user_content', 
            " WHERE user_id = " . (int)$user_id . " AND type = 'saved' ORDER BY created_at DESC",
            'novel_id'
        );
        
        $saved_ids = array_column($saved, 'novel_id');
        
        // Danh sách reuest trở thành dịch giả
        $translators = $this->translatorModel->ListsFields('*', 'user_id = ?', [$user_id], 'created_at DESC', 1, 100);
        
        // Danh sách reuest nâng vip
        $vips = $this->vipModel->ListsFields('*', 'user_id = ?', [$user_id], 'created_at DESC', 1, 100);
        
        // Danh sách reuest nhận tiền
        $receives = $this->receiveModel->ListsFields('*', 'user_id = ?', [$user_id], 'created_at DESC', 1, 100);
        
        // Danh sách yêu cầu dịch truyện
        $requests = $this->translateModel->ListsFields('*',  'user_id = ?', [$user_id], 'created_at DESC', 1, 100);
        
        // Danh sách yêu cầu tham gia bang hội
        $groups = $this->requestGroupModel->ListsFields('*',  'user_id = ?', [$user_id], 'created_at DESC', 1, 100);
        $groups     = $this->requestGroupModel->getAllPostsByQuery(
                                "otakusic_group_requests AS r",
                                "JOIN 
                                        otakusic_group AS g ON g.id = r.group_id
                                AND 
                                        r.user_id = " . $user_id,
                                "g.name AS group_name, r.*"
                            );
                            
        // Danh sách thông báo
        $notifications = $this->notificationModel->ListsFields('*',  'user_id = ?', [$user_id], 'id DESC', 1, 100);
        
        // Danh sách trạng thái
        $note = $this->userNoteModel->ListsFields("*", "user_id = ?", [$user_id], 1, 1);
                            
        // Danh sách các khung
        $frames = $this->frameModel->ListsFields('*',  '', [], 'id DESC', 1, 100);
      
        $level['data'][0]['level'] =empty($level['data']) ? 0 : $level['data'][0]['level'];
        
        $select = "f.*, 
            COALESCE(uf.frame_key, f.frame_key) AS frame_key,
            CASE 
                WHEN f.type = 'free' THEN 1
                WHEN uf.user_id IS NOT NULL THEN 1
                WHEN f.type = 'vip' AND f.required_vip IS NOT NULL AND f.required_vip <= " . (int)$user['vip'] . " THEN 1
                WHEN f.type = 'level' AND f.required_level IS NOT NULL AND f.required_level <= " . (int)$level['data'][0]['level'] . " THEN 1
                ELSE 0
            END AS is_owned";


        
        $from = "otakusic_frames f 
            LEFT JOIN otakusic_user_frames uf 
            ON f.frame_key = uf.frame_key AND uf.user_id = $user_id";
        
        $where = " AND f.status = 'active' ORDER BY is_owned DESC, type DESC";
        
        $userFrames = $this->frameModel->getAllPostsByQuery($from, $where, $select);
      
        $novels = 0;
        if($user['role'] == 'translator') {
           $novels = $this->novelModel->ListsFields('*',  " updated_role = ? AND updated_by = ?", ['translator', $user_id], '', 1, 100); 
        }
        
        $this->data('user', $user);
        $this->data('requests', $requests);
        $this->data('userFrames', $userFrames);
        $this->data('vips', $vips);
        $this->data('groups', $groups);
        $this->data('level', $level['data'][0] ?? []);
        $this->data('levels', $levels);
        $this->data('nextLevel', $nextLevel['data'][0] ?? 0);
        $this->data('receives', $receives);
        $this->data('translators', $translators);
        $this->data('history_ids', $history_ids);
        $this->data('saved_ids', $saved_ids);
        $this->data('novels', $novels);
        $this->data('notifications', $notifications);
        $this->data('note', $note);
        $this->data('title', 'Thông tin cá nhân | Otakusic');
        $this->data('csrf_token', Session::csrf_token(600));
        
        $result = Render::html('Frontend/user_profile', $this->data);
        echo $result;
    }
    
    private function _profile($input)
    {
        $usersModel = new UsersModel();
        
        $checkName = $mainModel->getPostSingleByQuery('fat_user', " WHERE username = '{$input['username']}'  OR email = '{$input['email']}' AND id <> {$input['id']}");
        if(!empty($checkName)) {
            Session::flash('error', 'Username hoặc Email đã tồn tại!!!');
            redirect(user_url('profile'));
        }
    
        if ($_FILES['avatar']["error"] == 0 && $_FILES['avatar']["name"] != '') {
            $src = $_FILES['avatar']['tmp_name'];
            $originalName = $_FILES['avatar']['name'];
            $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
            
            if (!file_exists($this->folder_uploads)) {
                mkdir($this->folder_uploads, 0777, true);
            } 
            
            $newName = substr(bin2hex(random_bytes(10)), 0, 10) . '.webp';
            
            while (file_exists($this->folder_uploads . $newName)) {
                $newName = substr(bin2hex(random_bytes(10)), 0, 10) . '.webp';
            } 
            
            $destination =  $this->folder_uploads . $newName;
            $input['avatar'] = $newName;

            if ($ext !== 'webp') {
                switch ($ext) {
                    case 'jpg':
                    case 'jpeg':
                        $img = imagecreatefromjpeg($src);
                        break;
                    case 'png':
                        $img = imagecreatefrompng($src);
                        imagepalettetotruecolor($img);
                        imagealphablending($img, true);
                        imagesavealpha($img, true);
                        break;
                    case 'gif':
                        $img = imagecreatefromgif($src);
                        break;
                }
                
                imagewebp($img, $destination, 20);
            } else {
                copy($src, $destination);
            }
           

            $hidden_picture = $this->folder_uploads . S_POST('hidden_picture');
        
            unlink($hidden_picture);
        } 

        if( $_FILES['avatar']["name"] == ''){
            unset($input['avatar']);
        }
         
        $input['modified'] = date('Y-m-d H:i:s');
        $input['modified_by'] = $input['fullname'];
        
        $user_id = $usersModel->updateUser($input['id'], $input);
        
        if ($user_id) {
            Session::flash('success', Flang::_e('Cập nhật thành công!!!'));
            $this->data('csrf_token', Session::csrf_token(600));
            redirect(user_url("profile"));
        } else {
            Session::flash('error', Flang::_e('Có lỗi xảy ra!!!'));
            redirect(user_url('profile'));
        }
    }
    
    public function password()
    {
        if (HAS_POST('csrf_token')) {
            $csrf_token = S_POST('csrf_token') ?? '';
            if (!Session::csrf_verify($csrf_token)){
                Session::flash('error', 'Phiên làm việc của bạn đã hết hạn. Vui lòng tải lại trang và thử lại.' );
                redirect(user_url('profile'));
            }
            $input = [
                'current-password'  =>  S_POST('current-password') ?? '',
                'password'          =>  S_POST('new-password') ?? '',
                'confirm'           =>  S_POST('confirm-password') ?? '',
                'id'                =>  S_POST('id') ?? '',
            ];

            $rules = [
                'current-password' => [
                    'rules' => [Validate::length(8, 20)],
                    'messages' => ['Độ dài mật khẩu yêu cầu từ 8 đến 20 ký tự.']
                ],
                'password' => [
                    'rules' => [Validate::length(8, 20)],
                    'messages' => ['Độ dài mật khẩu mới yêu cầu từ 8 đến 20 ký tự.']
                ],
                'confirm' => [
                    'rules' => [
                        Validate::equals($input['password']),
                    ],
                    'messages' => ['Mật khẩu xác nhận không khớp với mật khẩu.']
                ]
            ];
          
            $validator = new Validate();
            if (!$validator->check($input, $rules)) {
                $errors = $validator->getErrors();
                $this->data('errors', $errors);
                Session::flash('error', 'Có lỗi xảy ra!!!' );
            } else {
                $usersModel = new UsersModel();
                $user = $usersModel->getUserById(Session::get('user_id') ?? $_COOKIE['otakusic_novel']);
                
                if(md5($input['currentPassword']) != $user['password']){
                    Session::flash('error', 'Mật khẩu hiện tại không khớp!!!' );
                    redirect(user_url('profile'));
                }
        
                $input['password'] = md5($input['password']);
                $input['modified'] = date('Y-m-d H:i:s');
                $input['modified_by'] = $input['fullname'];
                
                $user_id = $usersModel->updateUser($input['id'], $input);
                
                if ($user_id) {
                    Session::flash('success', Flang::_e('Cập nhật thành công!!!'));
                    $this->data('csrf_token', Session::csrf_token(600));
                    redirect(user_url("profile"));
                } else {
                    Session::flash('error', Flang::_e('Có lỗi xảy ra!!!'));
                    redirect(user_url('profile'));
                }
            }
        }
    }

}
