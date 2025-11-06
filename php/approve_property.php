<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

 $data = json_decode(file_get_contents('php://input'), true);
 $propertyId = $data['id'] ?? '';

if (!$propertyId) {
    echo json_encode(['success' => false, 'message' => 'معرف العقار مطلوب']);
    exit;
}

// قراءة العقارات المعلقة
 $pendingFile = 'data/pending.json';
 $pending = [];

if (file_exists($pendingFile)) {
    $json = file_get_contents($pendingFile);
    $pending = json_decode($json, true) ?: [];
}

// البحث عن العقار ونقله إلى المقبولة
 $propertyIndex = array_search($propertyId, array_column($pending, 'id'));
if ($propertyIndex === false) {
    echo json_encode(['success' => false, 'message' => 'العقار غير موجود']);
    exit;
}

 $property = $pending[$propertyIndex];
 $property['status'] = 'approved';
 $property['createdAt'] = date('c');

// إزالة من المعلقة
array_splice($pending, $propertyIndex, 1);
file_put_contents($pendingFile, json_encode($pending, JSON_PRETTY_PRINT));

// إضافة إلى المقبولة
 $propertiesFile = 'data/properties.json';
 $properties = [];

if (file_exists($propertiesFile)) {
    $json = file_get_contents($propertiesFile);
    $properties = json_decode($json, true) ?: [];
}

 $properties[] = $property;
file_put_contents($propertiesFile, json_encode($properties, JSON_PRETTY_PRINT));

echo json_encode(['success' => true]);
?>