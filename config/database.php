<?php
declare(strict_types=1);

if (!defined('PH_APP_ENTRY')) {
    http_response_code(403);
    exit('Direct access is not permitted.');
}

function ph_database(): PDO
{
    static $pdo;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $config = ph_settings()['database'] ?? [];
    if (empty($config['name']) || empty($config['user'])) {
        throw new RuntimeException('Database configuration is missing.');
    }

    $host = $config['host'] ?? '127.0.0.1';
    $port = (int) ($config['port'] ?? 3306);
    $dsn = 'mysql:host=' . $host . ';port=' . $port . ';dbname=' . $config['name'] . ';charset=utf8mb4';
    $connection = new PDO($dsn, $config['user'], $config['password'] ?? '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
        PDO::ATTR_TIMEOUT => 3,
    ]);
    $connection->exec("SET time_zone = '+00:00'");
    $pdo = $connection;
    return $pdo;
}
