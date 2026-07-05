<?php
// 1. Khởi động Session (Nếu ứng dụng của bạn cần dùng Session để đăng nhập, giỏ hàng...)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 2. Định nghĩa các hằng số đường dẫn gốc (Giúp require file chính xác, không sợ sai lệch thư mục)
define('ROOT_PATH', dirname(__DIR__)); // Trỏ ra thư mục gốc của dự án
$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost:8000';
define('PUBLIC_FOLDER', $scheme . '://' . $host); // Trỏ ra thư mục public
define('BASE_URL', $scheme . '://' . $host); // Trỏ ra thư mục public

// echo ROOT_PATH;
// echo "<pre>";
// print_r(ROOT_PATH);
// echo "</pre>";

// 3. Tự động nạp các Class thông qua Composer Autoload (PSR-4)
if (file_exists(ROOT_PATH . '/vendor/autoload.php')) {
    require_once ROOT_PATH . '/vendor/autoload.php';
} else {
    die('Hệ thống thiếu thư mục vendor/autoload.php. Hãy chạy lệnh "composer install".');
}

// 4. Bật chế độ hiển thị lỗi (Chỉ bật khi DEV, khi đưa lên PRODUCTION thì ẩn đi để bảo mật)
// Bạn có thể quản lý việc này qua file cấu hình .env hoặc config.php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// 5. Nạp file cấu hình hệ thống (Database, Base URL...)
require_once ROOT_PATH . '/config/config.php';

// 6. Gọi bộ não điều hướng (Core App/Router) để kích hoạt ứng dụng
use App\Core\App;

$app = new App();
