<?php

namespace App\Blocks\Pagination;

use System\Core\BaseBlock;
use App\Models\PostsModel;
use App\Models\PostrelModel;
use App\Models\TermsModel;
use App\Libraries\Fastlang as Flang;

class PaginationBlock extends BaseBlock
{
    protected $postsModel;
    protected $modelGame;
    protected $termsModel;
    protected $limit;
    public function __construct()
    {
        $this->postsModel = new PostsModel();
        $this->setLabel('Pagination Block'); //Bat buoc: Khai bao ten cua Block
        $this->setName('Pagination'); //Bat buoc: Khai bao ten Folder Block
        //Bat buoc: Khai bao cac Props mac dinh cua Block
        $this->setProps([
            'layout'        =>'default',
         
        ]);
        $this->limit = option('default_limit') ?? 10;
    }
    
    // đây là function xử lý data bắt buộc phải có
    public function handleData()
    { 
        return $this->getProps();;
    }

}