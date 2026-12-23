<?php

header('Content-Type: application/json');

$dataFile = __DIR__ . '/../data/vault.json';

if (!file_exists($dataFile)) {
    echo json_encode([
        'success' => true,
        'exists' => false,
        'vault' => null
    ]);
    exit;
}

$content = file_get_contents($dataFile);

if ($content === false || trim($content) === '') {
    echo json_encode([
        'success' => true,
        'exists' => false,
        'vault' => null
    ]);
    exit;
}

$vault = json_decode($content, true);

if (!is_array($vault)) {
    http_response_code(500);

    echo json_encode([
        'success' => false,
        'error' => 'Invalid vault data on server'
    ]);
    exit;
}

echo json_encode([
    'success' => true,
    'exists' => true,
    'vault' => $vault
]);
?>