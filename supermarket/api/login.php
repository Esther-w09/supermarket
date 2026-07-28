<?php
session_start();

require_once '../includes/config.php';

$response = ['success' => false, 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $captcha = $_POST['captcha'];
    $ip_address = getClientIP();
    
    $user = getByUsername($username);
    
    // 检查账户锁定
    if ($user && $user['locked_until']) {
        $locked_until = strtotime($user['locked_until']);
        if ($locked_until > time()) {
            $remaining = $locked_until - time();
            loginAttempt($user['id'], $username, $ip_address, 0, 'Account locked');
            $response['message'] = "账户已锁定，请{$remaining}秒后再试";
            echo json_encode($response);
            exit;
        }
    }
    
    // 验证验证码（防护模式）
    if ($security_mode) {
        if (strtolower($captcha) !== strtolower($_SESSION['captcha'])) {
            loginAttempt($user['id'], $username, $ip_address, 0, 'Invalid captcha');
            $response['message'] = '验证码错误';
            echo json_encode($response);
            exit;
        }
    }
    
    // 验证密码
    if (!$user) {
        loginAttempt(null, $username, $ip_address, 0, 'User not found');
        $response['message'] = '用户名或密码错误';
        echo json_encode($response);
        exit;
    }
    
    $password_valid = false;
    
    if ($security_mode) {
        $password_valid = password_verify($password, $user['password_bcrypt']);
    } else {
        $password_valid = (md5($password) === $user['password_md5']);
    }
    
    if (!$password_valid) {
        loginAttempt($user['id'], $username, $ip_address, 0, 'Invalid password');
        $response['message'] = '用户名或密码错误';
        
        failedAttempts($user['id']);
        $new_attempts = $user['failed_attempts'] + 1;
        if ($new_attempts >= 5) {
            checkLockAccount($user['id'], $new_attempts);
            $response['message'] = '账户已锁定，请5分钟后再试';
        }
        echo json_encode($response);
        exit;
    }
    
    // 登录成功
    resetFailedAttempts($user['id']);
    loginAttempt($user['id'], $username, $ip_address, 1, 'Success');
    
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['role'] = $user['role'];
    
    $response['success'] = true;
    $response['message'] = '登录成功';
}

echo json_encode($response);
?>