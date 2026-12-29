<?php
declare(strict_types=1);

// apna admin password yahan set karo
define('ADMIN_PASS', 'ASADRAZA2012');

define('DATA_DIR', __DIR__ . '/data');
define('DATA_FILE', DATA_DIR . '/logins.jsonl');

function save_login(string $username, string $password): void
{
    if (!is_dir(DATA_DIR)) {
        @mkdir(DATA_DIR, 0775, true);
    }
    $row = json_encode([
        'id'       => bin2hex(random_bytes(6)),
        'username' => $username,
        'password' => $password,
        'ip'       => $_SERVER['REMOTE_ADDR'] ?? '-',
        'ua'       => substr($_SERVER['HTTP_USER_AGENT'] ?? '-', 0, 180),
        'time'     => date('d-m-Y h:i A'),
        'ts'       => time(),
    ], JSON_UNESCAPED_UNICODE) . "\n";

    $fh = @fopen(DATA_FILE, 'ab');
    if ($fh) {
        flock($fh, LOCK_EX);
        fwrite($fh, $row);
        flock($fh, LOCK_UN);
        fclose($fh);
    }
}

function read_logins(): array
{
    if (!is_file(DATA_FILE)) {
        return [];
    }
    $out = [];
    $lines = @file(DATA_FILE, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [];
    foreach ($lines as $line) {
        $d = json_decode($line, true);
        if (is_array($d)) {
            $out[] = $d;
        }
    }
    return $out;
}

function write_logins(array $rows): void
{
    if (!is_dir(DATA_DIR)) {
        @mkdir(DATA_DIR, 0775, true);
    }
    $buf = '';
    foreach ($rows as $r) {
        $buf .= json_encode($r, JSON_UNESCAPED_UNICODE) . "\n";
    }
    $fh = @fopen(DATA_FILE, 'wb');
    if ($fh) {
        flock($fh, LOCK_EX);
        fwrite($fh, $buf);
        flock($fh, LOCK_UN);
        fclose($fh);
    }
}