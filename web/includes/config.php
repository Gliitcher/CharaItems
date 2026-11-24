<?php
return [
    'db' => [
        'host' => getenv('DB_HOST') ?: 'db',
        'port' => getenv('DB_PORT') ?: '3306',
        'name' => getenv('DB_NAME') ?: 'appDB',
        'user' => getenv('DB_USER') ?: 'user',
        'pass' => getenv('DB_PASS') ?: 'password',
    ],
];