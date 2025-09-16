<?php

namespace App\Controllers\Backend;

use System\Core\BaseController;
use System\Libraries\Render;
use System\Libraries\Session;
use App\Models\PostsModel;
use App\Models\TermsModel;
use App\Models\UsersModel;



class DashboardController extends BaseController
{
    
   
    protected $slug;
    protected $limit;
    protected $chapterModel;
    protected $novelModel;
    protected $userModel;
    protected $usersModel;
    protected $vipModel;
    protected $translateModel;
    protected $commentModel;
    protected $reportModel;
    protected $visitorModel;
    protected $dashboardModel;
    protected $name;
    protected $folder_view;
    protected $folder_uploads;
    protected $admin_user;
    protected $user;

    public function __construct()
    {
        
        
        load_helpers(['backend']);
        $this->limit            = 50;
        $this->chapterModel     = new PostsModel('novel_chapters');
        $this->novelModel       = new PostsModel('novel');
        $this->userModel        = new PostsModel('user');
        $this->usersModel       = new UsersModel();
        $this->vipModel         = new PostsModel('vip_requests');
        $this->translateModel   = new PostsModel('translate_requests');
        $this->commentModel     = new PostsModel('comments');
        $this->reportModel      = new PostsModel('report');
        $this->visitorModel     = new PostsModel('visitors');
        $this->dashboardModel   = new PostsModel('dashboard');
        $this->folder_uploads   = 'public/uploads/chapter/';
        
        $user_id    = Session::get('user_id') ?? $_COOKIE['otakusic_amme'];
        $this->user = $this->usersModel->getUserById($user_id);
        
        if($this->user['role'] != 'admin' && $this->user['role'] != 'creator'){
            redirect(base_url('permission'));
        }
    }

