<?php
session_start();
require '../includes/database.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $confirm_password = trim($_POST['confirm_password'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $captcha = trim($_POST['captcha'] ?? '');
    
    if (empty($username) || empty($password) || empty($confirm_password) || empty($email) || empty($captcha)) {
        $error = '请填写完整信息';
    } elseif (strtoupper($captcha) !== strtoupper($_SESSION['captcha'] ?? '')) {
        $error = '验证码错误';
    } elseif ($password !== $confirm_password) {
        $error = '两次输入的密码不一致';
    } elseif (strlen($password) < 6) {
        $error = '密码长度不能少于6位';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = '请输入有效的邮箱地址';
    } else {
        $db = new Database();
        
        if ($db->getUserByUsername($username)) {
            $error = '用户名已存在';
        } elseif ($db->getUserByEmail($email)) {
            $error = '邮箱已被注册';
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $db->addUser([
                'username' => $username,
                'password' => $hashed_password,
                'email' => $email
            ]);
            $success = '注册成功！请登录';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>生活超市管理系统 - 注册</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f5f5f5; }
        .register-box { width: 380px; margin: 80px auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h2 { text-align: center; color: #333; margin-bottom: 30px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 8px; color: #666; }
        .form-group input { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        .captcha-row { display: flex; gap: 10px; }
        .captcha-row input { flex: 1; }
        .captcha-img { width: 100px; height: 40px; cursor: pointer; border-radius: 4px; }
        .btn { width: 100%; padding: 12px; background: #4CAF50; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; }
        .btn:hover { background: #45a049; }
        .error { color: red; text-align: center; margin-bottom: 15px; }
        .success { color: green; text-align: center; margin-bottom: 15px; }
        .links { text-align: center; margin-top: 20px; }
        .links a { color: #666; text-decoration: none; }
        .links a:hover { color: #4CAF50; }
    </style>
</head>
<body>
    <div class="register-box">
        <h2>🏪 用户注册</h2>
        <?php if ($error): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="success"><?php echo $success; ?></div>
        <?php endif; ?>
        <form method="post">
            <div class="form-group">
                <label>用户名</label>
                <input type="text" name="username" required placeholder="请输入用户名">
            </div>
            <div class="form-group">
                <label>密码</label>
                <input type="password" name="password" required placeholder="请输入密码（至少6位）">
            </div>
            <div class="form-group">
                <label>确认密码</label>
                <input type="password" name="confirm_password" required placeholder="请再次输入密码">
            </div>
            <div class="form-group">
                <label>邮箱</label>
                <input type="email" name="email" required placeholder="请输入邮箱地址">
            </div>
            <div class="form-group">
                <label>验证码</label>
                <div class="captcha-row">
                    <input type="text" name="captcha" required placeholder="请输入验证码">
                    <img src="../captcha/captcha.php" onclick="this.src='../captcha/captcha.php?'+Math.random()" class="captcha-img" alt="验证码">
                </div>
            </div>
            <button type="submit" class="btn">注册</button>
        </form>
        <div class="links">
            <a href="login.php">已有账号？立即登录</a>
        </div>
    </div>
</body>
</html>