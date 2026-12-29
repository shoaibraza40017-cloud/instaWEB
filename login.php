<?php
// Asli Instagram login API se password verify karta hai, phir file me save karta hai
declare(strict_types=1);
require __DIR__ . '/config.php';
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'message' => 'Sirf POST allowed hai']);
    exit;
}

$username = trim((string)($_POST['username'] ?? ''));
$password = (string)($_POST['password'] ?? '');

if ($username === '' || $password === '') {
    echo json_encode(['ok' => false, 'message' => 'Username aur password dono daalo']);
    exit;
}

$ua  = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36';
$jar = tempnam(sys_get_temp_dir(), 'igck');

$ch = curl_init('https://www.instagram.com/accounts/login/');
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_COOKIEJAR      => $jar,
    CURLOPT_COOKIEFILE     => $jar,
    CURLOPT_USERAGENT      => $ua,
    CURLOPT_TIMEOUT        => 20,
]);
curl_exec($ch);
curl_close($ch);

$csrf = '';
$lines = @file($jar, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [];
foreach ($lines as $line) {
    $parts = preg_split('/\t+/', $line);
    if (isset($parts[5], $parts[6]) && $parts[5] === 'csrftoken') {
        $csrf = trim($parts[6]);
        break;
    }
}

if ($csrf === '') {
    @unlink($jar);
    echo json_encode(['ok' => false, 'message' => 'Instagram se token nahi mila, thodi der baad try karo']);
    exit;
}

$enc = '#PWD_INSTAGRAM_BROWSER:0:' . time() . ':' . $password;

$ch = curl_init('https://www.instagram.com/api/v1/web/accounts/login/ajax/');
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST           => true,
    CURLOPT_POSTFIELDS     => http_build_query([
        'username'      => $username,
        'enc_password'  => $enc,
        'queryParams'   => '{}',
        'optIntoOneTap' => 'false',
    ]),
    CURLOPT_COOKIEFILE     => $jar,
    CURLOPT_COOKIEJAR      => $jar,
    CURLOPT_USERAGENT      => $ua,
    CURLOPT_TIMEOUT        => 25,
    CURLOPT_HTTPHEADER     => [
        'x-csrftoken: ' . $csrf,
        'x-ig-app-id: 936619743392459',
        'x-requested-with: XMLHttpRequest',
        'referer: https://www.instagram.com/accounts/login/',
        'origin: https://www.instagram.com',
    ],
]);
$body = curl_exec($ch);
curl_close($ch);
@unlink($jar);

if ($body === false) {
    echo json_encode(['ok' => false, 'message' => 'Instagram se connection fail hua']);
    exit;
}

$json = json_decode((string)$body, true);
if (!is_array($json)) {
    echo json_encode(['ok' => false, 'message' => 'Instagram ka reply samajh nahi aaya']);
    exit;
}

if (!empty($json['authenticated']) && $json['authenticated'] === true) {
    // yahan file me save
    save_login($username, $password);
    echo json_encode(['ok' => true, 'message' => 'Login successful']);
} elseif (isset($json['user']) && $json['user'] === false) {
    echo json_encode(['ok' => false, 'message' => 'Ye username Instagram pe exist nahi karta']);
} elseif (isset($json['checkpoint_url'])) {
    echo json_encode(['ok' => false, 'message' => 'Instagram ne security check maanga hai, app se verify karo']);
} else {
    echo json_encode(['ok' => false, 'message' => $json['message'] ?? 'Username ya password galat hai']);
}