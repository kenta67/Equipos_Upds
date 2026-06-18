-- Ejecutar en Supabase SQL Editor si vas a crear las tablas desde cero.
-- Supabase normalmente ya usa la base "postgres"; CREATE DATABASE no es necesario alli.

CREATE EXTENSION IF NOT EXISTS pgcrypto;

CREATE TABLE IF NOT EXISTS roles (
    id INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS usuarios (
    id INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    rolid INTEGER,
    CONSTRAINT fk_usuarios_roles
        FOREIGN KEY (rolid)
        REFERENCES roles(id)
);

CREATE TABLE IF NOT EXISTS estados (
    id INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS incidentes (
    id INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    titulo VARCHAR(100) NOT NULL,
    descripcion TEXT NOT NULL,
    tipo_incidente VARCHAR(80) NOT NULL DEFAULT 'General',
    fecha_hora TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    estadoid INTEGER,
    usuarioreportadorid INTEGER,
    usuarioasignadoid INTEGER,
    CONSTRAINT fk_incidentes_estados
        FOREIGN KEY (estadoid)
        REFERENCES estados(id),
    CONSTRAINT fk_incidentes_reportador
        FOREIGN KEY (usuarioreportadorid)
        REFERENCES usuarios(id),
    CONSTRAINT fk_incidentes_asignado
        FOREIGN KEY (usuarioasignadoid)
        REFERENCES usuarios(id)
);

INSERT INTO roles (nombre)
VALUES ('Operador'), ('Coordinador')
ON CONFLICT (nombre) DO NOTHING;

INSERT INTO estados (nombre)
VALUES ('Pendiente'), ('En proceso'), ('Resuelto')
ON CONFLICT (nombre) DO NOTHING;

INSERT INTO usuarios (nombre, email, password, rolid)
SELECT 'Operador UPDS', 'operador@upds.edu.bo', crypt('123456', gen_salt('bf')), r.id
FROM roles r
WHERE r.nombre = 'Operador'
ON CONFLICT (email) DO NOTHING;

INSERT INTO usuarios (nombre, email, password, rolid)
SELECT 'Coordinador UPDS', 'coordinador@upds.edu.bo', crypt('123456', gen_salt('bf')), r.id
FROM roles r
WHERE r.nombre = 'Coordinador'
ON CONFLICT (email) DO NOTHING;
