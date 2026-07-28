<?php
session_start();
require '../includes/database.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $captcha = trim($_POST['captcha'] ?? '');
    
    if (empty($username) || empty($password) || empty($captcha)) {
        $error = '请填写完整信息';
    } elseif (strtoupper($captcha) !== strtoupper($_SESSION['captcha'] ?? '')) {
        $error = '验证码错误';
    } else {
        $db = new Database();
        $user = $db->getUserByUsername($username);
        
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['login'] = true;
            $_SESSION['username'] = $user['username'];
            $_SESSION['user_id'] = $user['id'];
            header('Location: ../manage.php');
            exit;
        } else {
            $error = '用户名或密码错误';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>生活超市管理系统 - 登录</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f5f5f5; }
        .login-box { width: 350px; margin: 100px auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h2 { text-align: center; color: #333; margin-bottom: 30px; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; color: #666; }
        .form-group input { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        .captcha-row { display: flex; gap: 10px; }
        .captcha-row input { flex: 1; }
        .captcha-img { width: 100px; height: 40px; cursor: pointer; border-radius: 4px; }
        .btn { width: 100%; padding: 12px; background: #4CAF50; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; }
        .btn:hover { background: #45a049; }
        .error { color: red; text-align: center; margin-bottom: 15px; }
        .links { text-align: center; margin-top: 20px; }
        .links a { color: #666; text-decoration: none; margin: 0 10px; }
        .links a:hover { color: #4CAF50; }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>🏪 生活超市管理系统</h2>
        <?php if ($error): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
        <form method="post">
            <div class="form-group">
                <label>用户名</label>
                <input type="text" name="username" required placeholder="请输入用户名">
            </div>
            <div class="form-group">
                <label>密码</label>
                <input type="password" name="password" required placeholder="请输入密码">
            </div>
            <div class="form-group">
                <label>验证码</label>
                <div class="captcha-row">
                    <input type="text" name="captcha" required placeholder="请输入验证码">
                    <img src="../captcha/captcha.php" onclick="this.src='../captcha/captcha.php?'+Math.random()" class="captcha-img" alt="验证码">
                </div>
            </div>
            <button type="submit" class="btn">登录</button>
        </form>
        <div class="links">
            <a href="register.php">注册账号</a>
            <a href="forget.php">忘记密码</a>
        </div>
        <p style="text-align: center; font-size: 12px; color: #999; margin-top: 15px;">默认账号: admin / 123456</p>
    </div>
</body>
</html>