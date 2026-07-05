<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\ModuleRepository;

class ModuleController extends Controller
{
    private $moduleRepo;

    public function __construct()
    {
        $this->moduleRepo = new ModuleRepository();
    }

    // Hiển thị danh sách module
    public function index()
    {
        $modules = $this->moduleRepo->getAll();
        $this->renderView('module/index', ['modules' => $modules]);
    }

    // Hiển thị form tạo module mới
    public function create()
    {
        $this->renderView('module/create', []);
    }

    // Xử lý lưu module mới
    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $module_code = trim($_POST['module_code'] ?? '');
            $module_name = trim($_POST['module_name'] ?? '');
            $description = trim($_POST['description'] ?? '');

            if (empty($module_code) || empty($module_name)) {
                die("Module code and name are required!");
            }

            $data = [
                'module_code' => strtoupper($module_code),
                'module_name' => $module_name,
                'description' => $description
            ];

            $result = $this->moduleRepo->create($data);

            if ($result) {
                header('Location: ' . BASE_URL . '/module/index');
                exit();
            } else {
                echo "Error saving module.";
            }
        } else {
            die("Method not allowed.");
        }
    }

    // Hiển thị form chỉnh sửa module
    public function edit($id)
    {
        $module = $this->moduleRepo->find($id);
        if (!$module) {
            die("Module not found.");
        }
        $this->renderView('module/edit', ['module' => $module]);
    }

    // Xử lý cập nhật module
    public function update($id)
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $module = $this->moduleRepo->find($id);
            if (!$module) {
                die("Module not found.");
            }

            $module_code = trim($_POST['module_code'] ?? '');
            $module_name = trim($_POST['module_name'] ?? '');
            $description = trim($_POST['description'] ?? '');

            if (empty($module_code) || empty($module_name)) {
                die("Module code and name are required!");
            }

            $data = [
                'module_code' => strtoupper($module_code),
                'module_name' => $module_name,
                'description' => $description
            ];

            $result = $this->moduleRepo->update($id, $data);

            if ($result) {
                header('Location: ' . BASE_URL . '/module/index');
                exit();
            } else {
                echo "Error updating module.";
            }
        } else {
            die("Method not allowed.");
        }
    }

    // Xóa module
    public function delete($id)
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $module = $this->moduleRepo->find($id);
            if (!$module) {
                die("Module not found.");
            }

            $result = $this->moduleRepo->delete($id);

            if ($result) {
                header('Location: ' . BASE_URL . '/module/index');
                exit();
            } else {
                echo "Error deleting module.";
            }
        } else {
            die("Method not allowed.");
        }
    }
}

