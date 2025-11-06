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

// قراءة العقارات المقبولة
 $propertiesFile = 'data/properties.json';
 $properties = [];

if (file_exists($propertiesFile)) {
    $json = file_get_contents($propertiesFile);
    $properties = json_decode($json, true) ?: [];
}

// البحث عن العقار وحذفه
 $propertyIndex = array_search($propertyId, array_column($properties, 'id'));
if ($propertyIndex === false) {
    echo json_encode(['success' => false, 'message' => 'العقار غير موجود']);
    exit;
}

array_splice($properties, $propertyIndex, 1);
file_put_contents($propertiesFile, json_encode($properties, JSON_PRETTY_PRINT));

echo json_encode(['success' => true]);
?>