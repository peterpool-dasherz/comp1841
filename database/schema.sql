-- Database Schema for Student Q&A System
-- Run: mysql -u root -p < database/schema.sql
-- WARNING: This will DROP existing tables and recreate them with sample data.

CREATE DATABASE IF NOT EXISTS `post_dabase` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `post_dabase`;

DROP TABLE IF EXISTS `contact_messages`;
DROP TABLE IF EXISTS `posts`;
DROP TABLE IF EXISTS `modules`;
DROP TABLE IF EXISTS `users`;

-- Users table (students/authors)
CREATE TABLE `users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `full_name` VARCHAR(100) NOT NULL,
    `user_name` VARCHAR(50) NOT NULL UNIQUE,
    `email` VARCHAR(100) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Modules table (course modules)
CREATE TABLE `modules` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `module_code` VARCHAR(20) NOT NULL UNIQUE,
    `module_name` VARCHAR(100) NOT NULL,
    `description` TEXT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Posts table (questions from students)
CREATE TABLE `posts` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `title` VARCHAR(255) NOT NULL,
    `content` TEXT NOT NULL,
    `image_path` VARCHAR(255) DEFAULT NULL,
    `user_id` INT NOT NULL,
    `module_id` INT NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (`module_id`) REFERENCES `modules`(`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Contact messages table
CREATE TABLE `contact_messages` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `email` VARCHAR(100) NOT NULL,
    `subject` VARCHAR(255) NOT NULL,
    `message` TEXT NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `is_read` TINYINT(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert sample data
INSERT INTO `users` (`full_name`, `user_name`, `email`, `password`) VALUES
('John Doe', 'johndoe', 'john@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('Jane Smith', 'janesmith', 'jane@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('Admin User', 'admin', 'admin@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

INSERT INTO `modules` (`module_code`, `module_name`, `description`) VALUES
('COMP1841', 'Web Development', 'Client-side and server-side web development'),
('COMP1842', 'Database Systems', 'Relational database design and SQL'),
('COMP1843', 'Software Engineering', 'Software development lifecycle and methodologies'),
('COMP1844', 'Network Fundamentals', 'Computer networks and protocols');

INSERT INTO `posts` (`title`, `content`, `user_id`, `module_id`) VALUES
('How to center a div in CSS?', 'I am struggling with centering a div both horizontally and vertically. Can someone help?', 1, 1),
('SQL JOIN vs Subquery performance', 'Which is better for performance: JOIN or subquery? I have a complex query...', 2, 2),
('Agile vs Waterfall for final year project', 'Which methodology would be better for a final year university project?', 1, 3);
