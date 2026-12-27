<?php

$vaultFile = __DIR__ . '/../data/vault.json';

$testVault = [
    'id' => 'primary',
    'format' => 'OPS-TEST',
    'version' => 1,
    'vaultId' => 'TEST-VAULT',
    'createdAt' => date('c'),
    'updatedAt' => date('c'),
    'kdf' => [
        'name' => 'TEST'
    ],
    'wrappedDek' => [
        'iv' => 'TEST',
        'ct' => 'TEST'
    ],
    'recovery' => [
        'kdf' => [
            'name' => 'TEST'
        ],
        'wrappedDek' => [
            'iv' => 'TEST',
            'ct' => 'TEST'
        ]
    ],
    'payload' => [
        'iv' => 'TEST',
        'ct' => 'TEST'
    ],
    'meta' => [
        'schema' => 1,
        'build' => 'TEST'
    ]
];

$json = json_encode(
    $testVault,
    JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES
);

if (file_put_contents($vaultFile, $json, LOCK_EX) === false) {
    echo 'WRITE FAILED';
    exit;
}

echo 'VAULT WRITE SUCCESS';
?>
