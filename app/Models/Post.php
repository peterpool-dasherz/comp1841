<?php

namespace App\Models;

use App\Core\Database;

class Post
{
    private $db;
    private $table = "posts";

    public $id;
    public $title;
    public $content;
    public $image_path;
    public $user_id;
    public $module_id;
    public $created_at;
    public $updated_at;


    public function __construct($data = [])
    {
        $database = new Database();
        $this->db = $database->connect();

        $this->id = $data['id'] ?? null;
        $this->title = $data['title'] ?? null;
        $this->content = $data['content'] ?? null;
        $this->image_path = $data['image_path'] ?? null;
        $this->user_id = $data['user_id'] ?? null;
        $this->module_id = $data['module_id'] ?? null;
        $this->created_at = $data['created_at'] ?? null;
        $this->updated_at = $data['updated_at'] ?? null;
    }

    public function user()
    {
        $query = "SELECT * FROM users WHERE id = :user_id";
        $stmt = $this->db->prepare($query);
        $stmt->execute(['user_id' => $this->user_id]);
        return $stmt->fetch();
    }

    public function module()
    {
        $query = "SELECT * FROM modules WHERE id = :module_id";
        $stmt = $this->db->prepare($query);
        $stmt->execute(['module_id' => $this->module_id]);
        return $stmt->fetch();
    }
}

