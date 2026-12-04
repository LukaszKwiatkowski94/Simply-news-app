<?php

declare(strict_types=1);

require __DIR__ . '/../config/env.php';

$database = getenv('DB_NAME') ?: 'simplyNewsDB';
$user = getenv('DB_USER') ?: 'simplynews';
$password = getenv('DB_PASS') ?: '';

if (!preg_match('/^[A-Za-z0-9_]+$/', $database)) {
    fwrite(STDERR, "DB_NAME may contain only letters, numbers, and underscores.\n");
    exit(1);
}

$pdo = new PDO('mysql:unix_socket=/var/run/mysqld/mysqld.sock', 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
]);

$databaseIdentifier = '`' . $database . '`';
$account = $pdo->quote($user) . "@'localhost'";
$quotedPassword = $pdo->quote($password);

$pdo->exec("CREATE DATABASE IF NOT EXISTS {$databaseIdentifier} CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci");
$pdo->exec("CREATE USER IF NOT EXISTS {$account} IDENTIFIED BY {$quotedPassword}");
$pdo->exec("ALTER USER {$account} IDENTIFIED BY {$quotedPassword}");
$pdo->exec("GRANT ALL PRIVILEGES ON {$databaseIdentifier}.* TO {$account}");