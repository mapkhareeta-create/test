<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

 $data = json_decode(file_get_contents('php://input'), true);

if (!$data) {
    echo json_encode(['success' => false, 'message' => 'بيانات غير صالحة']);
    exit;
}

// قراءة العقارات المعلقة الحالية
 $pendingFile = 'data/pending.json';
 $pending = [];

if (file_exists($pendingFile)) {
    $json = file_get_contents($pendingFile);
    $pending = json_decode($json, true) ?: [];
}

// إضافة العقار الجديد
if (!isset($data['id'])) {
    $data['id'] = 'PROP-' . uniqid();
}
 $pending[] = $data;

// حفظ العقارات المعلقة
file_put_contents($pendingFile, json_encode($pending, JSON_PRETTY_PRINT));

echo json_encode(['success' => true, 'id' => $data['id']]);
?>