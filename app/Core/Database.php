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

        if (!is_file(BASE_PATH . DIRECTORY_SEPARATOR . '.env')) {
            http_response_code(500);
            exit('No existe el archivo .env. Copia .env.example como .env y completa tus datos de Supabase.');
        }

        $host = (string) env_value('DB_HOST', 'localhost');
        $port = (string) env_value('DB_PORT', '5432');
        $database = (string) env_value('DB_NAME', 'postgres');
        $sslMode = (string) env_value('DB_SSLMODE', 'require');
        $user = (string) env_value('DB_USER');
        $password = (string) env_value('DB_PASSWORD');

        if ($host === '' || $database === '' || $user === '' || $password === '') {
            http_response_code(500);
            exit('Faltan datos en .env. Revisa DB_HOST, DB_NAME, DB_USER y DB_PASSWORD.');
        }

        $dsn = sprintf(
            'pgsql:host=%s;port=%s;dbname=%s;sslmode=%s',
            $host,
            $port,
            $database,
            $sslMode
        );

        try {
            self::$connection = new PDO($dsn, $user, $password, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (PDOException $exception) {
            http_response_code(500);
            exit('No se pudo conectar a Supabase: ' . $exception->getMessage());
        }

        return self::$connection;
    }
}
