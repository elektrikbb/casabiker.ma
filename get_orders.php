<?php
define('API_SECRET_HASH', 'e9a77d419fe244ecf45eed1abeea8e45f4721de2f55017e9b1bb75d71135d969');

$clientKey = $_SERVER['HTTP_X_API_KEY'] ?? '';

header('Content-Type: application/json; charset=utf-8');

if (!hash_equals(API_SECRET_HASH, hash('sha256', $clientKey))) {
    http_response_code(404);
    echo json_encode(['orders' => []]);
    exit;
}

$file = __DIR__ . '/orders.txt';
$orders = [];

if (file_exists($file)) {
    $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $parts = explode('|', $line, 2);
        if (count($parts) === 2) {
            $hash = $parts[0];
            $data = json_decode($parts[1], true);
            if ($data) {
                $data['hash'] = $hash;
                $orders[] = $data;
            }
        }
    }
}

echo json_encode(['orders' => $orders]);
?>