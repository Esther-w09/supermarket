<?php
session_start();

header('Content-Type: image/png');

$width = 100;
$height = 40;
$image = imagecreatetruecolor($width, $height);

$bg_color = imagecolorallocate($image, 240, 240, 240);
imagefill($image, 0, 0, $bg_color);

$chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
$captcha = '';
for ($i = 0; $i < 4; $i++) {
    $captcha .= $chars[rand(0, strlen($chars) - 1)];
}

$_SESSION['captcha'] = $captcha;

for ($i = 0; $i < 50; $i++) {
    $dot_color = imagecolorallocate($image, rand(0, 200), rand(0, 200), rand(0, 200));
    imagesetpixel($image, rand(0, $width), rand(0, $height), $dot_color);
}

for ($i = 0; $i < 3; $i++) {
    $line_color = imagecolorallocate($image, rand(100, 200), rand(100, 200), rand(100, 200));
    imageline($image, rand(0, $width), rand(0, $height), rand(0, $width), rand(0, $height), $line_color);
}

for ($i = 0; $i < 4; $i++) {
    $text_color = imagecolorallocate($image, rand(0, 150), rand(0, 150), rand(0, 150));
    imagestring($image, 5, 20 + $i * 20, 10, $captcha[$i], $text_color);
}

imagepng($image);
imagedestroy($image);
?>