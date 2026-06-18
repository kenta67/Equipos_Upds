# Gestion de Incidentes UPDS

Aplicacion PHP 8+ con PDO, sesiones PHP, Bootstrap 5 y PostgreSQL/Supabase para centralizar el reporte y seguimiento de incidentes.

## Estructura

- `public/`: punto de entrada web.
- `app/Core`: conexion, autenticacion y helpers base.
- `app/Controllers`: flujo de login, dashboard e incidentes.
- `app/Models`: consultas PDO hacia Supabase.
- `app/Views`: pantallas HTML con Bootstrap.
- `database`: esquema y migraciones SQL.

## Configuracion

1. Copia `.env.example` como `.env`.
2. Completa los datos de conexion de Supabase.
3. Ejecuta en Supabase SQL Editor:
   - `database/schema.sql` si vas a crear la base desde cero.
   - `database/migration_existing_supabase.sql` si ya creaste las tablas con tu SQL inicial.

## Usuarios de prueba

La migracion crea estos usuarios si no existen:

- `operador@upds.edu.bo` / `123456`
- `coordinador@upds.edu.bo` / `123456`

## Ejecutar localmente

```bash
php -S localhost:8000 -t public
```

Luego abre `http://localhost:8000`.
