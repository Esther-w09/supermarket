-- 超市管理系统数据库结构
-- MySQL版本

CREATE DATABASE IF NOT EXISTS supermarket_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE supermarket_db;

-- 用户表
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(80) NOT NULL UNIQUE,
    email VARCHAR(120) NOT NULL UNIQUE,
    password_hash_md5 VARCHAR(32),
    password_hash_bcrypt VARCHAR(255),
    salt VARCHAR(32),
    failed_attempts INT DEFAULT 0,
    locked_until DATETIME NULL,
    role VARCHAR(20) DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 密码重置令牌表
CREATE TABLE IF NOT EXISTS reset_tokens (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    token VARCHAR(256) NOT NULL,
    expires_at DATETIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 登录日志表
CREATE TABLE IF NOT EXISTS login_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    username VARCHAR(80),
    ip_address VARCHAR(45),
    success TINYINT(1) NOT NULL,
    reason VARCHAR(256),
    timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 插入演示用户
INSERT INTO users (username, email, password_hash_md5, password_hash_bcrypt, salt, role) VALUES
('admin', 'admin@example.com', '0192023a7bbd73250516f069df18b500', '$2y$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/X4gHr9PQ5zPQZ.zK', 'a1b2c3d4e5f6g7h8i9j0k1l2m3n4o5p6', 'admin'),
('cashier1', 'cashier1@example.com', '5f4dcc3b5aa765d61d8327deb882cf99', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'q1w2e3r4t5y6u7i8o9p0a1s2d3f4g5', 'cashier'),
('secure_admin', 'secure_admin@example.com', '3d4c5b6a7f8e9d0c1b2a3f4e5d6c7b8a', '$2y$12$KIXxGH/z8.QpZ0V0V0V0V.u8vK8vK8vK8vK8vK8vK8vK8vK8vK8v', 'z9x8c7v6b5n4m3q2w1e0r9t8y7u6i5o', 'admin');
