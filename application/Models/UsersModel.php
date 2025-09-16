<?php

namespace App\Models;

use System\Core\BaseModel;

class UsersModel extends BaseModel
{

    protected $table = 'otakusic_user';

    // Các cột được phép thêm hoặc sửa
    protected $fillable = ['username', 'email', 'password', 'fullname', 'avatar', 'frame', 'phone', 'role', 'status', 'birthdate', 'vip', 'online', 'created_at', 'created_by', 'frame', 'silver', 'gold', 'level', 'last_online', 'experience', 'user_key', 'reference_key', 'read-count', 'gender', 'email', 'activation_code'];

    // Các cột không được phép sửa
    protected $guarded = ['id', 'updated_at'];

    /**
     * Định nghĩa cấu trúc bảng với schema builder
     * 
     * @return array Cấu trúc bảngP
     */
    public function _schema()
    {
        return [
            'id' => [
                'type' => 'int unsigned',
                'auto_increment' => true,
                'key' => 'primary',
                'null' => false
            ],
            'username' => [
                'type' => 'varchar(40)',
                'key' => 'unique',
                'null' => false
            ],
            'email' => [
                'type' => 'varchar(150)',
                'key' => 'unique',
                'null' => false
            ],
            'password' => [
                'type' => 'varchar(255)',
                'null' => false
            ],
            'fullname' => [
                'type' => 'varchar(150)',
                'null' => true,
                'default' => ''
            ],
            'avatar' => [
                'type' => 'varchar(255)',
                'null' => true,
                'default' => ''
            ],
            'phone' => [
                'type' => 'varchar(30)',
                'null' => true,
                'default' => ''
            ],
            'whatsapp' => [
                'type' => 'varchar(30)',
                'null' => true,
                'default' => ''
            ],
            'telegram' => [
                'type' => 'varchar(100)',
                'null' => true,
                'default' => ''
            ],
            'skype' => [
                'type' => 'varchar(100)',
                'null' => true,
                'default' => ''
            ],
            'role' => [
                'type' => 'enum(\'admin\', \'moderator\', \'author\', \'member\')',
                'null' => false
            ],
            'permissions' => [
                'type' => 'json',
                'null' => true
            ],
            'optional' => [
                'type' => 'json',
                'null' => true
            ],
            'status' => [
                'type' => 'enum(\'active\', \'inactive\', \'banned\')',
                'null' => true,
                'default' => 'active'
            ],
            'birthday' => [
                'type' => 'date',
                'null' => true,
            ],
            'gender' => [
                'type' => 'enum(\'male\', \'female\', \'other\')',
                'null' => true,
                'default' => 'male'
            ],
            'about_me' => [
                'type' => 'text',
            ],
            'location' => [
                'type' => 'POINT',
                'null' => true,
            ],
            'save' => [
                'type' => 'json',
                'null' => true,
            ],
            'display' => [
                'type' => 'boolean',
                'null' => false,
                'default' => 0
            ],
            'personal' => [
                'type' => 'json',
                'null' => true
            ],
            'online' => [
                'type' => 'boolean',
                'default' => '0'
            ],
            'created_at' => [
                'type' => 'datetime',
                'null' => true,
                'default' => 'CURRENT_TIMESTAMP'
            ],
            'updated_at' => [
                'type' => 'datetime',
                'null' => true,
                'default' => 'CURRENT_TIMESTAMP',
                'on_update' => 'CURRENT_TIMESTAMP'
            ]
        ];
    }

    /**
     * Lấy tất cả người dùng
     * 
     * @param string|null $where Điều kiện truy vấn (tùy chọn)
     * @param array $params Mảng giá trị tương ứng với chuỗi điều kiện
     * @param string|null $orderBy Sắp xếp theo cột (tùy chọn)
     * @param int|null $limit Giới hạn số lượng kết quả (tùy chọn)
     * @return array Danh sách người dùng
     */
    public function getUsers($where = '', $params = [], $orderBy = 'id DESC', $page = 1, $limit = null)
    {
        return $this->list($this->table, $where, $params, $orderBy, $page, $limit);
    }

