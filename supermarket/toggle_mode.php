<?php
require_once 'includes/config.php';

// 切换安全模式
$security_mode_file = __DIR__ . '/config/security_mode.txt';
$current_mode = trim(file_get_contents($security_mode_file));

if ($current_mode === '1') {
    file_put_contents($security_mode_file, '0');
    $_SESSION['success'] = '已切换至漏洞模式';
} else {
    file_put_contents($security_mode_file, '1');
    $_SESSION['success'] = '已切换至防护模式';
}

header('Location: dashboard.php');
exit;
?>