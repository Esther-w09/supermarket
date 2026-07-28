<?php
class Database {
    private $filePath;
    
    public function __construct() {
        $this->filePath = __DIR__ . '/../data/users.json';
        if (!file_exists(dirname($this->filePath))) {
            mkdir(dirname($this->filePath), 0755, true);
        }
        if (!file_exists($this->filePath)) {
            file_put_contents($this->filePath, json_encode([]));
        }
    }
    
    public function getUsers() {
        $content = file_get_contents($this->filePath);
        return json_decode($content, true) ?: [];
    }
    
    public function getUserByUsername($username) {
        $users = $this->getUsers();
        foreach ($users as $user) {
            if ($user['username'] === $username) {
                return $user;
            }
        }
        return null;
    }
    
    public function getUserByEmail($email) {
        $users = $this->getUsers();
        foreach ($users as $user) {
            if ($user['email'] === $email) {
                return $user;
            }
        }
        return null;
    }
    
    public function addUser($data) {
        $users = $this->getUsers();
        $data['id'] = count($users) + 1;
        $data['created_at'] = date('Y-m-d H:i:s');
        $users[] = $data;
        file_put_contents($this->filePath, json_encode($users, JSON_PRETTY_PRINT));
        return $data;
    }
    
    public function updateUser($id, $data) {
        $users = $this->getUsers();
        foreach ($users as &$user) {
            if ($user['id'] == $id) {
                $user = array_merge($user, $data);
                file_put_contents($this->filePath, json_encode($users, JSON_PRETTY_PRINT));
                return $user;
            }
        }
        return null;
    }
}
?>