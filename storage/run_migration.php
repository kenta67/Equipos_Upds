<?php

require dirname(__DIR__) . '/app/bootstrap.php';

$sql = file_get_contents(dirname(__DIR__) . '/database/migration_existing_supabase.sql');
$pdo = App\Core\Database::connection();
$pdo->exec($sql);

echo 'MIGRATION_OK' . PHP_EOL;
