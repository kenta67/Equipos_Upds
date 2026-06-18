<?php

require dirname(__DIR__) . '/app/bootstrap.php';

$pdo = App\Core\Database::connection();

foreach (['usuarios', 'roles', 'estados', 'incidentes'] as $table) {
    echo '[' . $table . ']' . PHP_EOL;

    $statement = $pdo->prepare(
        "SELECT column_name
         FROM information_schema.columns
         WHERE table_schema = 'public' AND table_name = :table
         ORDER BY ordinal_position"
    );
    $statement->execute(['table' => $table]);

    foreach ($statement->fetchAll(PDO::FETCH_COLUMN) as $column) {
        echo $column . PHP_EOL;
    }
}
