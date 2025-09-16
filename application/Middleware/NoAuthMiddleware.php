<?php
namespace App\Middleware;

class NoAuthMiddleware {

    /**
     * Xử lý middleware
     * 
     * @param mixed $request Thông tin request
     * @param callable $next Middleware tiếp theo
     * @return mixed
     */
    public function handle($request, $next) {
        load_helpers(['frontend']);
        // Giả sử sử dụng session để kiểm tra người dùng đã đăng nhập
        $isLogin = false;
        // Giả sử sử dụng session để kiểm tra người dùng đã đăng nhập
       
        if (\System\Libraries\Session::has('user_id') || isset($_COOKIE['otakusic_novel'])) {
            $isLogin = true;
        }
        
        if ($isLogin){
            // Nếu chưa đăng nhập, chuyển hướng đến trang đăng nhập
            redirect(user_url('profile'));
        }
        // Gọi middleware tiếp theo
        // Gọi middleware tiếp theo
        return $next($request);
    }
}