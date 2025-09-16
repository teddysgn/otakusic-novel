<?php

namespace App\Controllers\Backend;

use System\Core\BaseController;
use System\Libraries\Render;
use System\Libraries\Session;
use App\Models\PostsModel;
use App\Models\UsersModel;


class AdminController extends BaseController
{
    protected $slug = 'manga';
    protected $cache;
    protected $mangaModel;
    protected $limit;

    public function __construct()
    {
        load_helpers(['backend']);
        $this->limit = option('default_limit') ?? 10;
        $this->mangaModel = new PostsModel('manga');
    }

    public function index($paged = 1)
    {
        $user = Session::get('user');
        
        if($user['role'] == 'author'){
            redirect(admin_url('manga'));
        } else {
            redirect(admin_url('dashboard'));
        }
    }
    
    public function account($paged = 1)
    {
        $this->addHead();
        
        if (HAS_POST('csrf_token')) {
            
            $csrf_token = S_POST('csrf_token') ?? '';
            if (!Session::csrf_verify($csrf_token)) {
                Session::flash('error', 'Có lỗi xảy ra!!!');
                redirect(auth_url('account'));
            }
            
            if(S_POST('type') == 'password'){
                $this->password($_POST);
            } else {
                $data = [
                    'fullname'          => S_POST('fullname'),
                    'username'          => S_POST('username'),
                    'email'             => S_POST('email'),
                    'birthday'          => S_POST('birthday'),
                    'phone'             => S_POST('phone'),
                    'address'           => S_POST('address'),
                    'password'          => S_POST('current_password'),
                ];
                $usersModel = new UsersModel();
                $id = Session::get('user_id');
                $user = $usersModel->getUserById($id);
                
                
                $mainModel = new EducationModel('fat_user');
                if(md5($data['password']) != $user['password']){
                    Session::flash('error', 'Mật khẩu không chính xác');
                    redirect(auth_url('account'));
                }
                
               
                
                // FILES
                if ($_FILES['avatar']["error"] == 0 && $_FILES['avatar']["name"] != '') {
                    $src = $_FILES['avatar']['tmp_name'];
                    $originalName = $_FILES['avatar']['name'];
                    $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
                    
                    if (!file_exists($this->folder_uploads)) {
                        mkdir($this->folder_uploads, 0777, true);
                    } 
                    
                    $newName = substr(bin2hex(random_bytes(10)), 0, 10) . '.webp';
                    
                    while (file_exists($this->folder_uploads . $newName)) {
                        $newName = substr(bin2hex(random_bytes(10)), 0, 10) . '.webp';
                    } 
                    
                    $destination =  $this->folder_uploads . $newName;
                    $data['avatar'] = $newName;
        
                    if ($ext !== 'webp') {
                        switch ($ext) {
                            case 'jpg':
                            case 'jpeg':
                                $img = imagecreatefromjpeg($src);
                                break;
                            case 'png':
                                $img = imagecreatefrompng($src);
                                imagepalettetotruecolor($img);
                                imagealphablending($img, true);
                                imagesavealpha($img, true);
                                break;
                            case 'gif':
                                $img = imagecreatefromgif($src);
                                break;
                        }
                        
                        imagewebp($img, $destination, 20);
                    } else {
                        copy($src, $destination);
                    }
                   
        
                    $hidden_picture = $this->folder_uploads . S_POST('hidden_picture');
                
                    if (file_exists($hidden_picture)) {
                        unlink($hidden_picture);
                    }
                } 
        
                if( $_FILES['avatar']["name"] == ''){
                    unset($data['avatar']);
                }
                
                $checkName = $mainModel->getPostSingleByQuery('fat_user', " WHERE (username = '{$data['username']}' OR email = '{$data['email']}') AND id <> $id");
                if(!empty($checkName)) {
                    Session::flash('error', 'Username hoặc Email đã tồn tại!!!');
                    redirect(auth_url('account'));
                }
                $data['modified'] = date('Y-m-d H:i:s');
                $data['modified_by'] = option('admin_user');
                $mainModel->editPost('fat_user', $id, $data);
                Session::flash('success', 'Cập nhật ' . $this->name . ' thành công!!!');
            }
        }
        
        $this->data('csrf_token', Session::csrf_token(600));
        $result = Render::html('Backend/admin/account', $this->data);
        echo $result;
    }
    
    private function password($input){
        $password = md5($input['current_password']);
        $id = Session::get('user_id');
            
        $mainModel = new EducationModel('fat_user');
        $checkUser = $mainModel->getPostSingleByQuery('fat_user', " WHERE id = {$id}  AND password = '{$password}'");
        
        if(empty($checkUser)){
            Session::flash('error', 'Mật khẩu hiện tại không đúng!!!');
            redirect(auth_url('account'));
        }
        
        if($input['password'] != $input['confirm_password']){
            Session::flash('error', 'Nhập lại mật khẩu không khớp!!!');
            redirect(auth_url('account'));
        }
        
        $data['modified'] = date('Y-m-d H:i:s');
        $data['modified_by'] = option('admin_user');
        $data['password'] = md5($input['password']);
        $mainModel->editPost('fat_user', $id, $data);
        Session::flash('success', 'Cập nhật mật khẩu thành công!!!');
    }
}
