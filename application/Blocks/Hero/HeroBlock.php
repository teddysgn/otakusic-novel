<?php

namespace App\Blocks\Hero;

use System\Core\BaseBlock;
use App\Models\PostsModel;

class HeroBlock extends BaseBlock
{
    protected $novelModel;
    protected $chapterModel;
    public function __construct()
    {
        $this->setLabel('Hero Block'); //Bat buoc: Khai bao ten cua Block
        $this->setName('Hero'); //Bat buoc: Khai bao ten Folder Block
        $this->novelModel = new PostsModel('novel');
        $this->chapterModel = new PostsModel('chapters');
        //Bat buoc: Khai bao cac Props mac dinh cua Block
        $this->setProps([
            'layout' => 'default',
        ]);
    }
    // đây là function xử lý data bắt buộc phải có
    public function handleData()
    {
        $props      = $this->getProps();
        $fields     = $props['fields'];
        $limit      = $props['limit'];
        $where      = $props['where'];
        $params     = $props['params'];
        $orderby    = $props['orderby'];
        $page       = $props['paged'] ?? 1;
        $novels     = $this->novelModel->ListsFields($fields, $where, $params, $orderby, $page, $limit);

        return [
            'novels' => $novels,
            'props' => $props
        ];
    }
}