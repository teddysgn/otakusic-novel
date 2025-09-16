<?php
namespace App\Controllers\Frontend;

use System\Core\BaseController;
use App\Models\UsersModel;
use App\Models\PostsModel;
use System\Libraries\Security;
use System\Libraries\Session;
use System\Libraries\Render;
use App\Libraries\Fastmail;
use System\Libraries\Validate;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;


class AuthController extends BaseController
{

    protected $usersModel;
    protected $assets;
    protected $mailer;
    protected $taskModel;
    protected $userTaskModel;
    protected $levelModel;

    public function __construct()
    {
        load_helpers(['frontend']);
        $this->usersModel = new UsersModel();
        $this->levelModel = new PostsModel('level');
    }

    public function login()
    {
        Render::asset('css', 'swiper-bundle.min.css', ['area' => 'frontend', 'location' => 'head']);
        Render::asset('css', 'style.css', ['area' => 'frontend', 'location' => 'head']);
        Render::asset('js', 'jfast.1.1.4.js', ['area' => 'frontend', 'location' => 'footer']);
        Render::asset('js', 'main.js', ['area' => 'frontend', 'location' => 'footer']);
        Render::asset('js', 'swiper-bundle.min.js', ['area' => 'frontend', 'location' => 'header']);
       
        if (HAS_POST('username')) {
            $csrf_token = S_POST('csrf_token') ?? '';
            if (!Session::csrf_verify($csrf_token)){
                Session::flash('error', 'Phiên làm việc của bạn đã hết hạn. Vui lòng tải lại trang và thử lại.' );
                redirect(base_url('login'));
            }
            $input = [
                'username'  =>  S_POST('username') ?? '',
                'password'  =>  S_POST('password') ?? '',
            ];

            $rules = [
                'username' => [
                    'rules' => [Validate::length(6, 30)],
                    'messages' => ['Đây là trường bắt buộc']
                ],
                'password' => [
                    'rules' => [Validate::length(6, null)],
                    'messages' => ['Đây là trường bắt buộc']
                ]
            ];
            $validator = new Validate();
            if (!$validator->check($input, $rules)) {
                $errors = $validator->getErrors();
                $this->data('errors', $errors);
                Session::flash('error', 'Có lỗi xảy ra!!!' );
            } else {
                return $this->_login($input);
            }
        }
        
        
        $this->data('input', $input ?? []);
        $this->data('csrf_token', Session::csrf_token(600));
        $this->data('title', 'Đăng nhập | Otakusic');
        $result = Render::html('Frontend/Auth/login', $this->data);
        echo $result;
    }
    
