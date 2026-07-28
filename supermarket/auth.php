<?php
require_once 'includes/config.php';

// 处理各种操作
$action = $_GET['action'];

switch ($action) {
    case 'login':
        handleLogin();
        break;
    case 'register':
        handleRegister();
        break;
    case 'forgot':
        handleForgot();
        break;
    case 'reset':
        handleReset();
        break;
    case 'logout':
        handleLogout();
        break;
    default:
        handleLogin();
}

/*处理登录*/
function handleLogin() {
    global $security_mode;
    
    // 已登录则跳转到仪表盘
    if (isset($_SESSION['user_id'])) {
        header('Location: dashboard.php');
        exit;
    }
    
    // 处理登录请求
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $username = $_POST['username'];
        $password = $_POST['password'];
        $captcha = $_POST['captcha'];
        $ip_address = getClientIP();
        
        $user = getByUsername($username);
        $errors = [];
        
        // 检查账户是否锁定
        if ($user && $user['locked_until']) {
            $locked_until = strtotime($user['locked_until']);
            if ($locked_until > time()) {
                $remaining = $locked_until - time();
                loginAttempt($user['id'], $username, $ip_address, 0, 'Account locked');
                $errors[] = "账户已锁定，请{$remaining}秒后再试";
            }
        }
        
        // 验证验证码
        if ($security_mode && empty($errors)) {
            if (strtolower($captcha) !== strtolower($_SESSION['captcha'] ?? '')) {
                loginAttempt($user['id'], $username, $ip_address, 0, 'Invalid captcha');
                $errors[] = '验证码错误';
            }
        }
        
        // 验证密码
        if (empty($errors)) {
            if (!$user) {
                logLoginAttempt(null, $username, $ip_address, 0, 'User not found');
                $errors[] = '用户名或密码错误';
            } else {
                $password_valid = false;
                
                if ($security_mode) {
                    $password_valid = password_verify($password, $user['password_hash_bcrypt']);
                } else {
                    $password_valid = (md5($password) === $user['password_hash_md5']);
                }
                
                if (!$password_valid) {
                    loginAttempt($user['id'], $username, $ip_address, 0, 'Invalid password');
                    $errors[] = '用户名或密码错误';
                    
                    failedAttempts($user['id']);
                    $new_attempts = $user['failed_attempts'] + 1;
                    if ($new_attempts >= 5) {
                        checkLockAccount($user['id'], $new_attempts);
                        $errors[] = '账户已锁定，请5分钟后再试';
                    }
                } else {
                    // 登录成功
                    resetFailedAttempts($user['id']);
                    loginAttempt($user['id'], $username, $ip_address, 1, 'Success');
                    
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['role'] = $user['role'];
                    
                    header('Location: dashboard.php');
                    exit;
                }
            }
        }
        
        $_SESSION['errors'] = $errors;
    }
    
    // 显示登录表单
    echo getLoginForm($security_mode);
}

/*处理注册*/
function handleRegister() {
    // 已登录则跳转到仪表盘
    if (isset($_SESSION['user_id'])) {
        header('Location: dashboard.php');
        exit;
    }
    
    // 处理注册请求
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $username = $_POST['username'] ?? '';
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        
        $errors = [];
        
        // 检查用户名
        if (getByUsername($username)) {
            $errors[] = '用户名已存在';
        }
        
        // 检查邮箱
        if (getByEmail($email)) {
            $errors[] = '邮箱已被注册';
        }
        
        // 检查密码强度
        $complexity = checkPasswordComplexity($password);
        if ($complexity['score'] < 3) {
            $errors[] = '密码强度不足：' . $complexity['message'];
        }
        
        if (empty($errors)) {
            if (createUser($username, $email, $password)) {
                $_SESSION['success'] = '注册成功，请登录';
                header('Location: auth.php?action=login');
                exit;
            } else {
                $errors[] = '注册失败，请重试';
            }
        }
        
        $_SESSION['errors'] = $errors;
    }
    
    echo getRegisterForm();
}

/*处理忘记密码*/
function handleForgot() {
    global $security_mode;
    
    // 处理请求
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $email = $_POST['email'] ?? '';
        $user = getByEmail($email);
        
        if ($user) {
            $token = createResetToken($user['id']);
            $_SESSION['info'] = '重置令牌：' . $token . '<br>（发送邮件）';
        } else {
            $_SESSION['info'] = '如果该邮箱存在，重置链接已发送';
        }
    }
    
    echo getForgotForm($security_mode);
}

