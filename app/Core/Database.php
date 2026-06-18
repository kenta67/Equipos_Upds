<?php

declare(strict_types=1);

namespace App\Core;

use PDO;
use PDOException;

final class Database
{
    private static ?PDO $connection = null;

    public static function connection(): PDO
    {
        if (self::$connection instanceof PDO) {
            return self::$connection;
        }

        $host = (string) env_value('DB_HOST', 'localhost');
        $port = (string) env_value('DB_PORT', '5432');
        $database = (string) env_value('DB_NAME', 'postgres');
        $sslMode = (string) env_value('DB_SSLMODE', 'require');

        $dsn = sprintf(
            'pgsql:host=%s;port=%s;dbname=%s;sslmode=%s',
            $host,
            $port,
            $database,
            $sslMode
        );

        try {
            self::$connection = new PDO($dsn, (string) env_value('DB_USER'), (string) env_value('DB_PASSWORD'), [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (PDOException $exception) {
            http_response_code(500);
            exit('No se pudo conectar a Supabase. Revisa el archivo .env y que la extension pdo_pgsql este activa.');
        }

        return self::$connection;
    }
}
