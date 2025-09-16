<?php

namespace App\Blocks\Sidebar;

use System\Core\BaseBlock;
use App\Models\UsersModel;
use System\Libraries\Session;

class SidebarBlock extends BaseBlock
{
    protected $userModel;
    protected $admin_user;
    
    public function __construct()
    {
        $this->setLabel('Sidebar Block');
        $this->setName('Sidebar');
        $this->setProps([
            'layout'      => 'default',
            'label'       => 'Danh sách tập',
        ]);
        
        $this->userModel        = new UsersModel;
        $user_id = Session::get('user_id') ?? $_COOKIE['otakusic_amme'];
        $this->admin_user = $this->userModel->getUserById($user_id);
    }

    // đây là function xử lý data bắt buộc phải có
    public function handleData()
    {
        return [
            'user'  => $this->admin_user,
            'props' => $this->getProps()
        ];
    }
}