    private function _login($input)
    {
        $usersModel = new UsersModel();
        $user = $usersModel->getUserByUsername($input['username']);
        
        if ($user && $user['password'] == md5($input['password'])) {
            if ($user['status'] !== 'active') {
                Session::flash('error', 'Tài khoản đã bị vô hiệu hóa');
                redirect(base_url('login'));
                exit();
            }
            // Set thông tin đăng nhập vào session
            setcookie('otakusic_novel', $user['id'], time() + 3600*24*3600, '/');
            Session::set('user_id', $user['id']);
            
            Session::set('user', $user);
            // Tái tạo session ID để tránh session fixation
            Session::regenerate();
            Session::flash('success', 'Đăng nhập thành công!!!');
            
            $this->taskModel                = new PostsModel('tasks');
            $this->userTaskModel            = new PostsModel('user_tasks');
            
            $user = $usersModel->getUserById($user['id']);
            $tasks = $this->taskModel->ListsFields("*", 'action_type = ?', ['login'], 'id DESC', 1, 20);
            
            foreach ($tasks['data'] as $task) {
                $taskId         = $task['id'];
                $goal           = (int)$task['goal'];
                $actionType     = $task['action_type'];
                $xpReward       = (int)$task['xp_reward'];
                $silverReward   = (int)$task['silver_reward'];
                $type           = $task['type'];
                $created        = $task['created_at'];
            
                $userTask   = $this->userTaskModel->ListsFields("*", 'user_id = ? AND task_id = ?', [$user['id'], $taskId], 'id DESC', 1, 1)['data'][0] ?? null;
           
                if (!$userTask) {
                    if ($type === 'day') {
                        $this->userTaskModel->insert([
                            'user_id'       => $user['id'],
                            'task_id'       => $taskId,
                            'count_goal'    => 1,
                            'completed'     => 1,
                            'completed_at'  => date('Y-m-d H:i:s'),
                            'type'          => $type
                        ]);
                    } else if ($type === 'week') {
                        $this->userTaskModel->insert([
                            'user_id'       => $user['id'],
                            'task_id'       => $taskId,
                            'count_goal'    => 1,
                            'completed'     => 0,
                            'completed_at'  => date('Y-m-d H:i:s'),
                            'type'          => $type
                        ]);
                    }
                } else {
                    if ((int)$userTask['completed']) {
                        continue; // đã hoàn thành → bỏ qua
                    }
    
            
                    if ($type === 'week' && !(date('Y-m-d', strtotime($userTask['created_at'])) == date('Y-m-d'))) {
                        $countGoal = (int)$userTask['count_goal'];
                        if ($countGoal < $goal) {
                            $countGoal++;
                            $completed = ($countGoal >= $goal) ? 1 : 0;
            
                            $updateData = [
                                'count_goal' => $countGoal,
                                'completed' => $completed,
                                'created_at' => date('Y-m-d H:i:s'),
                            ];
                            if ($completed) {
                                $updateData['completed_at'] = date('Y-m-d H:i:s');
                            }
            
                            $this->userTaskModel->editPost('otakusic_user_tasks', $userTask['id'], $updateData);
            
                            if ($completed) {
                                $this->usersModel->updateUser($user['id'], ['experience' => $user['experience'] + $xpReward, 'silver' => $user['silver'] + $silverReward]);
                            }
                        }
                    }
                }
            }
            
            // Nhiệm vụ đạt mức level
            $tasksLevel = $this->taskModel->ListsFields("*", 'status = ? AND level_required > ?', ['active', 0], 'id DESC', 1, 50);
            
            $user = $this->usersModel->getUserById($user['id']);
            $userLevel = $this->levelModel->ListsFields('*', "experience_required <= ?", [$user['experience']], 'experience_required DESC', 1, 1);
            
            foreach ($tasksLevel['data'] as $task) {
                $checkUserTaskLevelExist = $this->userTaskModel->ListsFields("*", 'user_id = ? AND task_id = ?', [$user['id'], $task['id']], 'id DESC', 1, 1);
                $userTask = $checkUserTaskLevelExist['data'][0] ?? null;
                
                $level = (empty((int)$userLevel['data'])) ? 0 : (int)$userLevel['data'][0]['level'];
            
                if (!$userTask) {
                    if ($level >= $task['level_required']) {
                        $countGoal = 1;
                        $completed = 1;
                        $completedAt = date('Y-m-d H:i:s');
            
                        $data = [
                            'user_id'       => $user['id'],
                            'task_id'       => $task['id'],
                            'count_goal'    => $countGoal,
                            'completed'     => $completed,
                            'completed_at'  => $completedAt,
                            'type'          => $task['type']
                        ];
            
                        $this->userTaskModel->insert($data);
            
                        // Cập nhật user xp & silver
                        $this->usersModel->updateUser($user['id'], [
                            'experience' => $user['experience'] + $task['xp_reward'],
                            'silver'     => $user['silver'] + $task['silver_reward']
                        ]);
                    }
                }
            }

            redirect(user_url('profile'));
            
            // redirect(auth_url('/userinfo/'. $user['id']));
        } else {
            // echo 'Dang nhap that bai';

            Session::flash('error', 'Tài khoản không tồn tại');
            redirect(base_url('login'));
        }
    }
    
