-- Ejecutar si ya creaste las tablas con el SQL inicial compartido.
-- Agrega los campos requeridos por la gestion de incidentes y datos semilla.

CREATE EXTENSION IF NOT EXISTS pgcrypto;

ALTER TABLE usuarios
ALTER COLUMN password TYPE VARCHAR(255);

ALTER TABLE incidentes
ADD COLUMN IF NOT EXISTS tipo_incidente VARCHAR(80) NOT NULL DEFAULT 'General';

ALTER TABLE incidentes
ADD COLUMN IF NOT EXISTS fecha_hora TIMESTAMPTZ NOT NULL DEFAULT NOW();

CREATE UNIQUE INDEX IF NOT EXISTS roles_nombre_unique ON roles (nombre);
CREATE UNIQUE INDEX IF NOT EXISTS estados_nombre_unique ON estados (nombre);
CREATE UNIQUE INDEX IF NOT EXISTS usuarios_email_unique ON usuarios (email);

INSERT INTO roles (nombre)
VALUES ('Operador'), ('Coordinador')
ON CONFLICT (nombre) DO NOTHING;

INSERT INTO estados (nombre)
VALUES ('Pendiente'), ('En proceso'), ('Resuelto')
ON CONFLICT (nombre) DO NOTHING;

INSERT INTO usuarios (nombre, email, password, rol_id)
SELECT 'Operador UPDS', 'operador@upds.edu.bo', crypt('123456', gen_salt('bf')), r.id
FROM roles r
WHERE r.nombre = 'Operador'
ON CONFLICT (email) DO NOTHING;

INSERT INTO usuarios (nombre, email, password, rol_id)
SELECT 'Coordinador UPDS', 'coordinador@upds.edu.bo', crypt('123456', gen_salt('bf')), r.id
FROM roles r
WHERE r.nombre = 'Coordinador'
ON CONFLICT (email) DO NOTHING;
