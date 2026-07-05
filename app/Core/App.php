<?php
    namespace App\Core;

    class App {
        // Thiết lập Controller, Hàm và Tham số mặc định nếu URL trống
        protected $controller = "HomeController";
        protected $action = "index";
        protected $params = [];

        public function __construct() {
            // 1. Phân tích URL thành mảng [“controller”, “action”, “params”]
            $url = $this->parseUrl();

            // 2. XỬ LÝ CONTROLLER
            // Kiểm tra xem file Controller có tồn tại trong thư mục app/Controllers không
            if (isset($url[0]) && file_exists(ROOT_PATH . '/app/Controllers/' . ucfirst($url[0]) . 'Controller.php')) {
                $this->controller = ucfirst($url[0]) . 'Controller';
                unset($url[0]); //Xóa khỏi mảng (để giữ lại tham số)
            }

            // Khởi tạo Class Controller (Ví dụ: $this->controller = "App\Controllers\UserController")
            $controllerClass = "\\App\\Controllers\\" . $this->controller;
            
            if (class_exists($controllerClass)) {
                $this->controller = new $controllerClass;
            } else {
                die("Trang không tồn tại (Controller " . $controllerClass . " không tìm thấy)");
            }

            // 3. XỬ LÝ ACTION (HÀM TRONG CONTROLLER)
            if (isset($url[1])) {
                // Kiểm tra xem trong Class Controller có hàm này không
                if (method_exists($this->controller, $url[1])) {
                    $this->action = $url[1];
                    unset($url[1]); // Xóa khỏi mảng
                } else {
                    die("Hành động không tồn tại (Method " . $url[1] . " không tìm thấy)");
                }
            }

            // 4. XỬ LÝ THAM SỐ (PARAMS)
            // Nếu mảng $url còn phần tử thì gán vào $params, nếu không thì để mảng rỗng
            $this->params = $url ? array_values($url) : [];

            // 5. KÍCH HOẠT CONTROLLER VÀ HÀM
            // Chạy hàm $this->action nằm trong class $this->controller với các tham số $this->params
            call_user_func_array([$this->controller, $this->action], $this->params);
        }

        /**
         * Parse URL from $_GET['url'] (Apache .htaccess) or REQUEST_URI (PHP built-in server)
         */
        private function parseUrl() {
            if (isset($_GET['url']) && !empty($_GET['url'])) {
                $url = $_GET['url'];
            } elseif (isset($_SERVER['REQUEST_URI'])) {
                $url = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
                // Remove base path if project is in a subdirectory
                $basePath = dirname($_SERVER['SCRIPT_NAME']);
                if ($basePath !== '/' && strpos($url, ltrim($basePath, '/')) === 0) {
                    $url = substr($url, strlen(ltrim($basePath, '/')));
                    $url = ltrim($url, '/');
                }
            } else {
                return [];
            }
            return explode('/', filter_var(rtrim($url, '/'), FILTER_SANITIZE_URL));
        }
    }
?>
