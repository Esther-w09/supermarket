<?php
require 'config.php';

class MySQLDatabase {
    private $conn;
    
    public function __construct() {
        $this->conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);
        
        if ($this->conn->connect_error) {
            die('数据库连接失败: ' . $this->conn->connect_error);
        }
        
        $this->conn->set_charset('utf8mb4');
    }
    
    public function getUserByUsername($username) {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    
    public function getUserByEmail($email) {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    
    public function addUser($data) {
        $stmt = $this->conn->prepare("INSERT INTO users (username, password, email, created_at) VALUES (?, ?, ?, NOW())");
        $stmt->bind_param('sss', $data['username'], $data['password'], $data['email']);
        
        if ($stmt->execute()) {
            $data['id'] = $this->conn->insert_id;
            return $data;
        }
        return null;
    }
    
    public function updateUser($id, $data) {
        $sql = "UPDATE users SET ";
        $params = [];
        $types = '';
        
        if (isset($data['password'])) {
            $sql .= "password = ?, ";
            $params[] = $data['password'];
            $types .= 's';
        }
        if (isset($data['email'])) {
            $sql .= "email = ?, ";
            $params[] = $data['email'];
            $types .= 's';
        }
        
        $sql = rtrim($sql, ', ') . " WHERE id = ?";
        $params[] = $id;
        $types .= 'i';
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param($types, ...$params);
        
        if ($stmt->execute()) {
            return $this->getUserById($id);
        }
        return null;
    }
    
    public function getUserById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    
    public function close() {
        $this->conn->close();
    }
}
?>