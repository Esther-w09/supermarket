<?php
require_once 'includes/config.php';

// 未登录用户跳转到登录页
if (!isset($_SESSION['user_id'])) {
    header('Location: auth.php?action=login');
    exit;
}

$users = getAllUsers();
$current_user = getUserById($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>密码存储对比 - 超市管理系统</title>
    <link rel="stylesheet" href="static/css/style.css">
    <style>
        .comparison-container {
            max-width: 1400px;
            margin: 0 auto;
        }
        .mode-indicator {
            display: inline-block;
            padding: 10px 20px;
            border-radius: 20px;
            margin-bottom: 20px;
            font-weight: bold;
        }
        .mode-indicator.vulnerable {
            background: #fff3cd;
            color: #856404;
        }
        .mode-indicator.secure {
            background: #d4edda;
            color: #155724;
        }
    </style>
</head>
<body class="dashboard">
    <nav class="sidebar">
        <h2>🏪 超市管理</h2>
        <div class="user-info">
            <span class="avatar">👤</span>
            <span><?php echo htmlspecialchars($current_user['username']); ?></span>
            <span class="role"><?php echo htmlspecialchars($current_user['role']); ?></span>
        </div>
        <ul class="nav-links">
            <li><a href="dashboard.php">📊 仪表盘</a></li>
            <li><a href="password_comparison.php" class="active">🔐 密码对比</a></li>
            <li><a href="dashboard.php?action=logout">🚪 退出</a></li>
        </ul>
    </nav>
    
    <main class="main-content">
        <div class="comparison-container">
            <header class="top-header">
                <h1>🔐 密码存储对比展示</h1>
                <p class="subtitle">直观对比MD5与bcrypt哈希的安全性差异</p>
                <span class="mode-indicator <?php echo $security_mode ? 'secure' : 'vulnerable'; ?>">
                    当前模式：<?php echo $security_mode ? '🔒 防护模式' : '⚠️ 漏洞模式'; ?>
                </span>
            </header>
            
            <div class="storage-info">
                <div class="info-box vulnerable">
                    <h3>⚠️ MD5 存储（漏洞模式）</h3>
                    <p>无盐值的MD5哈希容易被彩虹表攻击破解，安全性极低</p>
                </div>
                <div class="info-box secure">
                    <h3>🔒 bcrypt 存储（防护模式）</h3>
                    <p>自动加盐的bcrypt哈希具有高抗暴力破解能力，安全性高</p>
                </div>
            </div>
            
            <div class="section">
                <table class="storage-table" style="font-size: 13px;">
                    <thead>
                        <tr>
                            <th>用户名</th>
                            <th>密码明文</th>
                            <th>MD5 哈希</th>
                            <th>bcrypt 哈希</th>
                            <th>Salt</th>
                            <th>安全性</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $passwords = [
                            'admin' => 'admin123',
                            'cashier1' => 'password',
                            'secure_admin' => 'Secure@123'
                        ];
                        foreach ($users as $user): 
                            $plain = $passwords[$user['username']] ?? 'N/A';
                        ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($user['username']); ?></strong></td>
                            <td class="danger" style="font-family: monospace;"><?php echo $plain; ?></td>
                            <td class="danger" style="font-size: 11px; word-break: break-all;"><?php echo htmlspecialchars($user['password_hash_md5']); ?></td>
                            <td class="success" style="font-size: 11px; word-break: break-all;"><?php echo htmlspecialchars($user['password_hash_bcrypt']); ?></td>
                            <td style="font-size: 11px;"><?php echo htmlspecialchars($user['salt']); ?></td>
                            <td>
                                <?php 
                                $is_secure = ($user['username'] === 'secure_admin');
                                echo $is_secure ? 
                                    '<span class="security-badge secure">🔒 安全</span>' : 
                                    '<span class="security-badge vulnerable">⚠️ 不安全</span>';
                                ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <div class="section">
                <h2>🔍 安全分析</h2>
                <div class="explanation">
                    <h3>⚠️ MD5 为什么不安全？</h3>
                    <table style="width: 100%; margin-top: 10px;">
                        <tr>
                            <td style="padding: 10px; border-bottom: 1px solid #ddd;">
                                <strong>1. 速度太快</strong><br>
                                <small>MD5每秒可计算数十亿次哈希，使暴力破解变得容易</small>
                            </td>
                        </tr>
                        <tr>
                            <td style="padding: 10px; border-bottom: 1px solid #ddd;">
                                <strong>2. 无盐值</strong><br>
                                <small>相同密码总是产生相同的哈希值，可被彩虹表快速破解</small>
                            </td>
                        </tr>
                        <tr>
                            <td style="padding: 10px; border-bottom: 1px solid #ddd;">
                                <strong>3. 已被破解</strong><br>
                                <small>MD5已被证实不安全，不应再用于密码存储</small>
                            </td>
                        </tr>
                    </table>
                    
                    <h3>🔒 bcrypt 为什么更安全？</h3>
                    <table style="width: 100%; margin-top: 10px;">
                        <tr>
                            <td style="padding: 10px; border-bottom: 1px solid #ddd;">
                                <strong>1. 可配置成本</strong><br>
                                <small>可通过work factor调整计算难度，抵抗硬件加速</small>
                            </td>
                        </tr>
                        <tr>
                            <td style="padding: 10px; border-bottom: 1px solid #ddd;">
                                <strong>2. 自动盐值</strong><br>
                                <small>每个密码自动生成随机盐值，防止彩虹表攻击</small>
                            </td>
                        </tr>
                        <tr>
                            <td style="padding: 10px;">
                                <strong>3. 自适应</strong><br>
                                <small>可随硬件发展增加计算成本，保持长期安全</small>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
            
            <div class="section">
                <h2>💡 演示操作</h2>
                <div style="display: flex; gap: 15px; flex-wrap: wrap;">
                    <a href="auth.php?action=forgot" class="btn btn-secondary" style="padding: 12px 24px; background: #667eea; color: white; border-radius: 8px; text-decoration: none;">📧 演示忘记密码</a>
                    <a href="toggle_mode.php" class="btn btn-secondary" style="padding: 12px 24px; background: #28a745; color: white; border-radius: 8px; text-decoration: none;">🔄 切换安全模式</a>
                    <a href="index.html" class="btn btn-secondary" style="padding: 12px 24px; background: #6c757d; color: white; border-radius: 8px; text-decoration: none;">🏠 返回首页</a>
                </div>
            </div>
        </div>
    </main>
    
    <script src="static/js/script.js"></script>
</body>
</html>