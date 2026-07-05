<?php

namespace App\Models;

use App\Core\Database;

class User
{
    private $db;
    private $table = "users";

    public $id;
    public $full_name;
    public $user_name;
    public $email;
    public $password;


    public function __construct($data = [])
    {
        // Khởi tạo kết nối database khi Model được tạo
        $database = new Database();
        $this->db = $database->connect();

        // Đổ dữ liệu vào thuộc tính nếu có
        $this->id = $data['id'] ?? null;
        $this->full_name = $data['full_name'] ?? null;
        $this->user_name = $data['user_name'] ?? null;
        $this->email = $data['email'] ?? null;
        $this->password = $data['password'] ?? null;
    }

    public function posts()
    {
        $query = "SELECT * FROM posts WHERE user_id = :user_id ORDER BY created_at DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute(['user_id' => $this->id]);

        return $stmt->fetchAll();
    }


    // // Hàm lấy toàn bộ danh sách người dùng
    // public function getAllUsers()
    // {
    //     $query = "SELECT id, full_name, email FROM " . $this->table . " ORDER BY id DESC";
    //     $stmt = $this->db->prepare($query);
    //     $stmt->execute();

    //     return $stmt->fetchAll(); // Trả về một mảng chứa danh sách user
    // }
}
