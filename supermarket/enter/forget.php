<?php
session_start();
require '../includes/database.php';

$error = '';
$success = '';
$step = $_SESSION['reset_step'] ?? 1;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if ($step == 1) {
        $username = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $captcha = trim($_POST['captcha'] ?? '');
        
        if (empty($username) || empty($email) || empty($captcha)) {
            $error = '请填写完整信息';
        } elseif (strtoupper($captcha) !== strtoupper($_SESSION['captcha'] ?? '')) {
            $error = '验证码错误';
        } else {
            $db = new Database();
            $user = $db->getUserByUsername($username);
            
            if ($user && $user['email'] === $email) {
                $_SESSION['reset_step'] = 2;
                $_SESSION['reset_user_id'] = $user['id'];
                header('Location: forget.php');
                exit;
            } else {
                $error = '用户名或邮箱不正确';
            }
        }
    } elseif ($step == 2) {
        $password = trim($_POST['password'] ?? '');
        $confirm_password = trim($_POST['confirm_password'] ?? '');
        
        if (empty($password) || empty($confirm_password)) {
            $error = '请填写完整信息';
        } elseif ($password !== $confirm_password) {
            $error = '两次输入的密码不一致';
        } elseif (strlen($password) < 6) {
            $error = '密码长度不能少于6位';
        } else {
            $db = new Database();
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $db->updateUser($_SESSION['reset_user_id'], ['password' => $hashed_password]);
            
            unset($_SESSION['reset_step']);
            unset($_SESSION['reset_user_id']);
            $success = '密码重置成功！请登录';
            $step = 1;
        }
    }
}

if (isset($_GET['cancel'])) {
    unset($_SESSION['reset_step']);
    unset($_SESSION['reset_user_id']);
    $step = 1;
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>生活超市管理系统 - 忘记密码</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f5f5f5; }
        .forget-box { width: 380px; margin: 80px auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h2 { text-align: center; color: #333; margin-bottom: 30px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 8px; color: #666; }
        .form-group input { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        .captcha-row { display: flex; gap: 10px; }
        .captcha-row input { flex: 1; }
        .captcha-img { width: 100px; height: 40px; cursor: pointer; border-radius: 4px; }
        .btn { width: 100%; padding: 12px; background: #4CAF50; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; }
        .btn:hover { background: #45a049; }
        .btn-secondary { background: #6c757d; }
        .btn-secondary:hover { background: #5a6268; }
        .error { color: red; text-align: center; margin-bottom: 15px; }
        .success { color: green; text-align: center; margin-bottom: 15px; }
        .links { text-align: center; margin-top: 20px; }
        .links a { color: #666; text-decoration: none; }
        .links a:hover { color: #4CAF50; }
    </style>
</head>
<body>
    <div class="forget-box">
        <h2>🏪 忘记密码</h2>
        
        <?php if ($success): ?>
            <div class="success"><?php echo $success; ?></div>
        <?php elseif ($error): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if ($step == 1): ?>
            <form method="post">
                <div class="form-group">
                    <label>用户名</label>
                    <input type="text" name="username" required placeholder="请输入用户名">
                </div>
                <div class="form-group">
                    <label>邮箱</label>
                    <input type="email" name="email" required placeholder="请输入注册时的邮箱">
                </div>
                <div class="form-group">
                    <label>验证码</label>
                    <div class="captcha-row">
                        <input type="text" name="captcha" required placeholder="请输入验证码">
                        <img src="../captcha/captcha.php" onclick="this.src='../captcha/captcha.php?'+Math.random()" class="captcha-img" alt="验证码">
                    </div>
                </div>
                <button type="submit" class="btn">下一步</button>
            </form>
            <div class="links">
                <a href="login.php">返回登录</a>
            </div>
        <?php elseif ($step == 2): ?>
            <form method="post">
                <div class="form-group">
                    <label>新密码</label>
                    <input type="password" name="password" required placeholder="请输入新密码（至少6位）">
                </div>
                <div class="form-group">
                    <label>确认密码</label>
                    <input type="password" name="confirm_password" required placeholder="请再次输入密码">
                </div>
                <button type="submit" class="btn">确认重置</button>
                <button type="button" onclick="location.href='forget.php?cancel=1'" class="btn btn-secondary" style="margin-top: 10px;">取消</button>
            </form>
        <?php endif; ?>
    </div>
</body>
</html>