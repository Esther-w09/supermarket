<?php
session_start();
if (isset($_SESSION['login']) && $_SESSION['login'] === true) {
    header('Location: manage.php');
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>生活超市管理系统</title>
</head>
<body>
    <h1 style="text-align: center; margin-top: 100px;">生活超市管理系统</h1>
    <div style="text-align: center; margin-top: 50px;">
        <a href="login/login.php" style="padding: 10px 30px; background: #4CAF50; color: white; text-decoration: none; border-radius: 5px;">管理员登录</a>
    </div>
</body>
</html>