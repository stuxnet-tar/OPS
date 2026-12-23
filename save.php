<?php

header('Content-Type: application/json');

$dataFile = __DIR__ . '/../data/library.json';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);

    echo json_encode([
        'success' => false,
        'error' => 'POST request required'
    ]);

    exit;
}

$input = file_get_contents('php://input');
$data = json_decode($input, true);

if (!is_array($data)) {
    http_response_code(400);

    echo json_encode([
        'success' => false,
        'error' => 'Invalid JSON data'
    ]);

    exit;
}

$json = json_encode(
    $data,
    JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES
);

if ($json === false) {
    http_response_code(500);

    echo json_encode([
        'success' => false,
        'error' => 'Failed to encode JSON'
    ]);

    exit;
}

if (file_put_contents($dataFile, $json, LOCK_EX) === false) {
    http_response_code(500);

    echo json_encode([
        'success' => false,
        'error' => 'Failed to write library.json'
    ]);

    exit;
}

echo json_encode([
    'success' => true,
    'message' => 'Library saved successfully',
    'count' => count($data)
]);
?>