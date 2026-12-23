<?php

header('Content-Type: application/json');

$dataFile = __DIR__ . '/../data/vault.json';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);

    echo json_encode([
        'success' => false,
        'error' => 'POST request required'
    ]);

    exit;
}

$input = file_get_contents('php://input');
$vault = json_decode($input, true);

if (!is_array($vault)) {
    http_response_code(400);

    echo json_encode([
        'success' => false,
        'error' => 'Invalid vault JSON'
    ]);

    exit;
}

$json = json_encode(
    $vault,
    JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES
);

if ($json === false) {
    http_response_code(500);

    echo json_encode([
        'success' => false,
        'error' => 'Failed to encode vault'
    ]);

    exit;
}

if (file_put_contents($dataFile, $json, LOCK_EX) === false) {
    http_response_code(500);

    echo json_encode([
        'success' => false,
        'error' => 'Failed to write vault.json'
    ]);

    exit;
}

echo json_encode([
    'success' => true,
    'message' => 'Encrypted vault saved successfully',
    'updatedAt' => $vault['updatedAt'] ?? null
]);
?>