<?php
    namespace App\Core;

    use PDO;
    use PDOException;

    class Database {
        private $host;
        private $db_name;
        private $username;
        private $password;
        private $conn;

        public function __construct() {
            $this->host = defined('DB_HOST') ? DB_HOST : 'localhost';
            $this->db_name = defined('DB_NAME') ? DB_NAME : 'post_dabase';
            $this->username = defined('DB_USER') ? DB_USER : 'root';
            $this->password = defined('DB_PASS') ? DB_PASS : '';
        }

        public function connect() {
            $this->conn = null;

            try {
                $dsn = "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8mb4";
                $this->conn = new PDO($dsn, $this->username, $this->password);
                $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            } catch(PDOException $exception) {
                echo "Database Connection Error: " . $exception->getMessage();
            }

            return $this->conn;
        }
    }
?>
