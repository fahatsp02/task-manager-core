<?php

declare(strict_types=1);
require dirname(__DIR__) . '/vendor/autoload.php';
use TaskManager\Core\Database;
use TaskManager\Core\Env;

Env::load(dirname(__DIR__) . '/.env');
$pdo = Database::connection();
$sql = file_get_contents(__DIR__ . '/migrations/001_create_schema.sql');
foreach (array_filter(array_map('trim', explode(';', $sql))) as $statement) {
    $pdo->exec($statement);
}
echo "Database migrations completed.\n";
