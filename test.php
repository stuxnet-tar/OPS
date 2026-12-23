<?php
header('Content-Type: application/json');

$dataFile = __DIR__ . '/../data/library.json';

if (!file_exists($dataFile)) {
    echo json_encode([
        "success" => false,
        "error" => "library.json not found"
    ]);
    exit;
}

echo json_encode([
    "success" => true,
    "message" => "API is working",
    "data_file" => "library.json",
    "library" => json_decode(file_get_contents($dataFile), true)
]);
?>