<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header('Location: enter/login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>生活超市管理系统 - 后台</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background: #f5f5f5; }
        .header { background: #4CAF50; color: white; padding: 15px 20px; display: flex; justify-content: space-between; align-items: center; }
        .header h1 { margin: 0; font-size: 20px; }
        .header a { color: white; text-decoration: none; padding: 8px 16px; background: rgba(255,255,255,0.2); border-radius: 4px; }
        .header a:hover { background: rgba(255,255,255,0.3); }
        .content { padding: 30px; }
        .welcome { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
    </style>
</head>
<body>
    <div class="header">
        <h1>🏪 生活超市管理系统</h1>
        <a href="enter/logout.php">退出登录</a>
    </div>
    <div class="content">
        <div class="welcome">
            <h2>欢迎，<?php echo $_SESSION['username']; ?>！</h2>
            <p>这是生活超市管理系统后台管理页面</p>
        </div>
    </div>
</body>
</html>