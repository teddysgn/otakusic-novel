<?php

namespace App\Controllers\Backend;

use System\Core\BaseController;
use System\Libraries\Render;
use System\Libraries\Session;
use App\Models\PostsModel;

class CrawlController extends BaseController
{
    protected $slug = 'crawl';
    protected $userModel;
    protected $chapterModel;
    protected $userContentModel;

    public function __construct()
    {
        load_helpers(['backend']);
        $this->userContentModel = new PostsModel('user_content');
        $this->chapterModel     = new PostsModel('novel_chapters');
        $this->novelModel       = new PostsModel('novel');
    }

    public function notification($paged = 1)
    {
        $fields = '*';
        $limit  = 1000;
        $where  = 'DATE(updated_at) = ?';
        $params = [date('Y-m-d')];
    
        // Danh sách novel được cập nhật hôm nay
        $novels = $this->novelModel->ListsFields($fields, $where, $params, 'name DESC', 1, $limit);
    
        // Danh sách novel mà người dùng đã lưu
        $userContents = $this->userContentModel->ListsFields($fields, "type = ? AND novel_id <> ?", ['saved', ''], 'user_id DESC', 1, $limit);
    
        // Gom novel_id theo user_id
        $userSavedMap = [];
        foreach ($userContents['data'] as $saved) {
            $userSavedMap[$saved['user_id']][] = $saved['novel_id'];
        }
    
        // Lặp qua từng user
        foreach ($userSavedMap as $user_id => $saved_novel_ids) {
            foreach ($novels['data'] as $novel) {
                $novel_id = $novel['id'];
    
                if (in_array($novel_id, $saved_novel_ids)) {
                    $novel_name  = $novel['name'];
                    $novel_slug  = $novel['slug'];
                    $novel_thumb = $novel['thumb_url'];
                    $latest_chapter = $novel['latest_chapter'];
    
                    $message = "Truyện '{$novel_name}' đã có chương mới: {$latest_chapter}";
                    $this->saveNotification($user_id, $novel_name, $novel_slug, $novel_thumb, $message);
                }
            }
        }
        redirect(admin_url('dashboard'));
    }
    
    private function saveNotification($user_id, $novel_name, $novel_slug, $novel_thumb, $message) {
        $notificationModel = new PostsModel('notifications');
        $today = date("Y-m-d");
        $checkExist = $notificationModel->ListsFields('*', "user_id = ? AND novel_slug = ? AND DATE(created_at) = ?", [$user_id, $novel_slug, $today], 1, 1);
        if(empty($checkExist['data'])){
            $notificationModel->addPost('otakusic_notifications', [
                'type' => 'new_chapter',
                'user_id' => $user_id,
                'message' => $message,
                'novel_name' => $novel_name,
                'novel_slug' => $novel_slug,
                'novel_thumb' => $novel_thumb,
                'created_at' => date('Y-m-d H:i:s'),
                'is_read' => 0
            ]);
        }
    }
}
