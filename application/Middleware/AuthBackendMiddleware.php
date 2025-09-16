<?php
namespace App\Middleware;
use App\Libraries\Fasttoken;
use App\Models\UsersModel;
class AuthBackendMiddleware {
    public function handle($request, $next) {
        load_helpers(['backend']);
        $isLogin = false;
        
        // Giả sử sử dụng session để kiểm tra người dùng đã đăng nhập
        if (\System\Libraries\Session::has('user_id') || isset($_COOKIE['otakusic_novel'])) {
            $isLogin = true;
        }
        
        
        if (!$isLogin){
            // Nếu chưa đăng nhập, chuyển hướng đến trang đăng nhập
            redirect(base_url('login'));
        }
        $usersModel = new UsersModel();
        $user =  $usersModel->getUserById(\System\Libraries\Session::get('user_id') ?? $_COOKIE['otakusic_novel']);
        
        if ($user['role'] == 'user'){
            redirect(base_url('permission'));
        }
        // Gọi middleware tiếp theo
        return $next($request);
    }
}