<?php

namespace App\Controllers\Backend;

use System\Core\BaseController;
use System\Libraries\Render;
use System\Libraries\Session;
use App\Models\PostsModel;
use App\Models\TermsModel;
use App\Models\UsersModel;

class TestController extends BaseController
{

    public function __construct()
    {
        
    }
    
    public function index($paged = 1)
    {
        
        echo Render::html('Backend/test_index');
    }
 
}
