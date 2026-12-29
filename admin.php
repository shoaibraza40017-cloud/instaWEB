<?php
declare(strict_types=1);
require __DIR__ . '/config.php';
session_start();
header('Content-Type: application/json; charset=utf-8');

$action = $_POST['action'] ?? $_GET['action'] ?? '';

if ($action === 'login') {
    $p = (string)($_POST['password'] ?? '');
    if (hash_equals(ADMIN_PASS, $p)) {
        $_SESSION['admin'] = true;
        echo json_encode(['ok' => true]);
    } else {
        echo json_encode(['ok' => false, 'message' => 'Password galat hai']);
    }
    exit;
}

if ($action === 'logout') {
    session_destroy();
    echo json_encode(['ok' => true]);
    exit;
}

if (empty($_SESSION['admin'])) {
    http_response_code(401);
    echo json_encode(['ok' => false, 'message' => 'Pehle admin login karo']);
    exit;
}

if ($action === 'list') {
    echo json_encode(['ok' => true, 'items' => array_reverse(read_logins())]);
    exit;
}

if ($action === 'delete') {
    $id = (string)($_POST['id'] ?? '');
    $rows = array_values(array_filter(read_logins(), function ($r) use ($id) {
        return ($r['id'] ?? '') !== $id;
    }));
    write_logins($rows);
    echo json_encode(['ok' => true]);
    exit;
}

if ($action === 'clear') {
    write_logins([]);
    echo json_encode(['ok' => true]);
    exit;
}

echo json_encode(['ok' => false, 'message' => 'Action galat hai']);