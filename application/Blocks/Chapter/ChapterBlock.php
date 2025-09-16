<?php

namespace App\Blocks\Chapter;

use System\Core\BaseBlock;

class ChapterBlock extends BaseBlock
{

    public function __construct()
    {
        $this->setLabel('Chapter Block');
        $this->setName('Chapter');
        $this->setProps([
            'layout'      => 'default',
            'label'       => 'Danh sách tập',
        ]);
    }

    // đây là function xử lý data bắt buộc phải có
    public function handleData()
    {
        return $this->getProps();
    }
}
