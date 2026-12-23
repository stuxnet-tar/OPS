<?php

header('Content-Type: application/json');

$dataFile = __DIR__ . '/../data/library.json';

if (!file_exists($dataFile)) {
    http_response_code(404);
    echo json_encode([
        'success' => false,
        'error' => 'library.json not found'
    ]);
    exit;
}

$content = file_get_contents($dataFile);
$data = json_decode($content, true);

if (!is_array($data)) {
    $data = [];
}

echo json_encode([
    'success' => true,
    'files' => $data
]);
?>