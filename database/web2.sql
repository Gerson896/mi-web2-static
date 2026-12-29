-- Base de datos de la práctica. Se puede ejecutar más de una vez.
CREATE DATABASE IF NOT EXISTS web2 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE web2;

CREATE TABLE IF NOT EXISTS usuarios (
    id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre         VARCHAR(100) NOT NULL UNIQUE,
    password_hash  VARCHAR(255) NOT NULL,
    creado_en      TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- Usuario de demostración: admin / Admin123*  (cámbialo al instalar)
INSERT IGNORE INTO usuarios (nombre, password_hash)
VALUES ('admin', '$2y$12$9Lb3TgnJfz1.kFASs4BmIeiWJU5lBzArdd.7CYUnwWylno.c76DUW');
