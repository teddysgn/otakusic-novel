<?php

namespace App\Blocks\Detail;

use System\Core\BaseBlock;
use App\Models\PostsModel;
use App\Models\PostrelModel;

use App\Libraries\Fastlang as Flang;

class DetailBlock extends BaseBlock
{
    protected $postsModel;
    protected $modelGame;
    public function __construct()
    {
        $this->postsModel = new PostsModel();
        $this->setLabel('Detail Block'); //Bat buoc: Khai bao ten cua Block
        $this->setName('Detail'); //Bat buoc: Khai bao ten Folder Block
        //Bat buoc: Khai bao cac Props mac dinh cua Block
        $this->setProps([
            'layout' => 'default',
        ]);
    }
    // đây là function xử lý data bắt buộc phải có
    public function handleData()
    {
        // Get Props
        return $this->getProps();
    }
}