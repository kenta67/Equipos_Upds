<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Auth;
use App\Core\Database;
use PDO;

final class Incident
{
    public static function all(array $filters = []): array
    {
        $params = [];
        $where = [];

        if (!empty($filters['estado_id'])) {
            $where[] = 'i.estado_id = :estado_id';
            $params['estado_id'] = (int) $filters['estado_id'];
        }

        if (Auth::hasRole('Operador')) {
            $where[] = 'i.usuario_reportador_id = :reportador_id';
            $params['reportador_id'] = (int) Auth::user()['id'];
        }

        $whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

        $sql = <<<SQL
            SELECT
                i.id,
                i.titulo,
                i.descripcion,
                i.tipo_incidente,
                i.fecha_hora,
                i.estado_id,
                i.usuario_reportador_id,
                i.usuario_asignado_id,
                e.nombre AS estado,
                reportador.nombre AS reportador,
                asignado.nombre AS asignado
            FROM incidentes i
            LEFT JOIN estados e ON e.id = i.estado_id
            LEFT JOIN usuarios reportador ON reportador.id = i.usuario_reportador_id
            LEFT JOIN usuarios asignado ON asignado.id = i.usuario_asignado_id
            $whereSql
            ORDER BY i.fecha_hora DESC, i.id DESC
        SQL;

        $statement = Database::connection()->prepare($sql);
        $statement->execute($params);

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function recent(int $limit = 5): array
    {
        $params = ['limit' => $limit];
        $where = '';

        if (Auth::hasRole('Operador')) {
            $where = 'WHERE i.usuario_reportador_id = :reportador_id';
            $params['reportador_id'] = (int) Auth::user()['id'];
        }

        $sql = <<<SQL
            SELECT i.id, i.titulo, i.tipo_incidente, i.fecha_hora, e.nombre AS estado
            FROM incidentes i
            LEFT JOIN estados e ON e.id = i.estado_id
            $where
            ORDER BY i.fecha_hora DESC, i.id DESC
            LIMIT :limit
        SQL;

        $statement = Database::connection()->prepare($sql);
        foreach ($params as $key => $value) {
            $type = is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR;
            $statement->bindValue(':' . $key, $value, $type);
        }
        $statement->execute();

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function create(array $data): void
    {
        $pendingId = Status::idByName('Pendiente') ?? 1;

        $sql = <<<SQL
            INSERT INTO incidentes (
                titulo,
                descripcion,
                tipo_incidente,
                fecha_hora,
                estado_id,
                usuario_reportador_id,
                usuario_asignado_id
            ) VALUES (
                :titulo,
                :descripcion,
                :tipo_incidente,
                :fecha_hora,
                :estado_id,
                :usuario_reportador_id,
                NULL
            )
        SQL;

        Database::connection()->prepare($sql)->execute([
            'titulo' => $data['titulo'],
            'descripcion' => $data['descripcion'],
            'tipo_incidente' => $data['tipo_incidente'],
            'fecha_hora' => $data['fecha_hora'],
            'estado_id' => $pendingId,
            'usuario_reportador_id' => (int) Auth::user()['id'],
        ]);
    }

    public static function updateManagement(int $id, int $estadoId, ?int $assignedUserId): void
    {
        $sql = <<<SQL
            UPDATE incidentes
            SET estado_id = :estado_id,
                usuario_asignado_id = :usuario_asignado_id
            WHERE id = :id
        SQL;

        Database::connection()->prepare($sql)->execute([
            'id' => $id,
            'estado_id' => $estadoId,
            'usuario_asignado_id' => $assignedUserId,
        ]);
    }

    public static function stats(): array
    {
        $params = [];
        $where = '';

        if (Auth::hasRole('Operador')) {
            $where = 'WHERE i.usuario_reportador_id = :reportador_id';
            $params['reportador_id'] = (int) Auth::user()['id'];
        }

        $sql = <<<SQL
            SELECT COALESCE(e.nombre, 'Sin estado') AS estado, COUNT(*) AS total
            FROM incidentes i
            LEFT JOIN estados e ON e.id = i.estado_id
            $where
            GROUP BY e.nombre
            ORDER BY e.nombre
        SQL;

        $statement = Database::connection()->prepare($sql);
        $statement->execute($params);

        return $statement->fetchAll(PDO::FETCH_KEY_PAIR);
    }
}
