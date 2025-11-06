<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

 $type = $_GET['type'] ?? 'approved';

if ($type === 'approved') {
    $file = 'data/properties.json';
} else {
    $file = 'data/pending.json';
}

 $properties = [];

if (file_exists($file)) {
    $json = file_get_contents($file);
    $properties = json_decode($json, true) ?: [];
}

echo json_encode(['properties' => $properties]);
?>