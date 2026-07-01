-- ============================================================
-- iTECH Contrataciones - Sistema de Colaboradores
-- Importar en http://127.0.0.1/phpmyadmin/
-- ============================================================

CREATE DATABASE IF NOT EXISTS itech_colaboradores
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE itech_colaboradores;

-- ---------- Catálogos ----------

CREATE TABLE cat_rutas (
    id_ruta INT AUTO_INCREMENT PRIMARY KEY,
    nombre_ruta VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE cat_tipos_planilla (
    id_planilla INT AUTO_INCREMENT PRIMARY KEY,
    nombre_planilla VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE cat_ocupaciones (
    id_ocupacion INT AUTO_INCREMENT PRIMARY KEY,
    nombre_ocupacion VARCHAR(80) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- ---------- Colaborador ----------
-- id_colaborador es el "Código de Empleado" autonumérico. El perfil
-- laboral se vincula por este Id, NUNCA por el número de identidad.

CREATE TABLE colaboradores (
    id_colaborador INT AUTO_INCREMENT PRIMARY KEY,
    num_identidad VARCHAR(20) NOT NULL UNIQUE,
    nombre VARCHAR(100) NOT NULL,
    apellido VARCHAR(100) NOT NULL,
    edad TINYINT UNSIGNED NOT NULL,
    tipo_sangre ENUM('O+','O-','A+','A-','B+','B-','AB+','AB-') NOT NULL,
    sexo ENUM('M','F','Otro') NOT NULL,
    nacionalidad VARCHAR(80) NOT NULL,
    id_ruta INT NOT NULL,
    correo VARCHAR(150) NOT NULL UNIQUE,
    celular VARCHAR(20) NOT NULL UNIQUE,
    empleado_activo TINYINT(1) NOT NULL DEFAULT 1,
    motivo_baja VARCHAR(255) NULL,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_colaborador_ruta FOREIGN KEY (id_ruta)
        REFERENCES cat_rutas(id_ruta) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ---------- Perfil Laboral (historial de cargos) ----------
-- Cada fila es un cargo. Al promover, se crea una fila nueva con
-- cargo_activo = 1 y se pone la fila anterior en cargo_activo = 0.
-- Si el colaborador causa baja, se cierra el cargo actual con
-- fecha_fin y se desactiva al colaborador (empleado_activo = 0).

CREATE TABLE perfiles_laborales (
    id_perfil INT AUTO_INCREMENT PRIMARY KEY,
    id_colaborador INT NOT NULL,
    id_ocupacion INT NOT NULL,
    id_planilla INT NOT NULL,
    salario DECIMAL(10,2) NOT NULL,
    fecha_inicio DATE NOT NULL,
    fecha_fin DATE NULL,
    cargo_activo TINYINT(1) NOT NULL DEFAULT 1,
    hash_datos VARCHAR(64) NOT NULL,
    firma_digital TEXT NOT NULL,
    CONSTRAINT fk_perfil_colaborador FOREIGN KEY (id_colaborador)
        REFERENCES colaboradores(id_colaborador) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_perfil_ocupacion FOREIGN KEY (id_ocupacion)
        REFERENCES cat_ocupaciones(id_ocupacion) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_perfil_planilla FOREIGN KEY (id_planilla)
        REFERENCES cat_tipos_planilla(id_planilla) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ---------- Datos semilla ----------

INSERT INTO cat_rutas (nombre_ruta) VALUES
('Panamá Este'), ('Panamá Oeste'), ('Panamá Norte');

-- 4 tipos de planilla (el punto 16 de la rúbrica menciona códigos 1-4)
INSERT INTO cat_tipos_planilla (nombre_planilla) VALUES
('Permanente'), ('Eventual'), ('Interino'), ('Por Contrato');

INSERT INTO cat_ocupaciones (nombre_ocupacion) VALUES
('Secretaria'), ('Albañil'), ('Ingeniero'), ('Contador'),
('Supervisor de Obra'), ('Operario'), ('Chofer'), ('Auxiliar Administrativo'),
('Técnico Electricista'), ('Recursos Humanos');