<?php

$dataFile = __DIR__ . '/../data/library.json';

$testData = [
    [
        'name' => 'SERVER TEST',
        'filename' => 'server-test.txt',
        'path' => '/materials/server-test.txt',
        'type' => 'OTHER',
        'category' => 'Test'
    ]
];

$json = json_encode(
    $testData,
    JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES
);

if (file_put_contents($dataFile, $json, LOCK_EX) === false) {
    echo 'WRITE FAILED';
    exit;
}

echo 'WRITE SUCCESS';
?>