    public function index()
    {
        // Thống kê và so sánh tháng trước với tháng này
        $dashboard = $this->dashboardModel->ListsFields('*',  'YEAR(month) = YEAR(CURDATE()) AND MONTH(month) = MONTH(CURDATE()) ', [], '', 1, 1);
        $lastMonth = $this->dashboardModel->ListsFields('*',  'YEAR(month) = YEAR(DATE_SUB(CURDATE(), INTERVAL 1 MONTH))  AND MONTH(month) = MONTH(DATE_SUB(CURDATE(), INTERVAL 1 MONTH)) ', [], '', 1, 1);
        
        // Thống kê số người truy cập theo tháng/ngày
        /// Tháng này
        $visitorsThisMonth = json_decode($dashboard['data'] == null ? '[{"device_type":"Desktop","total_accesses":1},{"device_type":"Mobile","total_accesses":1},{"device_type":"Tablet","total_accesses":1}]' : $dashboard['data'][0]['visitor']);
        $dataAccessThisMonth = [
            'labels' => array_column($visitorsThisMonth, 'device_type'),
            'totals' => array_column($visitorsThisMonth, 'total_accesses'),
        ];
        
        /// Tháng trước
        $visitorsLastMonth = json_decode($lastMonth['data'] == null ? '[{"device_type":"Desktop","total_accesses":1},{"device_type":"Mobile","total_accesses":1},{"device_type":"Tablet","total_accesses":1}]' : $lastMonth['data'][0]['visitor']);
        $dataAccessLastMonth = [
            'labels' => array_column($visitorsLastMonth ?? [], 'device_type'),
            'totals' => array_column($visitorsLastMonth ?? [], 'total_accesses'),
        ];
        
        /// Hôm nay
        $visitorToday = $this->visitorModel->ListsFields("device_type, COUNT(*) AS total_accesses, COUNT(DISTINCT ip) AS unique_ip_count",  'DATE(updated_at) = CURDATE() GROUP BY device_type', [], 'device_type ASC', 1, 10);
        
        $dataAccessToday = [
            'labels' => [],
            'totals' => [],
        ];
        
        foreach ($visitorToday['data'] as $item) {
            $dataAccessToday['labels'][] = $item['device_type'];
            $dataAccessToday['totals'][] = $item['total_accesses']; // Gán 1 theo yêu cầu của bạn
        }
        
        // Thống kê tổng giới tính của user
        $genderStats = $this->userModel->getAllPostsByQuery(
            'otakusic_user', 
            'GROUP BY gender', 
            'gender, COUNT(*) AS total'
        );
        
        $genderLabels = [];
        $genderTotals = [];
        
        foreach ($genderStats as $row) {
            $genderLabels[] = ucfirst($row['gender']); // Viết hoa chữ cái đầu
            $genderTotals[] = (int) $row['total'];
        }
        
        // Thống kê giới tính tháng này của user
        $genderThisMonthStats = $this->userModel->getAllPostsByQuery(
            'otakusic_user', 
            'WHERE YEAR(created_at) = YEAR(CURDATE()) AND MONTH(created_at) = MONTH(CURDATE()) GROUP BY gender', 
            'gender, COUNT(*) AS total'
        );
        
        $genderThisMonthLabels = [];
        $genderThisMonthTotals = [];
        
        foreach ($genderThisMonthStats as $row) {
            $genderThisMonthLabels[] = ucfirst($row['gender']); // Viết hoa chữ cái đầu
            $genderThisMonthTotals[] = (int) $row['total'];
        }
        
        
        
        // Thống kê số lượng truyện theo từng mốc view
        $step = 2000;
        $max = 23000;
        $results = [];
        
        for ($i = 1000; $i < $max; $i += $step) {
            $start = $i + 1;
            $end = $i + $step;
        
            // Mốc đầu tiên là 0–1000
            if ($i === 0) $start = 1;
        
            $label = "'{$start} - {$end}' AS range_label, COUNT(*) AS total";
            $where = "WHERE view_count BETWEEN {$start} AND {$end}";
        
            $data = $this->novelModel->getPostByQuery('otakusic_novel', $where, $label);
            if ($data) {
                $results[] = $data;
            }
        }
        
        
        $labels = [];
        $data = [];
        
        foreach ($results as $row) {
            $labels[] = $row['range_label'];
            $data[] = (int)$row['total'];
        }
        
        // Thống kê cấc khách hàng cũ quya trở lại
        $oldCustomer = $this->visitorModel->ListsFields('*',  'updated_at >= DATE_ADD(created_at, INTERVAL 1 DAY) AND username IS NOT NULL GROUP BY username', [], 'updated_at DESC', 1, 10000000);

        
        
        // Thống kê truyện mới update theo ngày/tháng
        $resultsUpdated = $this->novelModel->getAllPostsByQuery('otakusic_novel', "WHERE updated_at >= DATE_FORMAT(CURDATE(), '%Y-%m-01')
                                                                    AND updated_at < DATE_FORMAT(DATE_ADD(CURDATE(), INTERVAL 1 MONTH), '%Y-%m-01')
                                                                    GROUP BY DATE(updated_at)
                                                                    ORDER BY DATE(updated_at)", "DATE(updated_at) AS date, COUNT(*) AS total");
      
        $labelsUpdated = [];
        $dataUpdated = [];
        
        foreach ($resultsUpdated as $row) {
            $labelsUpdated[] = $row['date'];
            $dataUpdated[] = (int) $row['total'];
        }
        
        $labelsFormatted = array_map(function ($date) {
                return date('d/m', strtotime($date));
            }, $labelsUpdated);
      
        $this->data('dashboard', $dashboard['data'][0] ?? []);
        $this->data('lastDashboard', $lastMonth['data'][0] ?? []);
        $this->data('labels', $labels);
        $this->data('data', $data);
        $this->data('customers', $oldCustomer);
        $this->data('labelsUpdated', $labelsFormatted);
        $this->data('labelsUpdatedWeek', $labelsUpdated);
        $this->data('dataUpdated', $dataUpdated);
        $this->data('dataAccessThisMonth', $dataAccessThisMonth);
        $this->data('dataAccessLastMonth', $dataAccessLastMonth);
        $this->data('dataAccessToday', $dataAccessToday);
        $this->data('genderLabels', $genderLabels);
        $this->data('genderTotals', $genderTotals);
        $this->data('genderThisMonthLabels', $genderThisMonthLabels);
        $this->data('genderThisMonthTotals', $genderThisMonthTotals);
        $this->data('title', 'Admin | Dashboard | Otakusic');
        
        echo $result = Render::html('Backend/dashboard_index', $this->data);
    }
    
    public function add()
    {
        $checkExist = $this->dashboardModel->ListsFields('id, month',  'YEAR(month) = YEAR(CURDATE()) AND MONTH(month) = MONTH(CURDATE()) ', [], '', 1, 1);
        $mangaMonth = $this->novelModel->ListsFields('id',  'YEAR(updated_at) = YEAR(CURDATE()) AND MONTH(updated_at) = MONTH(CURDATE()) ', [], '', 1, 30000);
        $mangaMonth = count($mangaMonth['data']);
        $viewMonth = $this->novelModel->sumPosts('otakusic_novel', 'view_count');
        
        $chapterMonth = $this->chapterModel->ListsFields('id',  'YEAR(created_at) = YEAR(CURDATE()) AND MONTH(created_at) = MONTH(CURDATE()) ', [], '', 1, 1000000);
        $chapterMonth = count($chapterMonth['data']);
        
        $userMonth = $this->userModel->ListsFields('id',  'YEAR(created_at) = YEAR(CURDATE()) AND MONTH(created_at) = MONTH(CURDATE()) ', [], '', 1, 100000);
        $userMonth = count($userMonth['data']);
        
        $vipMonth = $this->vipModel->ListsFields('id',  'YEAR(created_at) = YEAR(CURDATE()) AND MONTH(created_at) = MONTH(CURDATE()) ', [], '', 1, 100000);
        $vipMonth = count($vipMonth['data']);
        
        $translateMonth = $this->translateModel->ListsFields('id',  'YEAR(created_at) = YEAR(CURDATE()) AND MONTH(created_at) = MONTH(CURDATE()) ', [], '', 1, 100000);
        $translateMonth = count($translateMonth['data']);
        
        $commentMonth = $this->commentModel->ListsFields('id',  'YEAR(created_at) = YEAR(CURDATE()) AND MONTH(created_at) = MONTH(CURDATE()) ', [], '', 1, 100000);
        $commentMonth = count($commentMonth['data']);
        
        $reportMonth = $this->reportModel->ListsFields('id',  'YEAR(created_at) = YEAR(CURDATE()) AND MONTH(created_at) = MONTH(CURDATE()) ', [], '', 1, 100000);
        $reportMonth = count($reportMonth['data']);
        
        $visitorMonth = $this->visitorModel->ListsFields("device_type, COUNT(*) AS total_accesses, COUNT(DISTINCT ip) AS unique_ip_count",  'YEAR(updated_at) = YEAR(CURDATE()) AND MONTH(updated_at) = MONTH(CURDATE())  GROUP BY device_type', [], 'device_type ASC', 1, 10);
        
       
        $data = [
            'month' => date('Y-m-d'),    
            'manga' => $mangaMonth,
            'chapter' => $chapterMonth,
            'view' => $viewMonth,
            'comment' => $commentMonth,
            'vip' => $vipMonth,
            'translate' => $translateMonth,
            'user' => $userMonth,
            'report' => $reportMonth,
            'visitor' => json_encode($visitorMonth['data'])
        ];
            
        if(empty($checkExist['data'])){
            $this->dashboardModel->addPost('otakusic_dashboard', $data);
        } else {
            $this->dashboardModel->editPost('otakusic_dashboard', $checkExist['data'][0]['id'], $data);
        }
        
        redirect(admin_url('dashboard'));
    }
    
    public function options()
    {
        echo Render::html('Backend/caching_index', $this->data);
    }
    
    public function caching($type = '')
    {
        $cacheBasePath = ROOT_PATH . '/writeable/cache/otakusic.com';
    
        switch ($type) {
            case 'doc-truyen':
                $slugs = $this->getTodayUpdatedSlugs();
                $folder = $cacheBasePath . '/doc-truyen';
                foreach ($slugs as $slug) {
                    if (empty($slug)) continue; // Bỏ slug rỗng để tránh xóa folder gốc
                    $path = $folder . '/' . $slug;
                    if (is_dir($path)) {
                        $this->deleteFolder($path);
                    }
                }
                break;
    
            case 'chi-tiet':
                $slugs = $this->getTodayUpdatedSlugs();
                $folder = $cacheBasePath . '/chi-tiet';
                foreach ($slugs as $slug) {
                    if (empty($slug)) continue;
                    $path = $folder . '/' . $slug;
                    if (is_dir($path)) {
                        $this->deleteFolder($path);
                    }
                }
                break;
    
            case 'home':
                $filePath = $cacheBasePath . '/index-https.html_gzip';
                if (file_exists($filePath)) {
                    unlink($filePath);
                }
                $filePath = $cacheBasePath . '/index-mobile-https.html_gzip';
                if (file_exists($filePath)) {
                    unlink($filePath);
                }
                break;
    
            default:
                if (is_dir($cacheBasePath)) {
                    $items = scandir($cacheBasePath);
                    foreach ($items as $item) {
                        if ($item === '.' || $item === '..') {
                            continue;
                        }
                        $path = $cacheBasePath . '/' . $item;
                        if (is_dir($path)) {
                            $this->deleteFolder($path);
                        } else {
                            unlink($path);
                        }
                    }
                }
                break;
        }
    
        redirect(admin_url('dashboard/options'));
    }
    
    protected function getTodayUpdatedSlugs()
    {
        $today = date('Y-m-d');
    
        // Bổ sung thêm 'slug' để lấy ra luôn
        $mangas = $this->novelModel->ListsFields('id, slug', 'DATE(updated_at) = ?', [$today], '', 1, 1000);
    
        $slugs = [];
        foreach ($mangas['data'] as $manga) {
            if (!empty($manga['slug'])) {
                $slugs[] = $manga['slug'];
            }
        }
        return $slugs;
    }
    
    public function deleteFolder($folderPath) {
        // Bảo vệ không xóa folder gốc
        $protectedFolders = [
            realpath(ROOT_PATH . '/writeable/cache/otakusic.com'),
            realpath(ROOT_PATH . '/writeable/cache/otakusic.com/doc-truyen'),
            realpath(ROOT_PATH . '/writeable/cache/otakusic.com/chi-tiet'),
        ];
    
        if (in_array(realpath($folderPath), $protectedFolders)) {
            return false;
        }
    
        if (!is_dir($folderPath)) {
            return false;
        }
    
        $items = scandir($folderPath);
        foreach ($items as $item) {
            if ($item === '.' || $item === '..') {
                continue;
            }
            $path = $folderPath . '/' . $item;
            if (is_dir($path)) {
                $this->deleteFolder($path);
            } else {
                unlink($path);
            }
        }
    
        return rmdir($folderPath);
    }



   
}
