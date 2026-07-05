<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class ModuleRepository
{
    private $db;
    private $table = "modules";


    public function __construct()
    {
        $database = new Database();
        $this->db = $database->connect();
    }

    // READ All: Lấy danh sách tất cả Module
    public function getAll()
    {
        $stmt = $this->db->query("SELECT * FROM " . $this->table . " ORDER BY module_name ASC");
        return $stmt->fetchAll();
    }

    // READ: Tìm 1 Module theo id truyền vào
    public function find($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM " . $this->table . " WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $data = $stmt->fetch();
        return $data ? new Module($data) : null;
    }

    // CREATE: Lưu 1 Record Module vào Database
    public function create($data)
    {
        $sql = "INSERT INTO " . $this->table . " (module_code, module_name, description) VALUES (:module_code, :module_name, :description)";
        $stmt = $this->db->prepare($sql);
        
        return $stmt->execute([
            'module_code' => $data['module_code'],
            'module_name' => $data['module_name'],
            'description' => $data['description'] ?? null
        ]);
    }

    // UPDATE: Cập nhật dữ liệu Module theo id
    public function update($id, $data)
    {
        $sql = "UPDATE " . $this->table . " SET module_code = :module_code, module_name = :module_name, description = :description WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'id' => $id,
            'module_code' => $data['module_code'],
            'module_name' => $data['module_name'],
            'description' => $data['description'] ?? null
        ]);
    }

    // DELETE: Xóa 1 Module theo id
    public function delete($id)
    {
        $sql = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }
}

