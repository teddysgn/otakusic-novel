<?php

namespace App\Controllers\Frontend;

use System\Core\BaseController;
use System\Libraries\Render;
use System\Drivers\Cache\UriCache;
use App\Models\PostsModel;
use App\Models\TermsModel;
use System\Libraries\Session;
use App\Models\UsersModel;
use phpseclib3\Crypt\PublicKeyLoader;
use phpseclib3\Crypt\RSA;

class HomeController extends BaseController
{
    protected $cache;
    protected $novelModel;
    protected $visitorModel;
    protected $termModel;
    protected $vistorModel;
    protected $usersModel;
    protected $limit;
    protected $autionModel;
    protected $bidModel;
    protected $levelModel;
    protected $userNoteModel;

    public function __construct()
    {
        if (!headers_sent()) ob_start();
        load_helpers(['frontend']);
        //init cache for all function at this Controller.
        $this->novelModel       = new PostsModel('novel');
        $this->visitorModel     = new PostsModel('visitors');
        $this->autionModel      = new PostsModel('austions');
        $this->bidModel         = new PostsModel('bids');
        $this->levelModel       = new PostsModel('level');
        $this->userNoteModel    = new PostsModel('user_note');
        $this->termModel        = new TermsModel();
        $this->usersModel       = new UsersModel();
        $this->limit            = option('default_limit') ?? 10;
        $cache_gzip             = option('cache_gzip') ?? 0;
        $this->cache            = new UriCache($cache_gzip, 'html');
        $this->cache->cacheLogin(true); //Van cho Caching cho du nguoi dung Login
        $this->cache->cacheMobile(false); //Dung response thi ko can cache mobile tru khi viet 2 giao dien mobile pc khac nhau.
        
        if(Session::get('user_id') != null){
            $this->usersModel->updateUser(Session::get('user_id'), ['last_online' => date('Y-m-d H:i:s')]);
        }
    }
    public function index()
    {
        // $this->track('count');
        
        // $cachedata = $this->cache->get();
        // if (!empty($cachedata)) {
        //     $this->cache->headers();
        //     echo $cachedata;
        //     exit();
        // } else {
            // ========================================================= Head =========================================================
            Render::asset('css', 'style.css', ['area' => 'frontend', 'location' => 'head']);
            Render::asset('css', 'css/components/carditem_12.css', ['area' => 'frontend', 'location' => 'head']);
            Render::asset('css', 'css/homepage_8.css', ['area' => 'frontend', 'location' => 'head']);
    
            // ========================================================= Footer =========================================================
            Render::asset('js', '/js/carditems/cardItem_12.js', ['area' => 'frontend', 'location' => 'footer']);
            
    
            // ========================================================= Movies =========================================================
            $fields = '*';
            $limit = $this->limit;
            $where = 'status = ? AND (latest_chapter > ? OR latest_chapter != NULL)';
            $params = ['active', 0];
            $orderby = '';
            // Danh sách Movies
            $novels = $this->novelModel->ListsFields($fields, $where, $params, $orderby, 1, $limit);
    
            // ========================================================= Categories =========================================================
            $categories = $this->termModel->getTerms('*');
            
            // ========================================================= Notes =========================================================
            $notes = $this->userNoteModel->ListsFields($fields, "", [], "created_at DESC", 1, 1000);
    
            // ========================================================= User =========================================================
            $user = [];
            $user_id = Session::get('user_id') ?? @$_COOKIE['otakusic_amme'];
            if($user_id){
                $user = $this->usersModel->getUserById($user_id);
            }
        
            
            
            // Gửi dữ liệu ra Views
            $this->data('novels', $novels);
            $this->data('categories', $categories);
            $this->data('notes', $notes);
            $this->data('user', $user);
            $this->data('title', 'Trang chủ | Otakusic');
    
            // Return giao diện
            $result = Render::html('Frontend/home_index', $this->data);
            $this->cache->set($result);
            echo $result;
        // }
    }
    
    public function auction()
    {
        // Thông tin của user
        $user_id = Session::get('user_id');
        $user = $this->usersModel->getUserById($user_id);
        $status = '';
        if(S_GET('status') != null){
            if(S_GET('status') == 'active'){
                $status = "AND a.end_time > NOW()";  
            }
            
            if(S_GET('status') == 'ended'){
                $status = "AND a.end_time < NOW()";  
            }
            
        }
        
        $auctions     = $this->autionModel->getAllPostsByQuery(
                                "otakusic_auctions AS a",
                                "JOIN 
                                    otakusic_frames AS f ON f.id = a.frame_id 
                                $status 
                                ORDER BY start_time DESC",
                                "a.*, f.name, f.picture"
                            );
        
        $this->data('user', $user);
        $this->data('auctions', $auctions);
        $this->data('status', S_GET('status') ?? '');
        $this->data('title', 'Đấu giá | Otakusic');
        $this->data('csrf_token', Session::csrf_token(600));
        
        $result = Render::html('Frontend/home_auction', $this->data);
        echo $result;
    }
    
