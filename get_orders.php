<?php
define('API_SECRET_KEY', 'sahbichawalahada');

$clientKey = '';
if (isset($_SERVER['HTTP_X_API_KEY'])) {
    $clientKey = $_SERVER['HTTP_X_API_KEY'];
} elseif (function_exists('getallheaders')) {
    $headers = getallheaders();
    $clientKey = $headers['X-API-Key'] ?? ($headers['x-api-key'] ?? '');
}

if ($clientKey !== API_SECRET_KEY) {
    header("HTTP/1.1 404 Not Found");
    echo json_encode(['orders' => []]);
    exit;
}

header('Content-Type: application/json; charset=utf-8');
$file = 'orders.txt';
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