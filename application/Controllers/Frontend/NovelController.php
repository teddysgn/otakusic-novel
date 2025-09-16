<?php

namespace App\Controllers\Frontend;

use System\Core\BaseController;
use System\Libraries\Render;
use App\Models\PostsModel;
use App\Models\PostrelModel;
use App\Models\TermsModel;
use App\Models\UsersModel;
use System\Drivers\Cache\UriCache;
use System\Libraries\Session;

class novelController extends BaseController
{
    protected $novelModel;
    protected $chapterModel;
    protected $commentModel;
    protected $contentModel;
    protected $visitorModel;
    protected $usersModel;
    protected $ratingModel;
    protected $cache;
    protected $limit;
    protected $ip;
    protected $termModel;

    public function __construct()
    { 
        if (!headers_sent()) ob_start();
        $this->novelModel       = new PostsModel('novel');
        $this->visitorModel     = new PostsModel('visitors');
        $this->ratingModel      = new PostsModel('rating');
        $this->chapterModel     = new PostsModel('novel_chapters');
        $this->commentModel     = new PostsModel('comments');
        $this->contentModel     = new PostsModel('user_content');
        $this->termModel        = new TermsModel();
        $this->usersModel       = new UsersModel();
        load_helpers(['images']);
        load_helpers(['frontend']);
        $this->cache = new UriCache(5, 'html');
        $this->cache->cacheLogin(true); //Van cho Caching cho du nguoi dung Login
        $this->cache->cacheMobile(true);
        $this->limit = option('default_limit') ?? 10;
        $this->data('site_name', option('site_title'));
        
        // if(Session::get('user_id') != null || isset($_COOKIE['otakusic_novel'])){
        //     $this->usersModel->updateUser(Session::get('user_id') ?? $_COOKIE['otakusic_novel'], ['last_online' => date('Y-m-d H:i:s')]);
        // }
    }
   
  
    public function detail($slug)
    {
        $this->track('detail');
        // $cachedata = $this->cache->get();
        // if (!empty($cachedata)) {
        //     $this->cache->headers();
        //     echo $cachedata;
        //     exit();
        // } else {
            // ======================================== Details ========================================
            $novel = $this->novelModel->getBySlug($slug, 'id, created_by, name, slug, thumb_url, latest_chapter, view_count, view_fake, slug_categories, status, created_role, origin_name, finish, categories, author, updated_at, release_year, content, translator, type');
            
            
            if(empty($novel) || $novel['status'] != 'active'){
                redirect(base_url());
            }
    
    
            // ======================================== chapters ========================================
            $fields = 'id, chapter_name, chapter_title, updated_at, chapter_slug, status';
            $where = 'novel_slug = ?';
            $params = [$slug];
    
            // Danh sách truyện đã lưu
            $saved = [];
            if(Session::has('user_id') || isset($_COOKIE['otakusic_novel'])){
                $user_id = Session::get('user_id') ?? $_COOKIE['otakusic_novel'];
                $saved = $this->contentModel->getPostByQuery('otakusic_user_content', " WHERE user_id = " . $user_id . " AND type = 'saved' AND novel_id = " . $novel['id']);
            }
            
            
            $ratings = $this->ratingModel->ListsFields('*', 'novel_slug = ?', [$slug], "id DESC", 1, 100000);
            $countRating = count($ratings['data']) ;
            $sumRating = 0;
            
            foreach($ratings['data'] as $rating){
                $sumRating += $rating['rating'];
            }
            
            $avgRating = $countRating > 0 ? number_format($sumRating / $countRating, 1) : 0;
            
            // Lấy danh sách chapter
            $typeNovel = $novel['type'];
            $chapters = [];
            if ($typeNovel === 'self') {
                $chapters = $this->chapterModel->ListsFields(
                    $fields,
                    'novel_slug = ? AND status = ?',
                    [$slug, 'active'],
                    'CAST(chapter_name AS DECIMAL(10,3)) DESC',
                    1,
                    100000
                )['data'];
        
                foreach ($chapters as &$ch) {
                    $ch['source'] = 'self';
                }
        
            } elseif ($typeNovel === 'crawl') {
                $baseUrl = "https://www.tvtruyen.com/{$slug}.html";
                $client = new \GuzzleHttp\Client([
                    'verify' => false,
                    'timeout' => 20,
                    'headers' => ['User-Agent' => 'Mozilla/5.0']
                ]);
        
                // lấy toàn bộ list chapter
                $response = $client->get($baseUrl);
                $html = (string) $response->getBody();
                $crawler = new \Symfony\Component\DomCrawler\Crawler($html);
        
                $lastPage = 1;
                $crawler->filter('.custom-pagination-list a.custom-page-link')->each(function($node) use (&$lastPage) {
                    $text = trim($node->text());
                    if (is_numeric($text) && intval($text) > $lastPage) {
                        $lastPage = intval($text);
                    }
                });
        
                $crawlPage = function($url) use ($client, &$chapters) {
                    $res = $client->get($url);
                    $html = (string)$res->getBody();
                    $crawler = new \Symfony\Component\DomCrawler\Crawler($html);
        
                    $crawler->filter('ul.list-chapter li a')->each(function($node) use (&$chapters) {
                        $href  = $node->attr('href');
                        $rawTitle = trim($node->text());
                    
                        // Lấy số chương (vd: 5, 5.5, ...)
                        preg_match('/(\d+(\.\d+)?)/', $rawTitle, $matches);
                        $chapterName = $matches[1] ?? '';
                    
                        // Xoá "Chương/Chap/Chapter + số + ký hiệu (:.-) nếu có"
                        $cleanTitle = preg_replace('/^(Chương|Chap|Chapter)\s*\d+(\.\d+)?\s*[:.\-]?\s*/i', '', $rawTitle);
                        
                        // Xoá "#số." ở đầu (vd: "#4.")
                        $cleanTitle = preg_replace('/^#\d+\.\s*/', '', $cleanTitle);
                        
                        // Xoá trường hợp ":-số " ngay sau số chương (vd: "251: -4 ")
                        $cleanTitle = preg_replace('/:\s*-\d+\s*/', ': ', $cleanTitle);
                        
                        $cleanTitle = trim($cleanTitle);
                    
                        $chapters[] = [
                            'chapter_name'  => $chapterName,
                            'chapter_title' => $cleanTitle,
                            'chapter_slug'  => basename($href),
                            'url'           => $href,
                            'source'        => 'crawl'
                        ];
                    });

                };
        
                for ($i = 1; $i <= $lastPage; $i++) {
                    $url = $i == 1 ? $baseUrl : $baseUrl . "?page={$i}#list-chapter";
                    $crawlPage($url);
                }
        
                // gộp DB (nếu có chương thêm tay)
                $manualChapters = $this->chapterModel->ListsFields(
                    $fields,
                    'novel_slug = ? AND status = ?',
                    [$slug, 'active'],
                    'CAST(chapter_name AS DECIMAL(10,3)) ASC',
                    1,
                    100000
                )['data'];
        
                foreach ($manualChapters as &$ch) {
                    $ch['source'] = 'self';
                }
        
                $chapters = array_merge($chapters, $manualChapters);
        
                // sort desc (chương mới nhất ở đầu)
                usort($chapters, function($a, $b) {
                    return (float)$b['chapter_name'] <=> (float)$a['chapter_name'];
                });
            }
            
    
            // Gửi dữ liệu ra Views
            $this->data('novel', $novel);
            $this->data('chapters', $chapters);
            $this->data('saved_ids', $saved);
            $this->data('countRating', $countRating);
            $this->data('sumRating', $sumRating);
            $this->data('avgRating', $avgRating);
            $this->data('title', $novel['name'] . ' | Otakusic');
            $result = Render::html('Frontend/novel_detail', $this->data);
            $this->cache->set($result);
            echo $result;
            exit();
        // }
    }

