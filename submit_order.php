<?php
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['fullName'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $pack = trim($_POST['pack'] ?? '1');
    $timestamp = date('Y-m-d H:i:s');

    if (empty($fullName) || empty($city) || empty($phone)) {
        echo json_encode(['success' => false, 'message' => 'المرجو ملء جميع الحقول']);
        exit;
    }

    $orderDataString = json_encode([
        'timestamp' => $timestamp,
        'fullName' => $fullName,
        'city' => $city,
        'phone' => $phone,
        'pack' => $pack
    ], JSON_UNESCAPED_UNICODE);

    $lineHash = hash('sha256', $orderDataString);

    $lineRecord = $lineHash . "|" . $orderDataString . PHP_EOL;

    $file = 'orders.txt';
    if (file_put_contents($file, $lineRecord, FILE_APPEND | LOCK_EX) !== false) {
        echo json_encode(['success' => true, 'message' => 'تم تسجيل الطلب بنجاح']);
    } else {
        echo json_encode(['success' => false, 'message' => 'خطأ في حفظ الطلب']);
    }
    exit;
}
?>