    /**
     * Lấy tất cả người dùng theo phan trang
     * 
     * @param string|null $where Điều kiện truy vấn (tùy chọn)
     * @param array $params Mảng giá trị tương ứng với chuỗi điều kiện
     * @param string|null $orderBy Sắp xếp theo cột (tùy chọn)
     * @param int|null $limit Giới hạn số lượng kết quả (tùy chọn)
     * @return array Danh sách người dùng
     */
    public function getUsersPage($where = '', $params = [], $orderBy = 'id DESC', $page = 1, $limit = null)
    {
        return $this->listpaging($this->table, $where, $params, $orderBy, $page, $limit);
    }


    /**
     * Lấy tất cả người dùng theo phan trang có fields 
     * 
     * @param string|null $fields Các fields cần truy vấn (tùy chọn)
     * @param string|null $where Điều kiện truy vấn (tùy chọn)
     * @param array $params Mảng giá trị tương ứng với chuỗi điều kiện
     * @param string|null $orderBy Sắp xếp theo cột (tùy chọn)
     * @param int|null $limit Giới hạn số lượng kết quả (tùy chọn)
     * @return array Danh sách người dùng
     */
    public function getFieldUsersPage($fields = '', $where = '', $params = [], $orderBy = 'id DESC', $page = 1, $limit = null)
    {
        return $this->listfieldpaging($this->table, $fields, $where, $params, $orderBy, $page, $limit);
    }

    /**
     * Lấy thông tin người dùng theo ID
     * 
     * @param int $id ID người dùng
     * @return array|false Thông tin người dùng hoặc false nếu không tìm thấy
     */
    public function getUserById($id)
    {
        return $this->row($this->table, 'id = ?', [$id]);
    }

    /**
     * Lấy thông tin người dùng theo ID
     * 
     * @param int $id ID người dùng
     * @return array|false Thông tin người dùng hoặc false nếu không tìm thấy
     */
    public function getUserByIdField($fields, $id)
    {
        return $this->rowField($this->table, $fields, 'id = ?', [$id]);
    }


    public function getUserByUsername($username)
    {
        return $this->row($this->table, 'username = ?', [$username]);
    }
    
    public function getUserByUserkey($userkey)
    {
        return $this->row($this->table, 'user_key = ?', [$userkey]);
    }
    
    public function getUserByEmail($email)
    {
        return $this->row($this->table, 'email = ?', [$email]);
    }

    /**
     * Thêm người dùng mới
     * 
     * @param array $data Dữ liệu người dùng cần thêm
     * @return oleanol Thành công hoặc thất bại
     */
    public function addUser($data)
    {
        $data = $this->fill($data); // Lọc dữ liệu được phép thêm
        return $this->add($this->table, $data);
    }

    /**
     * Cập nhật thông tin người dùng
     * 
     * @param int $id ID người dùng cần cập nhật
     * @param array $data Dữ liệu cần cập nhật
     * @return int Số dòng bị ảnh hưởng
     */
    public function updateUser($id, $data)
    {
        return $this->set($this->table, $data, 'id = ?', [$id]);
    }

    /**
     * Xóa người dùng
     * 
     * @param int $id ID người dùng cần xóa
     * @return int Số dòng bị ảnh hưởng
     */
    public function deleteUser($id)
    {
        return $this->del($this->table, 'id = ?', [$id]);
    }

    /**
     * Tìm kiếm người dùng
     * 
     * @param $conditions trường chứa field và ký tự tìm kiếm 
     */
    public function searchUser($conditions = [])
    {
        $query = "SELECT * FROM " . $this->table;
        $params = [];

        if (!empty($conditions)) {
            $query .= " WHERE ";
            $whereClauses = [];

            foreach ($conditions as $field => $value) {
                $whereClauses[] = "$field LIKE ?";
                $params[] = '%' . $value . '%';
            }
            $query .= implode(' OR ', $whereClauses);
        }

        return $this->query($query, $params);
    }
}
