<?php
header('Content-Type: application/json');

$security_mode_file = __DIR__ . '/../config/security_mode.txt';
$security_mode = file_exists($security_mode_file) && trim(file_get_contents($security_mode_file)) === '1';

echo json_encode(['security_mode' => $security_mode]);
?>