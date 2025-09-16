<?php

namespace App\Blocks\ComingSoon;

use System\Core\BaseBlock;
use App\Models\PostsModel;

class ComingSoonBlock extends BaseBlock
{
    protected $mangaModel;
    protected $featuredModel;
    protected $limit;
    public function __construct()
    {
        $this->mangaModel = new PostsModel('manga');
        $this->featuredModel = new PostsModel('details');
        $this->setLabel('Coming Soon Block'); //Bat buoc: Khai bao ten cua Block
        $this->setName('ComingSoon'); //Bat buoc: Khai bao ten Folder Block
        //Bat buoc: Khai bao cac Props mac dinh cua Block
        $this->setProps([
            'layout'        => 'default',
        ]);
        $this->limit = option('default_limit') ?? 10;
    }

    // đây là function xử lý data bắt buộc phải có
    public function handleData()
    {
        $props =  $this->getProps();
        $mangasDay = $this->mangaModel->ListsFields('*',  '', [], 'view_day DESC', 1, 5);
        $mangasWeek = $this->mangaModel->ListsFields('*',  '', [], 'view_week DESC', 1, 5);
        $mangasMonth = $this->mangaModel->ListsFields('*',  '', [], 'view_month DESC', 1, 5);
        $mangasMonth = $this->mangaModel->ListsFields('*',  '', [], 'view_month DESC', 1, 5);
        $mangasFeatured = $this->featuredModel->ListsFields('*',  '', [], 'view_count DESC', 1, 1);

        return [
            'mangasDay' => $mangasDay,
            'mangasWeek' => $mangasWeek,
            'mangasMonth' => $mangasMonth,
            'mangasFeatured' => $mangasFeatured,
            'props' => $props
        ];
    }
}