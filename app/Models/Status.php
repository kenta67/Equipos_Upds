<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

final class Status
{
    public static function all(): array
    {
        return Database::connection()
            ->query('SELECT id, nombre FROM estados ORDER BY id')
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function idByName(string $name): ?int
    {
        $statement = Database::connection()->prepare('SELECT id FROM estados WHERE LOWER(nombre) = LOWER(:name) LIMIT 1');
        $statement->execute(['name' => $name]);
        $id = $statement->fetchColumn();

        return $id === false ? null : (int) $id;
    }
}
