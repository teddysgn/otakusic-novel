<?php
namespace App\Controllers\Api;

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
        // Đảm bảo đây là response JSON
        header('Content-Type: application/json');
        
        $username = trim(S_POST('username') ?? '');
        $password = trim(S_POST('password') ?? '');
        
        $errors = [];
        
        // Validate
        if (strlen($username) < 6 || strlen($username) > 30) {
            $errors['username'] = 'Username phải từ 6-30 ký tự';
        }
        if (strlen($password) < 6) {
            $errors['password'] = 'Password phải ít nhất 6 ký tự';
        }
        
        if (!empty($errors)) {
            echo json_encode(['success' => false, 'errors' => $errors]);
            exit;
        }
        
        // Check DB
        $usersModel = new UsersModel();
        $user = $usersModel->getUserByUsername($username);
        
        if ($user && $user['password'] == md5($password)) {
            if ($user['status'] !== 'active') {
                echo json_encode(['success' => false, 'errors' => [
                    'account' => 'Tài khoản đã bị vô hiệu hóa'
                ]]);
                exit;
                exit();
            }
            // Set thông tin đăng nhập vào session
            setcookie('otakusic_novel', $user['id'], time() + 3600*24*3600, '/');
            Session::set('user_id', $user['id']);
            
            Session::set('user', $user);
            // Tái tạo session ID để tránh session fixation
            Session::regenerate();
            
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
            
                $userTask       = $this->userTaskModel->ListsFields("*", 'user_id = ? AND task_id = ?', [$user['id'], $taskId], 'id DESC', 1, 1)['data'][0] ?? null;
        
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
            echo json_encode(['success' => true]);
            exit;

        } else {
            echo json_encode(['success' => false, 'errors' => [
                'username' => 'Tài khoản không tồn tại'
            ]]);
            exit;
            
        }
    }
    
    public function register()
    {
        header('Content-Type: application/json');
        $username   = trim(S_POST('username') ?? '');
        $email      = trim(S_POST('email') ?? '');
        $gender     = trim(S_POST('gender') ?? '');
        $password   = trim(S_POST('password') ?? '');
        $confirm    = trim(S_POST('confirm') ?? '');
        $user_key   = trim(S_POST('user_key') ?? '');
        
        $errors = [];
        
        if (strlen($username) < 6 || strlen($username) > 30) {
            $errors['username'] = 'Username phải từ 6-30 ký tự';
        }
        if (strlen($email) < 6 || strlen($email) > 30) {
            $errors['email'] = 'Username phải từ 6-30 ký tự';
        }
        if (strlen($password) < 6) {
            $errors['password'] = 'Password phải ít nhất 6 ký tự';
        }
        if ($password !== $confirm) {
            $errors['confirm'] = 'Password nhập lại không khớp';
        }
        
        // Check trùng username
        $usersModel = new UsersModel();
        if ($usersModel->getUserByUsername($username)) {
            $errors['username'] = ['Tên đăng nhập đã tồn tại trong hệ thống.'];
            $isExists = true;
        }
        
        if ($usersModel->getUserByEmail($email)) {
            $errors['email'] = ['Email đã tồn tại trong hệ thống.'];
            $isExists = true;
        }
        
        if(!empty($user_key)){
            if (!$usersModel->getUserByUserkey($user_key)) {
                $errors['user_key'] = ['Mẫ giới thiệu không tồn tại trong hệ thống.'];
            } 
        }
        
        
        if (!empty($errors)) {
            echo json_encode(['success' => false, 'errors' => $errors]);
            exit;
        } else {
            if (!isset($isExists) && empty($errors)) {
                $input['username']      = $username;
                $input['email']         = $email;
                $input['gender']        = $gender;
                $input['password']      = md5($password);
                $input['role']          = 'user';
                $input['vip']           = 0;
                $input['status']        = 'inactive';
                $input['created_at']    = date('Y-m-d H:i:s');
                $input['created_by']    = $username;
                $input['birthdate']     = date('Y-m-d H:i:s');
                $input['phone']         = '0';
                $input['fullname']      = $username;
                $input['reference_key'] = $user_key;
                $input['user_key']      = $this->generateUniqueUserKey($username);
                
                $activationCode = strtoupper(random_string(6)); // Tạo mã gồm 6 ký tự
                $input['activation_code'] = $activationCode;
                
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
                        echo json_encode([
                            'success' => false,
                            'message' => "Không gửi được email: {$mail->ErrorInfo}"
                        ]);
                        exit;
                    }
                    
                    
                    
                    echo json_encode(
                        [
                            'success'       => true,
                            'type'          => 'activation',
                            'csrf_token'    => Session::csrf_token(600),
                            'user_id'       => $user_id,
                            'user_key'      => $user_key
                        ]
                    );
                    exit;
                    
                    // redirect(base_url('login'));
                } else {
                    echo json_encode(['success' => false, 'message' => "Tài khoản không tồn tại",]);
                    exit;
                }
                
                
                
                
            }
        }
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

    public function activation($user_id = '')
    {
        header('Content-Type: application/json');
        $rawInput = file_get_contents("php://input");
        $data = json_decode($rawInput, true);
        
        // Bây giờ bạn có thể lấy:
        $activationCode = $data['activation_code'] ?? null;
        $user_key = $data['user_key'] ?? null;
        $user_id = $data['user_id'] ?? null;
        
        $user = $this->usersModel->getUserById($user_id);
        
        if (!$user) {
            echo json_encode([
                'success' => false,
                'message' => 'Tài khoản không tồn tại',
                'redirect' => base_url('login')
            ]);
            return;
        }
    
        if ($user['status'] != 'inactive'){
            echo json_encode([
                'success' => false,
                'message' => 'Tài khoản đã được kích hoạt',
                'redirect' => base_url('login')
            ]);
            return;
        }
    
        if (isset($data['activation_resend'])) {
            return $this->_activation_resend($user_id, $user);
        } else {
            if ($activationCode == $user['activation_code']) {
                $this->_activation($user_id, $user_key);
            } else {
                if (isset($data['activation_code'])) {
                    echo json_encode([
                        'success' => false,
                        'message' => 'Mã kích hoạt không hợp lệ',
                        'type' => 'activation_invalid'
                    ]);
                    return;
                }
                $this->_activation($user_id, $user_key);
            }
        }
    }
    
    private function _activation_form($user_id, $userKey)
    {
        echo json_encode([
            'success' => false,
            'type' => 'activation_form',
            'csrf_token' => Session::csrf_token(600),
            'user_id' => $user_id,
            'user_key' => $userKey,
            'message' => 'Vui lòng nhập mã kích hoạt'
        ]);
        exit;
    }
    
    private function _activation($user_id, $userKey)
    {
        $this->usersModel->updateUser($user_id, ['status' => 'active']);
        $user = $this->usersModel->getUserById($user_id);
        
        setcookie('otakusic_novel', $user_id, time() + 3600*24*3600, '/');
        Session::set('user_id', $user_id);
        Session::set('user', $user);
        
        if($userKey != null){
            $user = $this->usersModel->getUserByUserkey($userKey);
            $this->usersModel->updateUser($user['id'], ['silver' => $user['silver'] + 100, 'experience' => $user['experience'] + 100]);
            
            $notificationModel = new PostsModel('notifications');
        
            $notificationModel->addPost('otakusic_notifications', [
                'type' => 'register',
                'user_id' => $user['id'],
                'message' => "Bạn nhận được 100 bạc từ mời bạn mới",
                'is_read' => 0
            ]);
        }
    
        echo json_encode([
            'success' => true,
            'message' => 'Kích hoạt tài khoản thành công',
            'redirect' => base_url('login')
        ]);
        exit;
    }
    
    private function _activation_resend($user_id, $user)
    {
        $activationCode = strtoupper(random_string(6));
        $this->usersModel->updateUser($user_id, ['activation_code'=>$activationCode]);
    
        // Gửi email
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'hoangvu.pcx@gmail.com';
            $mail->Password   = 'kkke fhxt xflj ubju';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;
            $mail->CharSet    = "UTF-8";
            $mail->Encoding   = "base64";
    
            $mail->setFrom('hoangvu.pcx@gmail.com', 'Otakusic');
            $mail->addAddress($user['email'], $user['username']);
            $mail->isHTML(true);
            $mail->Subject = 'Kích hoạt tài khoản';
            $mail->Body    = '<b>Xin chào '.$user['username'].'!</b> Mã kích hoạt tài khoản của bạn là: ' . $activationCode;
    
            $mail->send();
        } catch (Exception $e) {
            echo json_encode([
                'success' => false,
                'message' => "Không gửi được email: {$mail->ErrorInfo}"
            ]);
            exit;
        }
    
        echo json_encode([
            'success' => true,
            'message' => 'Đã gửi lại mã kích hoạt thành công',
            'type' => 'activation_resend'
        ]);
        exit;
    }

}

?>