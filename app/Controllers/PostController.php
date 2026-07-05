<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\PostRepository;
use App\Models\ModuleRepository;
use App\Models\UserRepository;

class PostController extends Controller
{
    private $postRepo;
    private $moduleRepo;
    private $userRepo;

    public function __construct()
    {
        $this->postRepo = new PostRepository();
        $this->moduleRepo = new ModuleRepository();
        $this->userRepo = new UserRepository();
    }

    // Hiển thị danh sách bài đăng
    public function index()
    {
        $posts = $this->postRepo->getAllWithDetails();
        $this->renderView('post/index', ['posts' => $posts]);
    }

    // Hiển thị form tạo bài đăng mới
    public function create()
    {
        $modules = $this->moduleRepo->getAll();
        $users = $this->userRepo->getAll();
        $this->renderView('post/create', [
            'modules' => $modules,
            'users' => $users
        ]);
    }

    // Xử lý lưu bài đăng mới
    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = trim($_POST['title'] ?? '');
            $content = trim($_POST['content'] ?? '');
            $user_id = filter_input(INPUT_POST, 'user_id', FILTER_VALIDATE_INT);
            $module_id = filter_input(INPUT_POST, 'module_id', FILTER_VALIDATE_INT);

            if (empty($title) || empty($content) || empty($user_id) || empty($module_id)) {
                die("All fields are required!");
            }

            // Xử lý upload ảnh
            $image_path = null;
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = ROOT_PATH . '/public/uploads/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }

                $fileExt = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                $fileName = time() . '_' . uniqid() . '.' . $fileExt;
                $targetPath = $uploadDir . $fileName;

                if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
                    $image_path = 'uploads/' . $fileName;
                }
            }

            $data = [
                'title' => $title,
                'content' => $content,
                'image_path' => $image_path,
                'user_id' => $user_id,
                'module_id' => $module_id
            ];

            $result = $this->postRepo->create($data);

            if ($result) {
                header('Location: ' . BASE_URL . '/post/index');
                exit();
            } else {
                echo "Error saving post.";
            }
        } else {
            die("Method not allowed.");
        }
    }

    // Xem chi tiết bài đăng
    public function detail($id)
    {
        $post = $this->postRepo->find($id);
        if (!$post) {
            die("Post not found.");
        }
        $author = $post->user();
        $module = $post->module();
        $this->renderView('post/detail', [
            'post' => $post,
            'author' => $author,
            'module' => $module
        ]);
    }

    // Hiển thị form chỉnh sửa bài đăng
    public function edit($id)
    {
        $post = $this->postRepo->find($id);
        if (!$post) {
            die("Post not found.");
        }
        $modules = $this->moduleRepo->getAll();
        $users = $this->userRepo->getAll();
        $this->renderView('post/edit', [
            'post' => $post,
            'modules' => $modules,
            'users' => $users
        ]);
    }

    // Xử lý cập nhật bài đăng
    public function update($id)
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $post = $this->postRepo->find($id);
            if (!$post) {
                die("Post not found.");
            }

            $title = trim($_POST['title'] ?? '');
            $content = trim($_POST['content'] ?? '');
            $user_id = filter_input(INPUT_POST, 'user_id', FILTER_VALIDATE_INT);
            $module_id = filter_input(INPUT_POST, 'module_id', FILTER_VALIDATE_INT);

            if (empty($title) || empty($content) || empty($user_id) || empty($module_id)) {
                die("All fields are required!");
            }

            $data = [
                'title' => $title,
                'content' => $content,
                'user_id' => $user_id,
                'module_id' => $module_id
            ];

            // Xử lý upload ảnh mới nếu có
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = ROOT_PATH . '/public/uploads/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }

                $fileExt = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                $fileName = time() . '_' . uniqid() . '.' . $fileExt;
                $targetPath = $uploadDir . $fileName;

                if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
                    // Xóa ảnh cũ nếu có
                    if ($post->image_path) {
                        $oldFile = ROOT_PATH . '/public/' . $post->image_path;
                        if (file_exists($oldFile)) {
                            unlink($oldFile);
                        }
                    }
                    $data['image_path'] = 'uploads/' . $fileName;
                }
            }

            $result = $this->postRepo->update($id, $data);

            if ($result) {
                header('Location: ' . BASE_URL . '/post/detail/' . $id);
                exit();
            } else {
                echo "Error updating post.";
            }
        } else {
            die("Method not allowed.");
        }
    }

    // Xóa bài đăng
    public function delete($id)
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $post = $this->postRepo->find($id);
            if (!$post) {
                die("Post not found.");
            }

            // Xóa ảnh nếu có
            if ($post->image_path) {
                $file = ROOT_PATH . '/public/' . $post->image_path;
                if (file_exists($file)) {
                    unlink($file);
                }
            }

            $result = $this->postRepo->delete($id);

            if ($result) {
                header('Location: ' . BASE_URL . '/post/index');
                exit();
            } else {
                echo "Error deleting post.";
            }
        } else {
            die("Method not allowed.");
        }
    }
}

