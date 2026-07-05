<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\UserRepository;

class UserController extends Controller
{
    private $userRepo;

    public function __construct()
    {
        $this->userRepo = new UserRepository();
    }

    public function index()
    {
        $users = $this->userRepo->getAll();
        $this->renderView('user/index', ['users' => $users]);
    }

    public function create()
    {
        $this->renderView('user/create', []);
    }

    public function createAccount()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $full_name = trim($_POST['full_name'] ?? '');
            $user_name = trim($_POST['user_name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = trim($_POST['password'] ?? '');
            $confirm_password = trim($_POST['confirm_password'] ?? '');

            if (empty($full_name) || empty($user_name) || empty($email) || empty($password) || empty($confirm_password)) {
                die("All fields are required!");
            }

            if ($password !== $confirm_password) {
                die("Passwords do not match!");
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                die("Invalid email format!");
            }

            $data = [
                'full_name' => $full_name,
                'user_name' => $user_name,
                'email' => $email,
                'password' => password_hash($password, PASSWORD_DEFAULT)
            ];

            $result = $this->userRepo->create($data);

            if ($result) {
                header('Location: ' . BASE_URL . '/user/index');
                exit();
            } else {
                echo "Error saving user.";
            }
        } else {
            die("Method not supported.");
        }
    }

    public function edit($id)
    {
        $user = $this->userRepo->find($id);
        if (!$user) {
            die("User not found.");
        }
        $this->renderView('user/edit', ['user' => $user]);
    }

    public function update($id)
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $user = $this->userRepo->find($id);
            if (!$user) {
                die("User not found.");
            }

            $full_name = trim($_POST['full_name'] ?? '');
            $user_name = trim($_POST['user_name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = trim($_POST['password'] ?? '');

            if (empty($full_name) || empty($user_name) || empty($email)) {
                die("Name, username and email are required!");
            }

            $data = [
                'full_name' => $full_name,
                'user_name' => $user_name,
                'email' => $email,
                'password' => !empty($password) ? password_hash($password, PASSWORD_DEFAULT) : $user->password
            ];

            $result = $this->userRepo->update($id, $data);

            if ($result) {
                header('Location: ' . BASE_URL . '/user/index');
                exit();
            } else {
                echo "Error updating user.";
            }
        } else {
            die("Method not allowed.");
        }
    }

    public function delete($id)
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $user = $this->userRepo->find($id);
            if (!$user) {
                die("User not found.");
            }

            $result = $this->userRepo->delete($id);

            if ($result) {
                header('Location: ' . BASE_URL . '/user/index');
                exit();
            } else {
                echo "Error deleting user.";
            }
        } else {
            die("Method not allowed.");
        }
    }
}
