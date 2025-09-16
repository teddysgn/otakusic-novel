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

class TranslatorController extends BaseController
{
    protected $assets;
    protected $cache;
    protected $settings;
    protected $folder_uploads;
    protected $novelModel;
    protected $usersModel;
    protected $translatorModel;

    public function __construct()
    {
        load_helpers(['images']);
        load_helpers(['frontend']);
        
        $this->folder_uploads       = 'public/uploads/user/';
        $this->novelModel           = new PostsModel('novel');
        $this->usersModel           = new UsersModel();

        $cache_gzip = option('cache_gzip') ?? 0;
        $this->cache = new UriCache($cache_gzip, 'html');
        $this->cache->cacheLogin(true); //Van cho Caching cho du nguoi dung Login
        $this->cache->cacheMobile(false); //Dung response thi ko can cache mobile tru khi viet 2 giao dien mobile pc khac nhau.
        
        if(Session::get('user_id') != null){
            $this->usersModel->updateUser(Session::get('user_id'), ['last_online' => date('Y-m-d H:i:s')]);
        }
    }
    
    public function index()
    {
        $where = 'role = ? AND status = ?';
        $params = ['translator', 'active'];
        
        if(S_GET('q') != null){
            $where .= " AND fullname LIKE ?";
            $params[] = "%" .S_GET('q') . "%";
        }
        
        $translators = $this->usersModel->getUsers($where, $params);
        
        foreach ($translators as $key => $translator){
            $novels = $this->novelModel->ListsFields('view_fake',  " created_role = ? AND created_by = ? AND status = ?", ['translator', $translator['id'], 'active'], '', 1, 10000); 
            $translators[$key]['view'] = 0;
            $translators[$key]['count'] = 0;
            foreach($novels['data'] as $novel) {
                $translators[$key]['view'] += $novel['view_fake'];
                $translators[$key]['count'] ++;
            }
            
        }
        
        $this->data('translators', $translators);
        $this->data('keysearch', S_GET('q') ?? '');
        $this->data('title', 'Danh sách dịch giả | Otakusic');
        
        $result = Render::html('Frontend/translator_index', $this->data);
        echo $result;
    }
    
    public function info($id)
    {
        $user = $this->usersModel->getUserById($id);
        
        $novels = 0;
        if(!empty($user)) {
            $novels = $this->novelModel->ListsFields('view_fake',  " created_role = ? AND created_by = ? AND status = ?", ['translator', $id, 'active'], 'updated_at DESC', 1, 1000); 
            $user['view'] = 0;
            $user['count'] = 0;
            foreach($novels['data'] as $novel) {
                $user['view'] += $novel['view_fake'];
                $user['count'] ++;
            }
        } else {
            redirect(base_url('dich-gia'));
        }
        

       
        $this->data('user', $user);
        $this->data('id', $id);
        $this->data('novels', $novels);
        $this->data('title', 'Thông tin dịch giả | Otakusic');
        $this->data('csrf_token', Session::csrf_token(600));
        
        $result = Render::html('Frontend/translator_detail', $this->data);
        echo $result;
    }
}
