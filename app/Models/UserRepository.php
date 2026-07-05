<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class UserRepository
{
    private $db;
    private $table = "users";


    public function __construct()
    {
        $database = new Database();
        $this->db = $database->connect();
    }

    // READ All: Lấy danh sách tất cả User
    public function getAll()
    {
        $stmt = $this->db->query("SELECT * FROM " . $this->table);
        return $stmt->fetchAll();
    }

    // READ: Tìm 1 User theo id truyền vào
    public function find($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM " . $this->table . " WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $data = $stmt->fetch();
        return $data ? new User($data) : null;
    }

    // CREATE: Lưu 1 Record User và Database và trả về kết quả thực thi
    public function create($data)
    {
        $sql = "INSERT INTO " . $this->table . " (full_name, user_name, email, password) VALUES (:full_name, :user_name, :email, :password)";
        $stmt = $this->db->prepare($sql);
        
        return $stmt->execute([
            'full_name' => $data['full_name'],
            'user_name' => $data['user_name'],
            'email' => $data['email'],
            'password' => $data['password']
        ]);
    }

    // UPDATE: Cập nhật dữ liệu User theo id và trả về kết quả thực thi
    public function update($id, $data)
    {
        $sql = "UPDATE " . $this->table . " SET full_name = :full_name, user_name = :user_name, email = :email, password = :password WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'id' => $id,
            'full_name' => $data['full_name'],
            'user_name' => $data['user_name'],
            'email' => $data['email'],
            'password' => $data['password']
        ]);
    }

    // DELETE: Xóa 1 User theo id
    public function delete($id)
    {
        $sql = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }
}
