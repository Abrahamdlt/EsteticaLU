-- =========================================
-- Estética LU · base de datos
-- Extraordinario DAW · Proyecto 04: Citas sin empalmes
-- =========================================
-- Crea las tablas desde cero. Antes, selecciona tu base:
--   local:     CREATE DATABASE estetica_lu CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci; USE estetica_lu;
--   DomCloud:  la base que crea la receta (features: - mysql)
--
-- usuarios 1─N servicios      (cada cuenta tiene su catálogo de servicios)
-- usuarios 1─N clientes       (cada cuenta tiene sus clientes)
-- usuarios 1─N citas          (cada cuenta ve solo sus citas: AND usuario_id = ?)
-- clientes 1─N citas          (una clienta puede tener muchas citas)
-- servicios 1─N citas         (un servicio se agenda muchas veces)

SET NAMES utf8mb4;

-- Para volver a empezar (en orden inverso por las llaves foráneas)
DROP TABLE IF EXISTS citas;
DROP TABLE IF EXISTS clientes;
DROP TABLE IF EXISTS servicios;
DROP TABLE IF EXISTS usuarios;

-- Personal de la estética que usa el sistema
CREATE TABLE usuarios (
    id          INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    nombre      VARCHAR(100)  NOT NULL,
    correo      VARCHAR(150)  NOT NULL,
    contrasena  VARCHAR(255)  NOT NULL,              -- password_hash() (60+ caracteres)
    creado      DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_usuarios_correo (correo)           -- un correo = una cuenta
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Lo que ofrece la estética: cuánto dura y cuánto cuesta
CREATE TABLE servicios (
    id            INT UNSIGNED      NOT NULL AUTO_INCREMENT,
    usuario_id    INT UNSIGNED      NOT NULL,
    nombre        VARCHAR(80)       NOT NULL,
    duracion_min  SMALLINT UNSIGNED NOT NULL,        -- minutos: sirve para calcular hora_fin
    precio        DECIMAL(8,2)      NOT NULL,        -- DECIMAL, no FLOAT: el dinero no se redondea
    activo        TINYINT(1)        NOT NULL DEFAULT 1,  -- 0 = ya no se ofrece (se oculta, no se borra)
    PRIMARY KEY (id),
    UNIQUE KEY uq_servicios_nombre (usuario_id, nombre),
    CONSTRAINT fk_servicios_usuario FOREIGN KEY (usuario_id)
        REFERENCES usuarios (id) ON DELETE CASCADE,
    CONSTRAINT ck_servicios_duracion CHECK (duracion_min BETWEEN 10 AND 480),
    CONSTRAINT ck_servicios_precio   CHECK (precio >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Las personas que se atienden en la estética
CREATE TABLE clientes (
    id          INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    usuario_id  INT UNSIGNED  NOT NULL,
    nombre      VARCHAR(100)  NOT NULL,
    telefono    VARCHAR(20)   NULL,                  -- opcional
    correo      VARCHAR(150)  NULL,                  -- opcional
    notas       VARCHAR(255)  NULL,                  -- p. ej. "alergia al amoniaco"
    creado      DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY ix_clientes_nombre (usuario_id, nombre),
    CONSTRAINT fk_clientes_usuario FOREIGN KEY (usuario_id)
        REFERENCES usuarios (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Entidad principal: una cita = un cliente + un servicio en una fecha y hora
CREATE TABLE citas (
    id           INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    usuario_id   INT UNSIGNED  NOT NULL,
    cliente_id   INT UNSIGNED  NOT NULL,
    servicio_id  INT UNSIGNED  NOT NULL,
    fecha        DATE          NOT NULL,
    hora_inicio  TIME          NOT NULL,
    hora_fin     TIME          NOT NULL,             -- hora_inicio + duración del servicio (lo calcula PHP)
    precio       DECIMAL(8,2)  NOT NULL,             -- precio del momento: si el servicio sube, la cita no cambia
    estado       ENUM('pendiente','atendida','cancelada') NOT NULL DEFAULT 'pendiente',
    notas        VARCHAR(255)  NULL,
    creado       DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY ix_citas_agenda (usuario_id, fecha, hora_inicio),   -- agenda del día y revisión de empalmes
    CONSTRAINT fk_citas_usuario  FOREIGN KEY (usuario_id)
        REFERENCES usuarios (id)  ON DELETE CASCADE,
    CONSTRAINT fk_citas_cliente  FOREIGN KEY (cliente_id)
        REFERENCES clientes (id)  ON DELETE RESTRICT,       -- no se borra un cliente con historial
    CONSTRAINT fk_citas_servicio FOREIGN KEY (servicio_id)
        REFERENCES servicios (id) ON DELETE RESTRICT,       -- no se borra un servicio ya agendado
    CONSTRAINT ck_citas_horas CHECK (hora_fin > hora_inicio)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Iteración 1 (TEMPORAL): todavía no hay registro ni login, así que todo se guarda en la cuenta 1.
-- La contraseña '!' no es un hash válido: nadie puede iniciar sesión con esta cuenta.
-- En la iteración 2 se quita y cada persona usa su propia cuenta.
INSERT INTO usuarios (id, nombre, correo, contrasena)
VALUES (1, 'Cuenta temporal', 'temporal@esteticalu.test', '!');
