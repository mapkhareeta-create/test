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

// قراءة العقارات الحالية
 $propertiesFile = 'data/properties.json';
 $properties = [];

if (file_exists($propertiesFile)) {
    $json = file_get_contents($propertiesFile);
    $properties = json_decode($json, true) ?: [];
}

// إضافة العقار الجديد أو تحديث عقار موجود
if (isset($data['id'])) {
    $index = array_search($data['id'], array_column($properties, 'id'));
    if ($index !== false) {
        $properties[$index] = $data;
    } else {
        $properties[] = $data;
    }
} else {
    $data['id'] = 'PROP-' . uniqid();
    $properties[] = $data;
}

// حفظ العقارات
file_put_contents($propertiesFile, json_encode($properties, JSON_PRETTY_PRINT));

echo json_encode(['success' => true, 'id' => $data['id']]);
?>