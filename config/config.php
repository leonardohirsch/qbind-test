<?php
return [
    'db' => [
        'dsn' => 'mysql:host=localhost;dbname=vat;charset=utf8mb4',
        'user' => 'root',
        'pass' => '',
        'options' => [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        ],
    ],

    'upload' => [
        'dir' => __DIR__ . '/../public/uploads',
        'allowed_extensions' => ['csv'],
        'allowed_mimes' => ['text/plain', 'text/csv', 'application/csv', 'application/vnd.ms-excel'],
    ],
];