    public function coming(){
        $cachedata = $this->cache->get();
        if (!empty($cachedata)) {
            $this->cache->headers();
            echo $cachedata;
            exit();
        } else {
            $this->data('title', 'Sắp ra mắt | Otakusic');
            $result = Render::html('Frontend/coming_soon', $this->data);
            $this->cache->set($result);
            echo $result;
        }
    }
    
    public function wheel(){
        echo Render::html('Frontend/home_wheel', $this->data);
    }
    
    public function gpt(){
        echo Render::html('Frontend/home_gpt_1', $this->data);
    }
    
    public function about(){
        // $cachedata = $this->cache->get();
        // if (!empty($cachedata)) {
        //     $this->cache->headers();
        //     echo $cachedata;
        //     exit();
        // } else {
            $this->data('title', 'Giới thiệu | Otakusic');
            $result = Render::html('Frontend/home_about', $this->data);
            $this->cache->set($result);
            echo $result;
        // }
    }
    
    public function member(){
        // $cachedata = $this->cache->get();
        // if (!empty($cachedata)) {
        //     $this->cache->headers();
        //     echo $cachedata;
        //     exit();
        // } else {
            $levels = $this->levelModel->ListsFields('*', "", [], 'experience_required ASC', 1, 100);
            
            $this->data('levels', $levels);
            $this->data('title', 'Đặc quyền hội viên| Otakusic');
            
            $result = Render::html('Frontend/home_member', $this->data);
            $this->cache->set($result);
            echo $result;
        // }
        
    }
    
    public function otakufund(){
        // $cachedata = $this->cache->get();
        // if (!empty($cachedata)) {
        //     $this->cache->headers();
        //     echo $cachedata;
        //     exit();
        // } else {
            $this->data('title', 'OtakuFund | Otakusic');
            $result = Render::html('Frontend/home_otakufund', $this->data);
            $this->cache->set($result);
            echo $result;
        // }
    }
    
    public function permission(){
        http_response_code(403);
        header('X-Robots-Tag: noindex, nofollow', true);
        
        redirect(base_url());
    }
    
    public function errors(){
        $cachedata = $this->cache->get();
        if (!empty($cachedata)) {
            $this->cache->headers();
            echo $cachedata;
            exit();
        } else {
            $result = Render::html('Frontend/404');
            $this->cache->set($result);
            echo $result;
        }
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
        if (preg_match('/spider|crawler/i', $userAgent)) {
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
    
    public function test(){
        echo $result = Render::html('Frontend/test');
    }
    
    public function create() {
        $requestId = "req_" . uniqid();
        $merchantId = "67756";
        $merchantEmail = "demo@hpay.com.vn";
        $bankName = "KLB";
        $bankAccountNumber = "77417777";
        $bankAccountName = "NGUYEN VAN A";
        $amount = "100000";
        $note = "Test IBFT";
        $secure_pass = "5f5e3fe76fef8487e3a128ce910d4144";
        
        // Build string to sign
        $signString = "{$requestId}|{$merchantId}|{$amount}|{$bankAccountNumber}|{$secure_pass}";

        // Load private key
        $privateKeyPem = file_get_contents('/home/u134300833/domains/otakusic.com/public_html/merchantIbftKey.pem');
        $privateKey = openssl_pkey_get_private($privateKeyPem);
        if (!$privateKey) {
            die("Failed to load private key. Check PEM format.\n");
        }
        
        // Sign
        $signature = '';
        $ok = openssl_sign($signString, $signature, $privateKey, OPENSSL_ALGO_SHA256);
        if (!$ok) {
            die("Failed to sign data.\n");
        }
        $secureChain = base64_encode($signature);

        // Build JSON request
        $jsonData = json_encode([
            "requestId" => $requestId,
            "merchantId" => $merchantId,
            "merchantEmail" => $merchantEmail,
            "bankName" => $bankName,
            "bankAccountNumber" => $bankAccountNumber,
            "bankAccountName" => $bankAccountName,
            "amount" => $amount,
            "note" => $note,
            "secureChain" => $secureChain
        ], JSON_UNESCAPED_SLASHES);
        
        echo '<pre>';
        print_r(json_decode($jsonData));
        echo '</pre>';
        
        // Send CURL
        $ch = curl_init("https://account-sandbox.hpay.com.vn/api/ibft/create");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonData);
        $response = curl_exec($ch);
        if ($response === false) {
            die("Curl failed: " . curl_error($ch));
        }
        $http_status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        echo "HTTP Status: $http_status <br>";
        echo "Response: $response <br>";
    }
}