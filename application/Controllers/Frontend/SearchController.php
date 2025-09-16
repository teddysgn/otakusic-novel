<?php
namespace App\Controllers\Frontend;

use System\Core\BaseController;
use System\Libraries\Render;
use App\Models\TermsModel;
use App\Models\PostsModel;
use App\Models\UsersModel;
use System\Core\AppException;
use System\Libraries\Session;
use System\Drivers\Cache\UriCache;

class SearchController extends BaseController {
    protected $novelModel;
    protected $detailModel;
    protected $chapterModel;
    protected $usersModel;
    protected $cache;
    protected $limit;
    protected $termModel;
    protected $visitorModel;

    public function __construct()
    {
        $this->novelModel       = new PostsModel('novel');
        $this->detailModel      = new PostsModel('details');
        $this->chapterModel     = new PostsModel('novel_chapters');
        $this->visitorModel     = new PostsModel('visitors');
        $this->termModel        = new TermsModel();
        $this->usersModel       = new UsersModel();
        load_helpers(['images']);
        load_helpers(['frontend']);
        $this->cache = new UriCache(5, 'html');
        $this->cache->cacheLogin(true); //Van cho Caching cho du nguoi dung Login
        $this->cache->cacheMobile(true);
        $this->limit = option('default_limit') ?? 10;
        $this->data('site_name', option('site_title'));
        
        if(Session::get('user_id') != null){
            $this->usersModel->updateUser(Session::get('user_id'), ['last_online' => date('Y-m-d H:i:s')]);
        }
    }
    
    public function index($paged = 1) {
        $this->track('count');
        $keysearch = isset($_GET['q']) ? htmlspecialchars(S_GET('q')) : '';
        $sort = isset($_GET['sort']) ? htmlspecialchars(S_GET('sort')) : '';
        $status = isset($_GET['status']) ? htmlspecialchars(S_GET('status')) : '';
        $currentCategory = isset($_GET['category']) ? htmlspecialchars(S_GET('category')) : '';
        $categories = $this->termModel->getTerms('*');

        usort($categories, function ($a, $b) {
            return strcmp($a['slug'], $b['slug']);  // So sánh chuỗi 'name'
        });
        
        $where = 'status = ? AND (latest_chapter > ? OR latest_chapter != NULL)';
        $params = ['active', 0];
        $orderBy = 'view_fake DESC';
        if($keysearch != null){
            $where .= " AND name LIKE ? OR origin_name LIKE ?";
            $params[] = "%{$keysearch}%";
            $params[] = "%{$keysearch}%";
          
        } 
        
        if($status != null){
            $where .= " AND finish = ?";
            $params[] = $status;
          
        } 
            
        if($currentCategory != null){
            $where .= " AND slug_categories REGEXP CONCAT('(^|,){0,1}', ?, '(,|$)')";
            $params[] = $currentCategory;
        }
        
        if($sort != null){
            switch ($sort) {
                case 'name':
                    $orderBy = "name ASC";
                    break;
                case 'views':
                    $orderBy = "view_fake DESC";
                    break;
                case 'updated':
                    $orderBy = "updated_at DESC";
                    break;
            }
        }
     
        $this->data('categories', $categories);
        $this->data('keysearch', $keysearch);
        $this->data('sort', $sort);
        $this->data('status', $status);
        $this->data('currentCategory', $currentCategory);
        $this->data('slug', $currentCategory);
        $this->data('where', $where);
        $this->data('params', $params);
        $this->data('orderBy', $orderBy);
        $this->data('title', 'Tìm kiếm truyện tranh');
        $this->data('paged', $paged);
        $result = Render::html('Frontend/search_index', $this->data);
        echo $result;
    }
    
    private function getUserIP() {
        if (!empty($_SERVER['HTTP_CLIENT_IP'])) return $_SERVER['HTTP_CLIENT_IP'];
        elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) return explode(',', $_SERVER['HTTP_X_FORWARDED_FOR'])[0];
        else return $_SERVER['REMOTE_ADDR'];
    
        return $visitorId;
    }

    private function getDeviceType() {
        $agent = $_SERVER['HTTP_USER_AGENT'];
        if (preg_match('/tablet|ipad/i', $agent)) return 'Tablet';
        elseif (preg_match('/mobile/i', $agent)) return 'Mobile';
        else return 'Desktop';
    }

    private function track($fields = 'count') {
        $user = Session::get('user');
        $ip = $this->getUserIP();
        $device = $this->getDeviceType();
        $userAgent = $_SERVER['HTTP_USER_AGENT'];
        
        // Chặn user-agent chứa "bot", "spider", "crawler" (không phân biệt hoa thường)
        if (preg_match('/bot|spider|crawler/i', $userAgent)) {
            redirect(base_url('permission')); // Không ghi log, không xử lý gì cả
        }
        
        $where = "ip = ? AND device_type = ? AND user_agent = ?";
        $params = [$ip, $device, $userAgent];
        
        if($user != null){
            $where = "username = ?";
            $params = [$user['username']];
            
        }
        
        $checkExist = $this->visitorModel->ListsFields('id, count, detail, chapter',  $where, $params, '', 1, 1);
        
        if(empty($checkExist['data'])){
            $checkExist = $this->visitorModel->ListsFields('id, count, detail, chapter',  "ip = ? AND device_type = ? AND user_agent = ?", [$ip, $device, $userAgent], '', 1, 1);
        }
        if(empty($checkExist['data'])){
            $data = [
                'ip'                 => $ip,
                'device_type'        => $device,
                'user_agent'         => $userAgent,
                'created_at'         => date('Y-m-d H:i:s'),
                'updated_at'         => date('Y-m-d H:i:s'),
                'last_link'          => $_SERVER['REQUEST_URI'],
                $fields              => 1,
            ];
            if($user != null){
                $data['username']   = $user['username'];
                $data['fullname']    = $user['fullname'];
            }
            $this->visitorModel->addPost('otakusic_visitors', $data);
        } else {
            $data = [
                'device_type'        => $device,
                'updated_at'        => date('Y-m-d H:i:s'),
                $fields             => $checkExist['data'][0][$fields] + 1,
                'last_link'         => $_SERVER['REQUEST_URI']
            ];
            if($user != null){
                $data['username']   = $user['username'];
                $data['fullname']    = $user['fullname'];
            }
            $this->visitorModel->editPost('otakusic_visitors', $checkExist['data'][0]['id'], $data);
        }
        
    }
   
}
