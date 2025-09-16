<?php

namespace App\Blocks\Tab;

use System\Core\BaseBlock;
use App\Models\PostsModel;

class TabBlock extends BaseBlock
{
    protected $mangaModel;
    protected $featuredModel;
    protected $limit;
    public function __construct()
    {
        $this->mangaModel = new PostsModel('manga');
        $this->featuredModel = new PostsModel('manga');
        $this->setLabel('Tab Block'); //Bat buoc: Khai bao ten cua Block
        $this->setName('Tab'); //Bat buoc: Khai bao ten Folder Block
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
        $mangasTop = $this->featuredModel->ListsFields('*',  'status = ?', ['active'], 'view_count DESC', 1, 8);
        $mangasFeatured = $this->featuredModel->ListsFields('*',  'status = ?', ['active'], 'view_count DESC', 1, 1);

        return [
            'mangasTop' => $mangasTop,
            'mangasFeatured' => $mangasFeatured,
            'props' => $props
        ];
    }
}