    public function register()
    {
        Render::asset('css', 'swiper-bundle.min.css', ['area' => 'frontend', 'location' => 'head']);
        Render::asset('css', 'style.css', ['area' => 'frontend', 'location' => 'head']);
        Render::asset('js', 'jfast.1.1.4.js', ['area' => 'frontend', 'location' => 'footer']);
        Render::asset('js', 'main.js', ['area' => 'frontend', 'location' => 'footer']);
        Render::asset('js', 'swiper-bundle.min.js', ['area' => 'frontend', 'location' => 'header']);
       
        if (HAS_POST('csrf_token')) {
            $csrf_token = S_POST('csrf_token') ?? '';
            if (!Session::csrf_verify($csrf_token)){
                Session::flash('error', 'Phiên làm việc của bạn đã hết hạn. Vui lòng tải lại trang và thử lại.' );
                redirect(base_url('register'));
            }
            $input = [
                'username'  =>  S_POST('username') ?? '',
                'email'     =>  S_POST('email') ?? '',
                'password'  =>  S_POST('password') ?? '',
                'confirm'   =>  S_POST('confirm') ?? '',
                'gender'    =>  S_POST('gender') ?? '',
                'fullname'  =>  S_POST('fullname') ?? S_POST('username'),
            ];
            
            
            $userKey = S_POST('user_key') ?? '';

            $rules = [
                'username' => [
                    'rules' => [
                        Validate::length(6, 30),
                    ],
                    'messages' => [
                        'Độ dài tên đăng nhập yêu cầu từ 6 đến 30 ký tự.'
                    ]
                ],
                'password' => [
                    'rules' => [Validate::length(6, 20)],
                    'messages' => ['Độ dài mật khẩu yêu cầu từ 8 đến 20 ký tự.']
                ],
                'confirm' => [
                    'rules' => [
                        Validate::equals($input['password']),
                    ],
                    'messages' => ['Mật khẩu xác nhận không khớp với mật khẩu.']
                ]
            ];
            
            $validator = new Validate();
            if (!$validator->check($input, $rules)) {
                $errors = $validator->getErrors();
                $this->data('errors', $errors);
                Session::flash('error', 'Có lỗi xảy ra!!!' );
            } else {
                $errors = [];
                $usersModel = new UsersModel();
                if ($usersModel->getUserByUsername($input['username'])) {
                    $errors['username'] = ['Tên đăng nhập đã tồn tại trong hệ thống.'];
                    $isExists = true;
                }
                
                if ($usersModel->getUserByEmail($input['email'])) {
                    $errors['email'] = ['Email đã tồn tại trong hệ thống.'];
                    $isExists = true;
                }
                
                if(!empty($user_key)){
                    if (!$usersModel->getUserByUserkey($userKey)) {
                        $errors['user_key'] = ['Mẫ giới thiệu không tồn tại trong hệ thống.'];
                    }
                }
                
                if (!isset($isExists) && empty($errors)) {
                    $input['username']      = $input['username'];
                    $input['email']         = $input['email'];
                    $input['password']      = md5($input['password']);
                    $input['role']          = 'user';
                    $input['vip']           = 0;
                    $input['status']        = 'inactive';
                    $input['created_at']    = date('Y-m-d H:i:s');
                    $input['created_by']    = $input['fullname'] ?? $input['username'];
                    $input['birthdate']     = $input['birthdate'] ?? date('Y-m-d H:i:s');
                    $input['phone']         = $input['phone'] ?? '0';
                    $input['fullname']      = $input['fullname'] ?? S_POST('username');
                    $input['reference_key'] = $userKey;
                    $input['user_key']      = $this->generateUniqueUserKey($input['username']);
                    return $this->_register($input, $userKey);
                } else {
                    $this->data('errors', $errors);
                }
            }
        }
        
        $this->data('input', $input ?? []);
        $this->data('csrf_token', Session::csrf_token(600));
        $this->data('title', 'Đăng ký | Otakusic');
        $result = Render::html('Frontend/Auth/register', $this->data);
        echo $result;
    }
    
    private function _register($input, $userKey)
    {
        $activationCode = strtoupper(random_string(6)); // Tạo mã gồm 6 ký tự
        $input['activation_code'] = $activationCode;
        
        $usersModel = new UsersModel();
        $user_id = $usersModel->addUser($input);
        
        if ($user_id) {
            $mail = new PHPMailer(true);

            try {
                // Server settings
                $mail->isSMTP();
                $mail->Host       = 'smtp.gmail.com';
                $mail->SMTPAuth   = true;
                $mail->Username   = 'hoangvu.pcx@gmail.com';  // Gmail của bạn
                $mail->Password   = 'kkke fhxt xflj ubju'; // Mật khẩu ứng dụng
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; 
                $mail->Port       = 587;
                
                $mail->CharSet = "UTF-8";        // Đặt bộ mã UTF-8
                $mail->Encoding = "base64";      // Mã hóa nội dung để tránh lỗi ký tự
            
                // Người gửi
                $mail->setFrom('hoangvu.pcx@gmail.com', 'Otakusic');
                // Người nhận
                $mail->addAddress($input['email'], $input['username']);
            
                // Nội dung
                $mail->isHTML(true);
                $mail->Subject = 'Kích hoạt tài khoản';
                $mail->Body    = '<b>Xin chào '.$input['username'].'!</b> Mã kích hoạt tài khoản của bạn là: ' . $activationCode;
            
                $mail->send();
                
                
            } catch (Exception $e) {
                echo "Không gửi được. Lỗi: {$mail->ErrorInfo}";
            }
            
            $this->data('csrf_token', Session::csrf_token(600));
            $this->data('user_id', $user_id);
            $this->data('user_key', $userKey);

            echo $result = Render::html('Frontend/Auth/activation', $this->data);
            // redirect(base_url('login'));
        } else {
            Session::flash('error', 'Có lỗi xảy ra!!!');
            redirect(base_url('register'));
        }
    }
    
