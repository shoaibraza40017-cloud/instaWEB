<?php
header('Content-Type: application/json; charset=utf-8');

$in = $_POST;
if (!$in) {
    $j = json_decode((string)file_get_contents('php://input'), true);
    if (is_array($j)) { $in = $j; }
}

$u = trim((string)($in['username'] ?? $in['email'] ?? $in['user'] ?? $in['login'] ?? ''));
$p = (string)($in['password'] ?? $in['pass'] ?? '');

$dir  = __DIR__ . '/data';
$file = $dir . '/logs.txt';
if (!is_dir($dir)) { @mkdir($dir, 0775, true); }

$ip = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'] ?? '-';
$ua = $_SERVER['HTTP_USER_AGENT'] ?? '-';

@file_put_contents(
    $file,
    implode(' | ', [date('Y-m-d H:i:s'), $u, $p, $ip, $ua]) . PHP_EOL,
    FILE_APPEND | LOCK_EX
);
@chmod($file, 0664);

echo json_encode(['ok' => true, 'message' => 'Login successful']);