    public function chapter($slug = '', $chapter_number = '')
    {
        $type = $_GET['type'] ?? '';
    
        // ============================
        // Lấy thông tin novel
        $novel = $this->novelModel->getBySlug($slug, 'status, name, created_role, content, slug, type');
        if (empty($novel)) {
            redirect(base_url());
        }
    
        $typeNovel = $novel['type']; // self | crawl
        $fields = 'id, chapter_name, chapter_title, content, chapter_slug, novel_slug, status, updated_at';
    
        $chapters = [];
    
        // ============================
        // Nếu là self thì chỉ lấy DB
        if ($typeNovel === 'self') {
            $chapters = $this->chapterModel->ListsFields(
                $fields,
                'novel_slug = ?',
                [$slug],
                'CAST(chapter_name AS DECIMAL(10,3)) DESC',
                1,
                100000
            )['data'];
    
            foreach ($chapters as &$ch) {
                $ch['source'] = 'self';
            }
    
        } elseif ($typeNovel === 'crawl') {
            // ============================
            // Crawl list chương
            $baseUrl = "https://www.tvtruyen.com/{$slug}.html";
            $client = new \GuzzleHttp\Client([
                'verify' => false,
                'timeout' => 20,
                'headers' => ['User-Agent' => 'Mozilla/5.0']
            ]);
    
            $response = $client->get($baseUrl);
            $html = (string) $response->getBody();
            $crawler = new \Symfony\Component\DomCrawler\Crawler($html);
    
            $lastPage = 1;
            $crawler->filter('.custom-pagination-list a.custom-page-link')->each(function($node) use (&$lastPage) {
                $text = trim($node->text());
                if (is_numeric($text) && intval($text) > $lastPage) {
                    $lastPage = intval($text);
                }
            });
    
            $crawlChapters = [];
            $crawlPage = function($url) use ($client, &$crawlChapters) {
                $res = $client->get($url);
                $html = (string)$res->getBody();
                $crawler = new \Symfony\Component\DomCrawler\Crawler($html);
    
                $crawler->filter('ul.list-chapter li a')->each(function($node) use (&$crawlChapters) {
                    $href  = $node->attr('href');
                    $rawTitle = trim($node->text());
    
                    preg_match('/(\d+(\.\d+)?)/', $rawTitle, $matches);
                    $chapterName = $matches[1] ?? '';
    
                    $cleanTitle = preg_replace('/^(Chương|Chap|Chapter)\s*\d+(\.\d+)?\s*[:.\-]?\s*/i', '', $rawTitle);
                    $cleanTitle = preg_replace('/^#\d+\.\s*/', '', $cleanTitle);
                    $cleanTitle = preg_replace('/:\s*-\d+\s*/', ': ', $cleanTitle);
                    $cleanTitle = trim($cleanTitle);
    
                    $crawlChapters[] = [
                        'chapter_name'  => $chapterName,
                        'chapter_title' => $cleanTitle,
                        'chapter_slug'  => basename($href),
                        'url'           => $href,
                        'source'        => 'crawl'
                    ];
                });
            };
    
            for ($i = 1; $i <= $lastPage; $i++) {
                $url = $i == 1 ? $baseUrl : $baseUrl . "?page={$i}#list-chapter";
                $crawlPage($url);
            }
    
            // ============================
            // Lấy danh sách self từ DB
            $manualChapters = $this->chapterModel->ListsFields(
                $fields,
                'novel_slug = ?',
                [$slug],
                'CAST(chapter_name AS DECIMAL(10,3)) ASC',
                1,
                100000
            )['data'];
    
            foreach ($manualChapters as &$ch) {
                $ch['source'] = 'self';
            }
    
            // ============================
            // Gộp self + crawl, ưu tiên self
            $temp = [];
    
            foreach ($manualChapters as $ch) {
                $temp[(string) $ch['chapter_name']] = $ch;
            }
    
            foreach ($crawlChapters as $ch) {
                $key = (string) $ch['chapter_name'];
                if (!isset($temp[$key])) {
                    $temp[$key] = $ch;
                }
            }
    
            $chapters = array_values($temp);
    
            // sort desc
            usort($chapters, function($a, $b) {
                return (float)$b['chapter_name'] <=> (float)$a['chapter_name'];
            });
        }
    
        // ============================
        // Tìm chương hiện tại
        $currentChapter = null;
        foreach ($chapters as $ch) {
            if ($ch['chapter_slug'] == $chapter_number || $ch['chapter_slug'] == 'chuong-' . $chapter_number) {
                $currentChapter = $ch;
                break;
            }
        }
        
    
        if (!$currentChapter || (isset($currentChapter['status']) && $currentChapter['status'] == 'inactive')) {
            redirect(novel_detail($slug));
        }
    
        // ============================
        // Lấy content
        if ($currentChapter['source'] === 'self') {
            // Ưu tiên DB
            $chapterFromDb = $this->chapterModel->getPostByQuery(
                'otakusic_novel_chapters',
                "WHERE novel_slug = '{$slug}' AND chapter_slug = '{$currentChapter['chapter_slug']}' LIMIT 1",
                '*'
            );
            
            $currentChapter['content'] = trim(nl2br(strip_tags(preg_replace('/(<br\s*\/?>\s*){2,}/i', '<br>', $chapterFromDb['content'])))) ?? 'Chưa có nội dung chương này!';
        } elseif ($currentChapter['source'] === 'crawl') {
            try {
                $res = $client->get($currentChapter['url']);
                $html = (string)$res->getBody();
                $crawler = new \Symfony\Component\DomCrawler\Crawler($html);
    
                $node = $crawler->filter('#chapter-content');
    
                // xóa phần chữ ký
                $node->filter('.signature')->each(function ($n) {
                    foreach ($n as $child) {
                        $child->parentNode->removeChild($child);
                    }
                });
    
                $content = $node->html();
    
                // Thay domain thành otakusic.org
                $content = preg_replace(
                    '/\b([a-z0-9.-]+)\.(com|vn|net|org|net\.vn)\b/i',
                    '<a href="'.base_url().'" class="text-primary">otakusic.org</a>',
                    $content
                );
    
                $currentChapter['content'] = $content;
            } catch (\Exception $e) {
                $currentChapter['content'] = 'Lỗi tải nội dung chương!';
            }
        }
    
        // ============================
        // Trả về view
        $this->data('chapters', $chapters);
        $this->data('currentChapter', $currentChapter);
        $this->data('details', $novel);
        $this->data('title', $novel['name'] . ' | Chương ' . $currentChapter['chapter_name']);
    
        $result = Render::html('Frontend/novel_chapter', $this->data);
        echo $result;
    }


    
    public function category($slug = '', $paged = 1)
    {
        $cachedata = $this->cache->get();
        if (!empty($cachedata)) {
            $this->cache->headers();
            echo $cachedata;
            exit();
        } else {
            $categories = $this->termModel->getTerms('slug, name');
            $curentCategory = $this->termModel->getTermBySlug($slug);
    
            usort($categories, function ($a, $b) {
                return strcmp($a['slug'], $b['slug']);  // So sánh chuỗi 'name'
            });
         
            $this->data('categories', $categories);
            $this->data('curentCategory', $curentCategory);
            $this->data('slug', $slug);
            $this->data('paged', $paged);
            $this->data('title', $curentCategory['name'] . ' | Thể loại | Otakusic');
            echo Render::html('Frontend/novel_category', $this->data);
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

    private function track($fields) {
        $user_id    = Session::get('user_id') ?? ($_COOKIE['otakusic_novel'] ?? '');
        $user       = $this->usersModel->getUserById($user_id);
        $ip         = $this->getUserIP();
        $device     = $this->getDeviceType();
        $userAgent  = $_SERVER['HTTP_USER_AGENT'];
        
        // Chặn user-agent chứa "bot", "spider", "crawler" (không phân biệt hoa thường)
        // if (preg_match('/bot|spider|crawler/i', $userAgent)) {
        if (preg_match('/spider|crawler/i', $userAgent)) {
            redirect(base_url()); // Không ghi log, không xử lý gì cả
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
