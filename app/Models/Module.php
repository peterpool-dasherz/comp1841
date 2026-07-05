<?php

namespace App\Models;

use App\Core\Database;

class Module
{
    private $db;
    private $table = "modules";

    public $id;
    public $module_code;
    public $module_name;
    public $description;
    public $created_at;
    public $updated_at;


    public function __construct($data = [])
    {
        $database = new Database();
        $this->db = $database->connect();

        $this->id = $data['id'] ?? null;
        $this->module_code = $data['module_code'] ?? null;
        $this->module_name = $data['module_name'] ?? null;
        $this->description = $data['description'] ?? null;
        $this->created_at = $data['created_at'] ?? null;
        $this->updated_at = $data['updated_at'] ?? null;
    }

    public function posts()
    {
        $query = "SELECT * FROM posts WHERE module_id = :module_id ORDER BY created_at DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute(['module_id' => $this->id]);

        return $stmt->fetchAll();
    }
}

