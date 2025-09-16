<?php

namespace App\Controllers\Api;

use System\Core\BaseController;
use System\Libraries\Render;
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
        
        $this->folder_uploads       = 'public/uploads/group/';
        $this->groupModel           = new PostsModel('group');
        $this->usersModel           = new UsersModel();
        $this->userGroupModel       = new PostsModel('user_group');
        $this->requestGroupModel    = new PostsModel('group_requests');

        $cache_gzip = option('cache_gzip') ?? 0;
    }
    
    public function create(){
        // Nếu muốn trả JSON về:
        header('Content-Type: application/json');
        
        // Kiểm tra method POST
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode([
                'status' => 'error',
                'message' => 'Phương thức không hợp lệ'
            ]);
            exit;
        }
        
        // Lấy dữ liệu từ form
        $name           = S_POST('name') ?? '';
        $description    = $_POST['description'] ?? 'Chào mừng bạn đến với ' . $name;
        $avatar         = $_POST['avatar'] ?? '';
        
        // Xử lý logic (ví dụ: validate đơn giản)
        $errors = [];
        
        if (empty($name)) {
            $errors[] = 'Tên bang không được để trống';
        }
        
        if (empty($avatar)) {
            $errors[] = 'Bạn phải chọn avatar';
        }
        
        if (!empty($errors)) {
            echo json_encode([
                'status' => 'error',
                'message' => implode(', ', $errors),
            ]);
            exit;
        }
        
        $listRequestOfUser = $this->requestGroupModel->ListsFields("*", 'user_id = ?', [Session::get('user_id') ?? $_COOKIE['otakusic_novel']], 'id DESC', 1, 20);
        foreach($listRequestOfUser['data'] as $request){
            $this->requestGroupModel->deletePost('otakusic_group_requests', $request['id']);
        }
        
        
        $group_id = $this->groupModel->insert([
            'name'          => $name,
            'description'   => $description,
            'avatar'        => $avatar,
            'size'          => 100,
            'point'         => 0,
            'status'        => 'active',
            'created_at'    => date('Y-m-d H:i:s'),
            'updated_at'    => date('Y-m-d H:i:s'),
        ]);
        
        $this->userGroupModel->insert([
            'group_id'      => $group_id,
            'user_id'       => Session::get('user_id') ?? isset($_COOKIE['otakusic_novel']),
            'role'          => 'host',
            'contribute'    => 0,
        ]);
        
        // Trả về kết quả thành công
        echo json_encode([
            'status' => 'success',
            'message' => 'Tạo mới Bang hội thành công',
        ]);
    }
    
    public function edit(){
        // Nếu muốn trả JSON về:
        header('Content-Type: application/json');
        
        // Kiểm tra method POST
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode([
                'status' => 'error',
                'message' => 'Phương thức không hợp lệ'
            ]);
            exit;
        }
        
        // Lấy dữ liệu từ form
        $name           = S_POST('name') ?? '';
        $description    = $_POST['description'] ?? 'Chào mừng bạn đến với ' . $name;
        $avatar         = $_POST['avatar'] ?? '';
        $id             = $_POST['id'];
        
        // Xử lý logic (ví dụ: validate đơn giản)
        $errors = [];
        
        if (empty($name)) {
            $errors[] = 'Tên bang không được để trống';
        }
        
        if (empty($avatar)) {
            $errors[] = 'Bạn phải chọn avatar';
        }
        
        if (!empty($errors)) {
            echo json_encode([
                'status' => 'error',
                'message' => implode(', ', $errors),
            ]);
            exit;
        }
        
        $group_id = $this->groupModel->editPost('otakusic_group', $id, [
            'name'          => $name,
            'description'   => $description,
            'avatar'        => $avatar,
        ]);
        
        // Trả về kết quả thành công
        echo json_encode([
            'status' => 'success',
            'message' => 'Cập nhật thông tin Bang hội thành công',
        ]);
    }
    
    public function delete(){
        // Nếu muốn trả JSON về:
        header('Content-Type: application/json');
        
        // Kiểm tra method POST
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode([
                'status' => 'error',
                'message' => 'Phương thức không hợp lệ'
            ]);
            exit;
        }
        
        // Lấy dữ liệu từ form
        $user_id            = $_POST['user_id'];
        $userInGroup        = $this->userGroupModel->ListsFields("*", 'user_id = ?', [$user_id], 'id DESC', 1, 1);
        
        $group              = $this->groupModel->ListsFields("*", 'id = ?', [$userInGroup['data'][0]['group_id']], 'id DESC', 1, 1);
        $totalContribute    = $group['data'][0]['point'] - $userInGroup['data'][0]['contribute'];
        $this->groupModel->editPost('otakusic_group', $userInGroup['data'][0]['group_id'], [
            'point'    => $totalContribute,
        ]);
        
        $this->userGroupModel->deletePost("otakusic_user_group", $userInGroup['data'][0]['id']);
        
        // Trả về kết quả thành công
        echo json_encode([
            'status' => 'success',
            'message' => 'Đá thành viên ra khỏi Bang hội thành công',
            'contribute' => $totalContribute
        ]);
    }
    
    public function list() {
        // Lấy group_id từ GET hoặc POST
        $ranks = $this->groupModel->ListsFields("*", "status = ?", ['active'], "point DESC", 1, 1000);
        foreach($ranks['data'] as $key => $rank){
            $member     = $this->userGroupModel->ListsFields("*", "group_id = ?", [$rank['id']], "role ASC", 1, $rank['size']);
            $ranks['data'][$key]['count'] = count($member['data']);
            
            if(!empty($member['data'][0])){
                $host = $this->usersModel->getUserById($member['data'][0]['user_id']);
                $ranks['data'][$key]['host'] = $host['fullname'] ?? '';
            }
        }
        
        if (!empty($ranks['data'])):
            $i = 1;
            foreach ($ranks['data'] as $rank): ?>
                <tr class="bg-secondary-light">
                    <td class="px-3 py-2">#<?= $i; ?></td>
                    <td class="info-group px-3 py-2 flex items-center gap-4 group hover:bg-dark-100 transition cursor-pointer">
                        <img
                            src="/public/uploads/group/<?= htmlspecialchars($rank['avatar']) ?>"
                            alt="<?= htmlspecialchars($rank['name']) ?>"
                            class="w-16 h-16 rounded-full object-cover z-20" />
                        <div class="text-sm font-medium text-gray-200 group-hover:text-primary transition-colors duration-200">
                            <p class="mb-2 group-hover:text-primary"><?= htmlspecialchars($rank['name']); ?></p>
                            <span class="group-hover:text-primary">
                                <i class="fas fa-users mr-2"></i> <?= htmlspecialchars($rank['count']); ?> /100
                            </span>
                        </div>
                    </td>
                    <td class="px-3 py-2"><?= number_format(htmlspecialchars($rank['point'])); ?></td>
                </tr>
            <?php
                $i++;
            endforeach;
        else: ?>
            <tr>
                <td colspan="3">
                    <div class="flex items-center space-x-2 border-l-4 border-pink-500 bg-pink-50 p-4 rounded-md">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-pink-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <p class="text-pink-700 font-medium">Hiện tại chưa có Bang hội!!!</p>
                    </div>
                </td>
            </tr>
        <?php endif;
    }
    
    public function info() {
        header('Content-Type: application/json');
    
        // Lấy group_id từ GET hoặc POST
        $group_id = S_GET('id') ?? S_POST('id') ?? null;
    
        // Kiểm tra dữ liệu hợp lệ
        if (!$group_id || !is_numeric($group_id)) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Thiếu hoặc sai group_id'
            ]);
            exit;
        }
    
        // Lấy thông tin nhóm từ model (giả định có groupModel)
        $groups = $this->groupModel->ListsFields("*", "id = ?", [$group_id], 'id DESC', 1, 1);
        foreach($groups['data'] as $key => $group){
            $member     = $this->userGroupModel->ListsFields("*", "group_id = ?", [$group['id']], "role ASC", 1, $group['size']);
            $groups['data'][$key]['count'] = count($member['data']);
        }
    
        if (empty($groups['data'])) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Không tìm thấy nhóm'
            ]);
            exit;
        }
    
        $group = $groups['data'][0];
    
        // Chuẩn bị dữ liệu trả về
        echo json_encode([
            'status' => 'success',
            'group' => [
                'id' => $group['id'],
                'name' => $group['name'],
                'member_count' => $group['count'] ?? 0,
                'description' => $group['description'] ?? '',
                'contribute' => $group['point'] ?? 0,
                'created_at' => date('d/m/Y', strtotime($group['created_at'])) ?? '',
                'avatar_url' => '/public/uploads/group/' . $group['avatar']
            ]
        ]);
    }
    
    public function join(){
        // Nếu muốn trả JSON về:
        header('Content-Type: application/json');
        
        // Kiểm tra method POST
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode([
                'status' => 'error',
                'message' => 'Phương thức không hợp lệ'
            ]);
            exit;
        }
        
        // Lấy dữ liệu từ form
        $user_id        = Session::get('user_id') ?? isset($_COOKIE['otakusic_novel']);
        $user           = Session::get('user');
        
        // Kiểm tra request
        $checkRequestExist     = $this->requestGroupModel->ListsFields("*", "user_id = ? AND status = ?", [$user_id, 'pending'], "id ASC", 1, 1);
       
        if(!empty($checkRequestExist['data'])){
            // Trả về kết quả thành công
            echo json_encode([
                'status' => 'error',
                'message' => 'Bạn đã gửi yêu cầu tham gia vào 1 Bang hội khác!!!',
            ]);
            exit;
        } else {
            // Kiểm tra user
            
            $members            = $this->userGroupModel->ListsFields("*", "group_id = ?", [S_POST('group_id')], "role ASC", 1, 100); 
            
            if(count($members['data']) >= 100){
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Bang hội này đã đạt giới hạn thành viên',
                ]);
                exit;
            } else {
                $checkUserExist     = $this->userGroupModel->ListsFields("*", "user_id = ?", [$user_id], "id ASC", 1, 1);
                if(empty($checkUserExist['data'])){
                    $this->requestGroupModel->insert([
                        'name'          => $user['fullname'],
                        'user_id'       => $user_id,
                        'group_id'      => S_POST('group_id'),
                        'status'        => 'pending',
                        'created_at'    => date('Y-m-d H:i:s'),
                    ]);
                    
                    // Trả về kết quả thành công
                    echo json_encode([
                        'status' => 'success',
                        'message' => 'Gửi yêu cầu thành công',
                    ]);
                    exit;
                } else {
                    echo json_encode([
                        'status' => 'error',
                        'message' => 'Bạn đã tham gia trong Bang hội khác!!!',
                    ]);
                    exit;
                }
            }
            
        }
    }
    
    public function leave(){
        // Nếu muốn trả JSON về:
        header('Content-Type: application/json');
        
        // Kiểm tra method POST
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode([
                'status' => 'error',
                'message' => 'Phương thức không hợp lệ'
            ]);
            exit;
        }
        
        // Lấy dữ liệu từ form
        $user_id        = Session::get('user_id') ?? isset($_COOKIE['otakusic_novel']);
        
        // Kiểm tra user hiện tịa trong group đang có role gì
        $userInGroup    = $this->userGroupModel->ListsFields("*", "user_id = ?", [$user_id], "id ASC", 1, 1);
        
        // Lấy danh sách các member trong group
        $members        = $this->userGroupModel->ListsFields("*", "user_id <> ? AND group_id = ?", [$user_id, $userInGroup['data'][0]['group_id']], "contribute DESC", 1, 10);

        if(count($members['data']) + 1 > 1){ // Nếu group có nhiều hơn 1 thành viên 
            if($userInGroup['data'][0]['role'] == 'host'){ // Nếu là host -> Chuyển bang chủ cho người có cống hiến cao nhất
                $this->userGroupModel->editPost('otakusic_user_group', $members['data'][0]['id'], ['role' => 'host']);
                $this->userGroupModel->deletePost('otakusic_user_group', $userInGroup['data'][0]['id']);
                echo json_encode([
                    'status' => 'success',
                    'message' => 'Rời khỏi bang thành công!!!',
                ]);
                exit;
            } else { // Nếu là member thường
                $this->userGroupModel->deletePost('otakusic_user_group', $userInGroup['data'][0]['id']);
                echo json_encode([
                    'status' => 'success',
                    'message' => 'Rời khỏi bang thành công!!!',
                ]);
                exit;
            }
            
        } else { // Nếu chỉ có chủ bang
            $this->groupModel->deletePost('otakusic_group', $userInGroup['data'][0]['group_id']);
            $this->userGroupModel->deletePost('otakusic_user_group', $userInGroup['data'][0]['id']);
            echo json_encode([
                'status' => 'success',
                'message' => 'Rời khỏi bang thành công!!!',
            ]);
            exit;
        }
    }
    
    public function action() {
        header('Content-Type: application/json');
    
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode([
                'status' => 'error',
                'message' => 'Phương thức không hợp lệ.'
            ]);
            return;
        }
    
        $id = $_POST['id'] ?? null;
        $userId = $_POST['user_id'] ?? null;
        $action = $_POST['action'] ?? null;
        $groupId = $_POST['group_id'] ?? null;
        
        
    
        if (!$userId || !$action || !$groupId) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Thiếu thông tin.'
            ]);
            return;
        }
    
        if (!in_array($action, ['approved', 'cancel'])) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Hành động không hợp lệ.'
            ]);
            return;
        }
    
        $members            = $this->userGroupModel->ListsFields("*", "group_id = ?", [$groupId], "role ASC", 1, 100); 
            
        $status = $action === 'approved' ? 'approved' : 'cancelled';
        if(count($members['data']) >= 100 && $status == 'approved'){
            echo json_encode([
                'status' => 'error',
                'message' => 'Bang hội của bạn đã đạt giới hạn thành viên',
            ]);
            exit;
        } else {
            // Giả sử bạn dùng model để cập nhật trạng thái:
            $result = $this->requestGroupModel->editPost('otakusic_group_requests', $id, ['status' => $status]);
            
            if($status == 'approved'){
                $user       = $this->usersModel->getUserById($userId);
                $this->userGroupModel->insert([
                    'user_id'       => $userId,
                    'group_id'      => $groupId,
                    'role'          => 'member',
                    'contribute'    => 0,
                ]);
            }
        
            if ($result) {
                echo json_encode([
                    'status' => 'success',
                    'message' => $status === 'approved' ? 'Yêu cầu đã được chấp nhận.' : 'Yêu cầu đã bị từ chối.'
                ]);
            } else {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Không thể cập nhật trạng thái yêu cầu.'
                ]);
            }
        }
        
    }


}