/*处理密码重置*/
function handleReset() {
    $token = $_GET['token'];
    $reset_data = verifyResetToken($token);
    
    if (!$reset_data) {
        $_SESSION['errors'] = ['无效或过期的重置令牌'];
        header('Location: auth.php?action=forgot');
        exit;
    }
    
    // 处理重置请求
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';
        
        $errors = [];
        
        if ($password !== $confirm) {
            $errors[] = '两次输入的密码不一致';
        }
        
        $complexity = checkPasswordComplexity($password);
        if ($complexity['score'] < 3) {
            $errors[] = '密码强度不足：' . $complexity['message'];
        }
        
        if (empty($errors)) {
            updatePassword($reset_data['user_id'], $password);
            deleteResetToken($reset_data['id']);
            $_SESSION['success'] = '密码重置成功，请登录';
            header('Location: auth.php?action=login');
            exit;
        }
        
        $_SESSION['errors'] = $errors;
    }
    
    echo getResetForm($token, $reset_data['username']);
}

/*处理退出*/
function handleLogout() {
    session_destroy();
    header('Location: index.html');
    exit;
}

// ============ 表单HTML函数 ============

function getLoginForm($security_mode) {
    $errors = $_SESSION['errors'] ?? [];
    unset($_SESSION['errors']);
    $success = $_SESSION['success'] ?? '';
    unset($_SESSION['success']);
    
    $errors_html = '';
    foreach ($errors as $error) {
        $errors_html .= '<div class="alert danger">' . htmlspecialchars($error) . '</div>';
    }
    
    if ($success) {
        $errors_html .= '<div class="alert success">' . htmlspecialchars($success) . '</div>';
    }
    
    $captcha_html = '';
    if ($security_mode) {
        $captcha_html = '
        <div class="form-group">
            <label for="captcha">验证码</label>
            <div class="captcha-wrapper">
                <img id="captcha-img" src="api/captcha.php" alt="验证码">
                <button type="button" class="refresh-captcha" onclick="refreshCaptcha()">🔄</button>
            </div>
            <input type="text" id="captcha" name="captcha" placeholder="请输入验证码" required>
        </div>';
    }
    
    return <<<HTML
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>登录 - 超市管理系统</title>
    <link rel="stylesheet" href="static/css/style.css">
</head>
<body>
    <div class="container">
        <div class="login-box">
            <div class="mode-badge {$security_mode ? 'secure' : 'vulnerable'}">
                {$security_mode ? '防护模式' : '漏洞模式'}
            </div>
            
            <h1>超市管理系统</h1>
            <p class="subtitle">安全演示平台</p>
            
            {$errors_html}
            
            <form method="POST" action="auth.php?action=login">
                <div class="form-group">
                    <label for="username">用户名</label>
                    <input type="text" id="username" name="username" required>
                </div>
                
                <div class="form-group">
                    <label for="password">密码</label>
                    <div class="password-wrapper">
                        <input type="password" id="password" name="password" required>
                        <button type="button" class="toggle-password" onclick="togglePassword()">👁️</button>
                    </div>
                </div>
                
                {$captcha_html}
                
                <button type="submit" class="login-btn">登 录</button>
            </form>
            
            <div class="links">
                <a href="auth.php?action=register">用户注册</a>
                <a href="auth.php?action=forgot">忘记密码？</a>
            </div>
            
            <button class="mode-toggle" onclick="window.location.href='toggle_mode.php'">
                {$security_mode ? '切换到漏洞模式' : '切换到防护模式'}
            </button>
            
            <div class="links" style="margin-top: 15px;">
                <a href="index.html">返回首页</a>
            </div>
        </div>
    </div>
    <script src="static/js/script.js"></script>
</body>
</html>
HTML;
}

