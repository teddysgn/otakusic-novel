<?php

namespace App\Controllers\Frontend;

use System\Core\BaseController;
use System\Libraries\Render;
use App\Libraries\Fastlang as Flang;
use App\Models\PostsModel;
use System\Libraries\Session;
use System\Drivers\Cache\UriCache;
use App\Models\UsersModel;
use System\Libraries\Validate;

class GroupController extends BaseController
{
    protected $assets;
    protected $cache;
    protected $settings;
    protected $folder_uploads;
    protected $usersModel;
    protected $groupModel;
    protected $userGroupModel;
    protected $requestGroupModel;

    public function __construct()
    {
        load_helpers(['images']);
        load_helpers(['frontend']);
        
        $this->folder_uploads   = 'public/uploads/user/';
        $this->groupModel       = new PostsModel('group');
        $this->usersModel       = new UsersModel();
        $this->userGroupModel   = new PostsModel('user_group');
        $this->requestGroupModel    = new PostsModel('group_requests');

        $cache_gzip = option('cache_gzip') ?? 0;
    }
    
    public function index()
    {
        $user_id    = Session::get('user_id');
        $user       = $this->usersModel->getUserById($user_id);

        $where      = "status = ?";
        $params     = ['active'];
        
        if(S_GET('q') != null){
            $where .= " AND name LIKE ?";
            $params[] = "%" .S_GET('q') . "%";
        }
        
        $groups     = $this->groupModel->ListsFields("*", $where, $params, "point DESC", 1, 100);
        
        foreach($groups['data'] as $key => $group){
            $member     = $this->userGroupModel->ListsFields("*", "group_id = ?", [$group['id']], "role ASC", 1, $group['size']);
            $groups['data'][$key]['count'] = count($member['data']);
            
            if(!empty($member['data'][0])){
                $host = $this->usersModel->getUserById($member['data'][0]['user_id']);
                $groups['data'][$key]['host'] = $host['fullname'];
            }
            
        }
        
        $checkUserInGroup     = $this->userGroupModel->ListsFields("*", "user_id = ?", [$user_id], "id ASC", 1, 1);
        if(!empty($checkUserInGroup['data'])){
            redirect(base_url('group/info'));
        } else {
            $this->data('user', $user);
            $this->data('keysearch', S_GET('q') ?? '');
            $this->data('groups', $groups);
            $this->data('title', 'Bang hội | Otakusic');
            
            $result = Render::html('Frontend/group_index', $this->data);
            echo $result;
        }
        
        
    }
    
    public function info()
    {
        $user_id    = Session::get('user_id');
        $user       = $this->usersModel->getUserById($user_id);

        $group      = $this->userGroupModel->ListsFields("*", "user_id = ?", [$user_id], "", 1, 1);
        
        $members    = $this->userGroupModel->ListsFields("*", "group_id = ?", [$group['data'][0]['group_id']], "role ASC", 1, 100);
        $count      = count($members['data']);
        
        $info       = $this->groupModel->getById($group['data'][0]['group_id']);
        
        $membersList = [];

        foreach ($members['data'] as $member) {
            // Gọi model để lấy thông tin user theo user_id
            $user = $this->usersModel->getUserById($member['user_id']);
        
            // Nếu tìm thấy user, tiến hành gộp thông tin
            if ($user) {
                $membersList[] = array_merge($user, $member);
            }
        }
        
        
        $requests     = $this->requestGroupModel->getAllPostsByQuery(
                                "otakusic_group_requests AS r",
                                "JOIN 
                                        otakusic_user AS u ON u.id = r.user_id
                                    LEFT JOIN 
                                        otakusic_level AS l ON l.experience_required = (
                                            SELECT MAX(experience_required)
                                            FROM otakusic_level
                                            WHERE experience_required <= u.experience
                                        )
                                    WHERE 
                                        r.group_id = " . $group['data'][0]['group_id'] . " AND r.status = 'pending'",
                                "u.fullname, u.vip, r.*, l.level"
                            );
                            
        $ranks = $this->groupModel->ListsFields("*", "status = ?", ['active'], "point DESC", 1, 1000);
        foreach($ranks['data'] as $key => $rank){
            $member     = $this->userGroupModel->ListsFields("*", "group_id = ?", [$rank['id']], "role ASC", 1, $rank['size']);
            $ranks['data'][$key]['count'] = count($member['data']);
            
            if(!empty($member['data'][0])){
                $host = $this->usersModel->getUserById($member['data'][0]['user_id']);
                $ranks['data'][$key]['host'] = $host['fullname'];
            }
        }

        $this->data('info', $info);
        $this->data('count', $count);
        $this->data('host', $group['data'][0]);
        $this->data('membersList', $membersList);
        $this->data('requests', $requests);
        $this->data('ranks', $ranks);
        $this->data('title', 'Bang hội | Otakusic');
        
        $result = Render::html('Frontend/group_manage', $this->data);
        echo $result;
    }
    
}