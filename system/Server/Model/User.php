<?php
namespace Src\Model;

class User
{
    public $fd;
    public $username;

    public function __construct($fd, $username)
    {
        $this->fd = $fd;
        $this->username = $username;
    }

    // Thêm các phương thức liên quan nếu cần
}