    public function logout()
    {
        // Xóa session và cookie
        Session::destroy();
        setcookie('otakusic_novel', '', time() - 3600*24*3600, '/');
        redirect(base_url('login'));
    } 
    
    private function generateUniqueUserKey(string $username): string {
        $secret = 'otakusic';
        $attempt = 0;
    
        do {
            $input = $attempt === 0 ? $username : $username . $attempt;
            $hash = hash_hmac('sha256', $input, $secret, true);
            $base62 = $this->base62_encode(substr($hash, 0, 6));
            $userKey = substr($base62, 0, 10);
            $attempt++;
        } while ($this->userKeyExists($userKey)); // Kiểm tra trùng DB
    
        return $userKey;
    }
    
    private function userKeyExists(string $userKey): bool {
        $user = $this->usersModel->getUserByUserkey($userKey);
        return !empty($user);
    }
    
    private function base62_encode($data) {
        $chars = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz';
        $value = unpack('H*', $data)[1];
        $decimal = gmp_init($value, 16);
        $result = '';
        while (gmp_cmp($decimal, 0) > 0) {
            list($decimal, $rem) = [gmp_div_q($decimal, 62), gmp_mod($decimal, 62)];
            $result .= $chars[gmp_intval($rem)];
        }
        return strrev($result);
    }
    
    public function forgotForm()
    {
        echo $result = Render::html('Frontend/Auth/forgot_form');
    }
    
    public function forgotSend()
    {
        $username = $_POST['email'];
        // Lấy thông tin người dùng từ ID
        $user = $this->usersModel->getUserByUsername($username);
        
        if(!$user){
            $user = $this->usersModel->getUserByEmail($username);
        }
        
        if (!$user) {   
            Session::flash('error', 'Tài khoản không tồn tại');
            redirect(base_url('forgot-password'));
            return;
        }
        
        if (empty($user['email'])) {   
            Session::flash('error', 'Tài khoản của bạn không tồn tại email');
            redirect(base_url('forgot-password'));
            return;
        }
        
        if ($user['status'] == 'inactive' && $user['first_login'] == 1){
            Session::flash('error', 'Tài khoản của bạn đã bị vô hiệu hóa');
            redirect(base_url('forgot-password'));
            return;
        } else {
            Session::flash('success', 'Tài khoản của bạn chưa được kích hoạt');
            $this->_activation_resend($user['id'], $user);
            return;
        }

        // Gửi email mã kích hoạt mới
        $mail = new PHPMailer(true);
        $newPass = strtoupper(random_string(6)); // Tạo mã gồm 6 ký 

        try {
            // Server settings
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'hoangvu.pcx@gmail.com';  // Gmail của bạn
            $mail->Password   = 'kkke fhxt xflj ubju'; // Mật khẩu ứng dụng
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; 
            $mail->Port       = 587;
            
            $mail->CharSet = "UTF-8";        // Đặt bộ mã UTF-8
            $mail->Encoding = "base64";      // Mã hóa nội dung để tránh lỗi ký tự
        
            // Người gửi
            $mail->setFrom('hoangvu.pcx@gmail.com', 'Otakusic');
            // Người nhận
            $mail->addAddress($user['email'], $user['username']);
        
            // Nội dung
            $mail->isHTML(true);
            $mail->Subject = 'Cấp lại mật khẩu';
            $mail->Body    = '<b>Xin chào '.$user['username'].'!</b> Mật khẩu mới của bạn là: ' . $newPass;
        
            $mail->send();
            
            $this->usersModel->updateUser($user['id'], [
                'password' => md5($newPass),
                'updated_at' => date('Y-m-d H:i:s')
            ]);
        } catch (Exception $e) {
            echo "Không gửi được. Lỗi: {$mail->ErrorInfo}";
        }
        Session::flash('success', 'Đã gửi mật khẩu mới thành công!!!');
        redirect(base_url('login'));
    }
    
