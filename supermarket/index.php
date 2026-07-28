<?php
session_start();
if (isset($_SESSION['login']) && $_SESSION['login'] === true) {
    header('Location: manage.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>生活超市管理系统</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%); min-height: 100vh; display: flex; flex-direction: column; align-items: center; justify-content: center; }
        .logo { font-size: 80px; margin-bottom: 20px; }
        h1 { color: white; font-size: 36px; margin-bottom: 40px; text-shadow: 2px 2px 4px rgba(0,0,0,0.3); }
        .btn { padding: 15px 50px; background: white; color: #4CAF50; text-decoration: none; border-radius: 30px; font-size: 18px; font-weight: bold; box-shadow: 0 4px 15px rgba(0,0,0,0.2); transition: transform 0.2s; }
        .btn:hover { transform: scale(1.05); }
    </style>
</head>
<body>
    <div class="logo">🏪</div>
    <h1>生活超市管理系统</h1>
    <a href="enter/login.php" class="btn">管理员登录</a>
</body>
</html>