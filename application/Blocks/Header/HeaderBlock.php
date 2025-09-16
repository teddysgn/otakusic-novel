<?php

namespace App\Blocks\Header;

use System\Core\BaseBlock;
use App\Models\TermsModel;
use App\Models\UsersModel;
use System\Libraries\Session;

class HeaderBlock extends BaseBlock
{
    protected $termModel;
    protected $userModel;
    protected $admin_user;
    
    public function __construct()
    {
        $this->setLabel('Header Block'); //Bat buoc: Khai bao ten cua Block
        $this->setName('Header'); //Bat buoc: Khai bao ten Folder Block
        //Bat buoc: Khai bao cac Props mac dinh cua Block
        $this->termModel = new TermsModel();
        $this->setProps([
            'layout' => 'default',
        ]);
        
        $this->userModel        = new UsersModel;
        if(Session::has('user_id') || isset($_COOKIE['otakusic_amme'])){
            $user_id = Session::get('user_id') ?? $_COOKIE['otakusic_amme'];
            $this->admin_user = $this->userModel->getUserById($user_id);
        }
        
    }
    // đây là function xử lý data bắt buộc phải có
    public function handleData()
    {
        $categories = $this->termModel->getTerms('*');
        

        usort($categories, function ($a, $b) {
            return strcmp($a['slug'], $b['slug']);  // So sánh chuỗi 'name'
        });
        return [
            'user'          => $this->admin_user,
            'categories'    => $categories,
            'props'         => $this->getProps(),
        ];
    }
}