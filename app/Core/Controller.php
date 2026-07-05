<?php
    namespace App\Core;

    class Controller {
        protected function renderView($viewPath, $data = []) {
            if (!empty($data)) {
                extract($data);
            }

            // Đường dẫn tới file view chính
            $mainViewFile = ROOT_PATH . '/app/Views/' . $viewPath . '.php';
            
            if (file_exists($mainViewFile)) {
                // ob_start();
                // 1. Tự động nạp Header trước
                require_once ROOT_PATH . '/app/Views/partials/header.php';
                
                // 2. Nạp nội dung trang chính
                require_once $mainViewFile;
                
                // 3. Tự động nạp Footer sau cùng
                require_once ROOT_PATH . '/app/Views/partials/footer.php';
                // $html = ob_get_clean();
                // echo $html;
            } else {
                die("Lỗi: Không tìm thấy file View tại: " . $mainViewFile);
            }
        }
    }
?>
