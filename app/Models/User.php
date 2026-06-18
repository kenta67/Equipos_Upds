<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

final class User
{
    public static function findByEmail(string $email): ?array
    {
        $sql = <<<SQL
            SELECT u.id, u.nombre, u.email, u.password, r.nombre AS rol
            FROM usuarios u
            LEFT JOIN roles r ON r.id = u.rol_id
            WHERE LOWER(u.email) = LOWER(:email)
            LIMIT 1
        SQL;

        $statement = Database::connection()->prepare($sql);
        $statement->execute(['email' => $email]);
        $user = $statement->fetch();

        return $user ?: null;
    }

    public static function validatePassword(array $user, string $password): bool
    {
        $storedPassword = (string) ($user['password'] ?? '');

        if (password_verify($password, $storedPassword)) {
            return true;
        }

        // Compatibilidad con registros antiguos creados con texto plano.
        return hash_equals($storedPassword, $password);
    }

    public static function assignableUsers(string $role = 'Docente'): array
    {
        $sql = <<<SQL
            SELECT u.id, u.nombre, u.email, COALESCE(r.nombre, 'Sin rol') AS rol
            FROM usuarios u
            LEFT JOIN roles r ON r.id = u.rol_id
            WHERE r.nombre = :role
            ORDER BY u.nombre
        SQL;

        $statement = Database::connection()->prepare($sql);
        $statement->execute(['role' => $role]);

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }
}
