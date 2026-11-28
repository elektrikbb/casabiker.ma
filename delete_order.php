<?php
header('Content-Type: application/json; charset=utf-8');
define('API_SECRET_KEY', 'sahbichawalahada');

// Robustly retrieve the X-API-Key header across all server environments
$clientKey = '';
if (isset($_SERVER['HTTP_X_API_KEY'])) {
    $clientKey = $_SERVER['HTTP_X_API_KEY'];
} elseif (function_exists('getallheaders')) {
    $headers = getallheaders();
    $clientKey = $headers['X-API-Key'] ?? ($headers['x-api-key'] ?? ($headers['X-Api-Key'] ?? ''));
}

// Verify Auth Header
if ($clientKey !== API_SECRET_KEY) {
    header("HTTP/1.1 404 Not Found");
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$targetHash = $input['hash'] ?? ($_POST['hash'] ?? '');

if (empty($targetHash)) {
    echo json_encode(['success' => false, 'message' => 'Missing hash parameter']);
    exit;
}

$file = 'orders.txt';
if (!file_exists($file)) {
    echo json_encode(['success' => false, 'message' => 'Database file not found']);
    exit;
}

$lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
$newLines = [];
$deleted = false;

foreach ($lines as $line) {
    $parts = explode('|', $line, 2);
    $lineHash = $parts[0] ?? '';
    
    if ($lineHash === $targetHash) {
        $deleted = true; // Skip this line to delete it
    } else {
        $newLines[] = $line;
    }
}

// Rewrite file with remaining lines
file_put_contents($file, implode(PHP_EOL, $newLines) . (count($newLines) > 0 ? PHP_EOL : ''), LOCK_EX);

if ($deleted) {
    echo json_encode(['success' => true, 'message' => 'Line deleted successfully']);
} else {
    echo json_encode(['success' => false, 'message' => 'Hash not found']);
}
?>