<?php
session_start();

// 生成验证码
$chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
$captcha_text = '';
for ($i = 0; $i < 4; $i++) {
    $captcha_text .= $chars[rand(0, strlen($chars) - 1)];
}

// 保存到会话
$_SESSION['captcha'] = $captcha_text;

// 创建图片
$width = 120;
$height = 40;
$image = imagecreate($width, $height);

// 背景色
$bg_color = imagecolorallocate($image, 255, 255, 255);

// 文字颜色
$text_color = imagecolorallocate($image, 0, 0, 0);

// 添加文字
imagestring($image, 5, 20, 12, $captcha_text, $text_color);

// 添加干扰线
for ($i = 0; $i < 3; $i++) {
    $line_color = imagecolorallocate($image, rand(0, 200), rand(0, 200), rand(0, 200));
    imageline($image, rand(0, $width), rand(0, $height), rand(0, $width), rand(0, $height), $line_color);
}

// 添加噪点
for ($i = 0; $i < 50; $i++) {
    imagesetpixel($image, rand(0, $width), rand(0, $height), $line_color);
}

// 输出图片
header('Content-Type: image/png');
imagepng($image);
imagedestroy($image);
?>