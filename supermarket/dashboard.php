<?php
require_once 'includes/config.php';

// 未登录用户跳转到登录页
if (!isset($_SESSION['user_id'])) {
    header('Location: auth.php?action=login');
    exit;
}

// 处理退出
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    session_destroy();
    header('Location: index.html');
    exit;
}

// 获取当前用户
$current_user = getUserById($_SESSION['user_id']);
$stats = getStats();
$recent_logs = getRecentLoginLogs(10);
$all_users = getAllUsers();

$role_display = $current_user['role'] === 'admin' ? '👑 ' : '👤 ';
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>后台管理 - 超市管理系统</title>
    <link rel="stylesheet" href="static/css/style.css">
</head>
<body class="dashboard">
    <nav class="sidebar">
        <h2>超市管理</h2>
        <div class="user-info">
            <span class="avatar">人员</span>
            <span><?php echo htmlspecialchars($current_user['username']); ?></span>
            <span class="role"><?php echo $role_display . htmlspecialchars($current_user['role']); ?></span>
        </div>
        <ul class="nav-links">
            <li><a href="dashboard.php" class="active">仪表盘</a></li>
            <li><a href="password_comparison.php">密码对比</a></li>
            <li><a href="dashboard.php?action=logout">退出</a></li>
        </ul>
        <div style="margin-top: 30px; padding: 15px; background: rgba(255,255,255,0.1); border-radius: 10px;">
            <small>
                当前模式：<?php echo $security_mode ? '<span style="color:#28a745">防护模式</span>' : '<span style="color:#ffc107">漏洞模式</span>'; ?>
            </small>
            <br><br>
            <a href="toggle_mode.php" style="color: #667eea; font-size: 12px;">切换模式</a>
        </div>
    </nav>
    
    <main class="main-content">
        <header class="top-header">
            <h1>欢迎回来，<?php echo htmlspecialchars($current_user['username']); ?>（<?php echo $role_display . htmlspecialchars($current_user['role']); ?>）</h1>
            <a href="index.html" style="color: #667eea;">← 返回首页</a>
        </header>
        
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">👥</div>
                <div class="stat-info">
                    <div class="stat-value"><?php echo $stats['users']; ?></div>
                    <div class="stat-label">总用户数</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">📊</div>
                <div class="stat-info">
                    <div class="stat-value"><?php echo $stats['logs']; ?></div>
                    <div class="stat-label">登录日志</div>
                </div>
            </div>
        </div>
        
        <div class="section">
            <h2>最近登录记录</h2>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>用户名</th>
                        <th>IP地址</th>
                        <th>状态</th>
                        <th>时间</th>
                        <th>原因</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recent_logs as $log): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($log['username']); ?></td>
                        <td><?php echo htmlspecialchars($log['ip_address']); ?></td>
                        <td>
                            <span class="status <?php echo $log['success'] ? 'success' : 'failed'; ?>">
                                <?php echo $log['success'] ? '✓ 成功' : '✗ 失败'; ?>
                            </span>
                        </td>
                        <td><?php echo htmlspecialchars($log['timestamp']); ?></td>
                        <td><?php echo htmlspecialchars($log['reason']); ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($recent_logs)): ?>
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 20px;">暂无登录记录</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <div class="section">
            <h2>用户信息</h2>
            <div class="user-details">
                <div class="detail-item">
                    <label>用户名</label>
                    <span><?php echo htmlspecialchars($current_user['username']); ?></span>
                </div>
                <div class="detail-item">
                    <label>邮箱</label>
                    <span><?php echo htmlspecialchars($current_user['email']); ?></span>
                </div>
                <div class="detail-item">
                    <label>角色</label>
                    <span><?php echo $role_display . htmlspecialchars($current_user['role']); ?></span>
                </div>
                <div class="detail-item">
                    <label>注册时间</label>
                    <span><?php echo htmlspecialchars($current_user['created_at']); ?></span>
                </div>
            </div>
        </div>

                <tbody>
                    <?php foreach ($all_users as $user): ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($user['username']); ?></strong></td>
                        <td><?php echo htmlspecialchars($user['role']); ?></td>
                        <td class="danger"><?php echo htmlspecialchars($user['password_hash_md5']); ?></td>
                        <td class="success"><?php echo htmlspecialchars(substr($user['password_hash_bcrypt'], 0, 30)); ?>...</td>
                        <td>
                            <?php 
                            $is_secure = ($user['username'] === 'secure_admin');
                            echo $is_secure ? 
                                '<span class="security-badge secure">安全</span>' : 
                                '<span class="security-badge vulnerable">不安全</span>';
                            ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
    </main>
    
    <script src="static/js/script.js"></script>
</body>
</html>