<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class PostRepository
{
    private $db;
    private $table = "posts";


    public function __construct()
    {
        $database = new Database();
        $this->db = $database->connect();
    }

    public function getAllWithDetails()
    {
        $sql = "SELECT p.*, u.full_name as author_name, u.user_name as author_username, m.module_name, m.module_code
                FROM " . $this->table . " p
                JOIN users u ON p.user_id = u.id
                JOIN modules m ON p.module_id = m.id
                ORDER BY p.created_at DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    public function find($id)
    {
        $sql = "SELECT p.*, u.full_name as author_name, u.user_name as author_username, m.module_name, m.module_code
                FROM " . $this->table . " p
                JOIN users u ON p.user_id = u.id
                JOIN modules m ON p.module_id = m.id
                WHERE p.id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        $data = $stmt->fetch();
        return $data ? new Post($data) : null;
    }

    public function getByModule($moduleId)
    {
        $sql = "SELECT p.*, u.full_name as author_name, u.user_name as author_username
                FROM " . $this->table . " p
                JOIN users u ON p.user_id = u.id
                WHERE p.module_id = :module_id
                ORDER BY p.created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['module_id' => $moduleId]);
        return $stmt->fetchAll();
    }

    public function getByUser($userId)
    {
        $sql = "SELECT p.*, m.module_name, m.module_code
                FROM " . $this->table . " p
                JOIN modules m ON p.module_id = m.id
                WHERE p.user_id = :user_id
                ORDER BY p.created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetchAll();
    }

    public function create($data)
    {
        $sql = "INSERT INTO " . $this->table . " (title, content, image_path, user_id, module_id) VALUES (:title, :content, :image_path, :user_id, :module_id)";
        $stmt = $this->db->prepare($sql);
        
        return $stmt->execute([
            'title' => $data['title'],
            'content' => $data['content'],
            'image_path' => $data['image_path'] ?? null,
            'user_id' => $data['user_id'],
            'module_id' => $data['module_id']
        ]);
    }

    public function update($id, $data)
    {
        if (isset($data['image_path'])) {
            $sql = "UPDATE " . $this->table . " SET title = :title, content = :content, image_path = :image_path, module_id = :module_id WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                'id' => $id,
                'title' => $data['title'],
                'content' => $data['content'],
                'image_path' => $data['image_path'],
                'module_id' => $data['module_id']
            ]);
        } else {
            $sql = "UPDATE " . $this->table . " SET title = :title, content = :content, module_id = :module_id WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                'id' => $id,
                'title' => $data['title'],
                'content' => $data['content'],
                'module_id' => $data['module_id']
            ]);
        }
    }

    public function delete($id)
    {
        $sql = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }
}
