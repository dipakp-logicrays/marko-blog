<?php

declare(strict_types=1);

// Flat structure required by Marko\Database\Config\DatabaseConfig
// (validated keys: driver, host, port, database, username, password).
return [
    'driver'   => env('DB_CONNECTION', 'mysql'),
    'host'     => env('DB_HOST', '127.0.0.1'),
    'port'     => (int) env('DB_PORT', 3306),
    'database' => env('DB_DATABASE', 'marko_blog'),
    'username' => env('DB_USERNAME', 'root'),
    'password' => env('DB_PASSWORD', ''),
];
