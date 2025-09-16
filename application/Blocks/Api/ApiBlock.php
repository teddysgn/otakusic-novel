<?php

namespace App\Blocks\Api;

use System\Core\BaseBlock;

class ApiBlock extends BaseBlock
{

    public function __construct()
    {
        $this->setLabel('Api Block');
        $this->setName('Api');
        $this->setProps([
            'layout'      => 'default',
        ]);
    }

    // đây là function xử lý data bắt buộc phải có
    public function handleData()
    {
        return $this->getProps();
    }
}