function getRegisterForm() {
    $errors = $_SESSION['errors'] ?? [];
    unset($_SESSION['errors']);
    
    $errors_html = '';
    foreach ($errors as $error) {
        $errors_html .= '<div class="alert danger">' . htmlspecialchars($error) . '</div>';
    }
    
    return <<<HTML
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>注册 - 超市管理系统</title>
    <link rel="stylesheet" href="static/css/style.css">
</head>
<body>
    <div class="container">
        <div class="login-box">
            <h1>用户注册</h1>
            <p class="subtitle">创建新账户</p>
            
            {$errors_html}
            
            <form method="POST" action="auth.php?action=register">
                <div class="form-group">
                    <label for="username">用户名</label>
                    <input type="text" id="username" name="username" required>
                </div>
                
                <div class="form-group">
                    <label for="email">邮箱</label>
                    <input type="email" id="email" name="email" required>
                </div>
                
                <div class="form-group">
                    <label for="password">密码</label>
                    <div class="password-wrapper">
                        <input type="password" id="password" name="password" required oninput="checkPasswordStrength()">
                        <button type="button" class="toggle-password" onclick="togglePassword('password')">👁️</button>
                    </div>
                    <div class="password-strength">
                        <div class="strength-bar">
                            <div id="strength-fill"></div>
                        </div>
                        <span id="strength-text"></span>
                    </div>
                </div>
                
                <div class="password-rules">
                    <h4>密码规则：</h4>
                    <ul>
                        <li>✓ 长度至少8位</li>
                        <li>✓ 包含大小写字母</li>
                        <li>✓ 包含数字</li>
                        <li>✓ 包含特殊字符</li>
                    </ul>
                </div>
                
                <button type="submit" class="login-btn">注 册</button>
            </form>
            
            <div class="links">
                <a href="auth.php?action=login">返回登录</a>
            </div>
        </div>
    </div>
    <script src="static/js/script.js"></script>
</body>
</html>
HTML;
}

function getForgotForm($security_mode) {
    $info = $_SESSION['info'] ?? '';
    unset($_SESSION['info']);
    $errors = $_SESSION['errors'] ?? [];
    unset($_SESSION['errors']);
    
    $info_html = $info ? '<div class="alert info">' . $info . '</div>' : '';
    $errors_html = '';
    foreach ($errors as $error) {
        $errors_html .= '<div class="alert danger">' . htmlspecialchars($error) . '</div>';
    }
    
    $mode_notice = $security_mode ? 
        '<div class="secure-box">🔒 <strong>防护模式：</strong>重置令牌为32位随机字符串</div>' :
        '<div class="warning-box">⚠️ <strong>漏洞模式：</strong>重置令牌为6位数字，易被破解</div>';
    
    return <<<HTML
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>忘记密码 - 超市管理系统</title>
    <link rel="stylesheet" href="static/css/style.css">
</head>
<body>
    <div class="container">
        <div class="loginbox">
            <h1>忘记密码</h1>
            <p class="subtitle">输入邮箱获取重置链接</p>
            
            {$mode_notice}
            {$info_html}
            {$errors_html}
            
            <form method="POST" action="auth.php?action=forgot">
                <div class="formgroup">
                    <label for="email">邮箱地址</label>
                    <input type="email" id="email" name="email" placeholder="请输入注册邮箱" required>
                </div>
                
                <button type="submit" class="login-btn">获取重置链接</button>
            </form>
            
            <div class="links">
                <a href="auth.php?action=login">返回登录</a>
                <a href="auth.php?action=register">用户注册</a>
            </div>
        </div>
    </div>
    <script src="static/js/script.js"></script>
</body>
</html>
HTML;
}

function getResetForm($token, $username) {
    $errors = $_SESSION['errors'] ?? [];
    unset($_SESSION['errors']);
    
    $errors_html = '';
    foreach ($errors as $error) {
        $errors_html .= '<div class="alert danger">' . htmlspecialchars($error) . '</div>';
    }
    
    return <<<HTML
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>重置密码 - 超市管理系统</title>
    <link rel="stylesheet" href="static/css/style.css">
</head>
<body>
    <div class="container">
        <div class="login-box">
            <h1>重置密码</h1>
            <p class="subtitle">为用户 {$username} 设置新密码</p>
            
            {$errors_html}
            
            <form method="POST" action="auth.php?action=reset&token={$token}">
                <div class="form-group">
                    <label for="password">新密码</label>
                    <div class="password-wrapper">
                        <input type="password" id="password" name="password" required oninput="checkPasswordStrength()">
                        <button type="button" class="toggle-password" onclick="togglePassword('password')">👁️</button>
                    </div>
                    <div class="password-strength">
                        <div class="strength-bar">
                            <div id="strength-fill"></div>
                        </div>
                        <span id="strength-text"></span>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="confirm_password">确认密码</label>
                    <input type="password" id="confirm_password" name="confirm_password" required>
                </div>
                
                <button type="submit" class="login-btn">重置密码</button>
            </form>
            
            <div class="links">
                <a href="auth.php?action=login">返回登录</a>
            </div>
        </div>
    </div>
    <script src="static/js/script.js"></script>
</body>
</html>
HTML;
}
?>