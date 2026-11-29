<?php
header('Content-Type: application/json; charset=utf-8');
define('API_SECRET_HASH', 'e9a77d419fe244ecf45eed1abeea8e45f4721de2f55017e9b1bb75d71135d969');

$clientKey = $_SERVER['HTTP_X_API_KEY'] ?? '';

if (!hash_equals(API_SECRET_HASH, hash('sha256', $clientKey))) {
    http_response_code(404);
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
        $deleted = true;
    } else {
        $newLines[] = $line;
    }
}

file_put_contents($file, implode(PHP_EOL, $newLines) . (count($newLines) > 0 ? PHP_EOL : ''), LOCK_EX);

if ($deleted) {
    echo json_encode(['success' => true, 'message' => 'Line deleted successfully']);
} else {
    echo json_encode(['success' => false, 'message' => 'Hash not found']);
}
?>