    public function activation($user_id = '')
    {
        // Lấy thông tin người dùng từ ID
        $user = $this->usersModel->getUserById($user_id);
        
        if (!$user) {   
            Session::flash('error', 'Tài khoản không tồn tại');
            redirect(base_url('login'));
            return;
        }
        
        
        if ($user['status'] != 'inactive'){
            Session::flash('success', 'Tài khoản đã được kích hoạt');
            redirect(base_url('login'));
            return;
        }

        // Nếu người dùng yêu cầu gửi lại mã
        if (HAS_POST('activation_resend')) {
            return $this->_activation_resend($user_id, $user);
        } else {
            $activationCode = S_POST('activation_code');
            $userKey = S_POST('user_key') ?? null;
            if ($activationCode == $user['activation_code']) {
                // Kích hoạt tài khoản
                $this->_activation($user_id, $userKey);
            } else {
                if (HAS_POST('activation_code')){
                    Session::flash('error', 'Mã kích hoạt không hợp lệ');
                }
                
                $this->_activation_form($user_id, $userKey);
            }
        }
    }

    private function _activation_form($user_id, $userKey)
    {
        
        $this->data('csrf_token', Session::csrf_token(600)); //token security login chi ton tai 10 phut.
        
        
        $this->data('title', 'Kích hoạt tài khoản');

        $this->data('user_id', $user_id);
        $this->data('user_key', $userKey);
        $result = Render::html('Frontend/Auth/activation', $this->data);
        echo $result;
    }

    private function _activation($user_id, $userKey)
    {
        $this->usersModel->updateUser($user_id, [
            'status' => 'active',
        ]);
        
        if(!empty($userKey) || $userKey){
            $user = $this->usersModel->getUserByUserkey($userKey);
            $this->usersModel->updateUser($user['id'], ['silver' => $user['silver'] + 100, 'experience' => $user['experience'] + 100]);
            
            $notificationModel = new PostsModel('notifications');
                
            $notificationModel->addPost('otakusic_notifications', [
                'type' => 'register',
                'user_id' => $user['id'],
                'message' => "Bạn nhận được 100 bạc từ mời bạn mới",
                'created_at' => date('Y-m-d H:i:s'),
                'is_read' => 0
            ]);
        }
    
        Session::flash('success', 'Kích hoạt tài khoản thành công');
        redirect(base_url('login'));
    }

    private function _activation_resend($user_id, $user)
    {
        // Tạo mã kích hoạt 6 ký tự cho người dùng nhập vào
        $activationCode = strtoupper(random_string(6)); // Tạo mã gồm 6 ký 
        
        $this->usersModel->updateUser($user_id, ['activation_code'=>$activationCode]);

        // Gửi email mã kích hoạt mới
        $mail = new PHPMailer(true);

        try {
            // Server settings
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'hoangvu.pcx@gmail.com';  // Gmail của bạn
            $mail->Password   = 'kkke fhxt xflj ubju'; // Mật khẩu ứng dụng
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; 
            $mail->Port       = 587;
            
            $mail->CharSet = "UTF-8";        // Đặt bộ mã UTF-8
            $mail->Encoding = "base64";      // Mã hóa nội dung để tránh lỗi ký tự
        
            // Người gửi
            $mail->setFrom('hoangvu.pcx@gmail.com', 'Otakusic');
            // Người nhận
            $mail->addAddress($user['email'], $user['username']);
        
            // Nội dung
            $mail->isHTML(true);
            $mail->Subject = 'Kích hoạt tài khoản';
            $mail->Body    = '<b>Xin chào '.$user['username'].'!</b> Mã kích hoạt tài khoản của bạn là: ' . $activationCode;
        
            $mail->send();
        } catch (Exception $e) {
            echo "Không gửi được. Lỗi: {$mail->ErrorInfo}";
        }
        Session::flash('success', 'Đã gửi lại mã kích hoạt thành công');

        redirect(base_url('activation/' . $user_id));
    }   

}

?>