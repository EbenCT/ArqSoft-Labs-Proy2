CREATE DATABASE IF NOT EXISTS salas_computo_db;
USE salas_computo_db;

-- Tabla Laboratorio (CU1 - Nivel 1)
CREATE TABLE Laboratorio (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    nombre      VARCHAR(100) NOT NULL,
    capacidad   INT NOT NULL,
    ubicacion   VARCHAR(150),
    descripcion TEXT
);

-- Tabla Docente (CU2 - Nivel 1)
CREATE TABLE Docente (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    nombre   VARCHAR(100) NOT NULL,
    apellido VARCHAR(100) NOT NULL,
    telefono VARCHAR(20),
    email    VARCHAR(100)
);

-- Tabla Tipo_Reserva (CU3 - Nivel 1)
CREATE TABLE Tipo_Reserva (
    id     INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL
);

-- Tabla Mantenimiento (CU4 - Nivel 2: FK a Laboratorio)
CREATE TABLE Mantenimiento (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    fecha           DATE NOT NULL,
    descripcion     TEXT,
    estado          VARCHAR(50) NOT NULL,
    laboratorio_id  INT NOT NULL,
    FOREIGN KEY (laboratorio_id) REFERENCES Laboratorio(id)
);

-- Tabla Reserva (CU5 - Nivel 3: Laboratorio <-> Docente muchos a muchos)
CREATE TABLE Reserva (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    fecha           DATE NOT NULL,
    hora_inicio     TIME NOT NULL,
    hora_fin        TIME NOT NULL,
    motivo          VARCHAR(200),
    laboratorio_id  INT NOT NULL,
    docente_id      INT NOT NULL,
    tipo_reserva_id INT NOT NULL,
    FOREIGN KEY (laboratorio_id)  REFERENCES Laboratorio(id),
    FOREIGN KEY (docente_id)      REFERENCES Docente(id),
    FOREIGN KEY (tipo_reserva_id) REFERENCES Tipo_Reserva(id)
);


-- =============================================
-- DATOS DE EJEMPLO
-- =============================================

INSERT INTO Laboratorio (nombre, capacidad, ubicacion, descripcion) VALUES
('Laboratorio A', 30, 'Bloque 1 - Piso 2', 'Laboratorio de programación con equipos de última generación.'),
('Laboratorio B', 25, 'Bloque 1 - Piso 3', 'Laboratorio de redes y telecomunicaciones.'),
('Laboratorio C', 40, 'Bloque 2 - Piso 1', 'Laboratorio de diseño gráfico y multimedia.'),
('Laboratorio D', 20, 'Bloque 2 - Piso 2', 'Laboratorio de base de datos y servidores.'),
('Laboratorio E', 35, 'Bloque 3 - Piso 1', 'Laboratorio de electrónica y hardware.');

INSERT INTO Docente (nombre, apellido, telefono, email) VALUES
('Carlos', 'Mendoza', '71234567', 'carlos.mendoza@uagrm.edu.bo'),
('Ana', 'Ramírez', '62345678', 'ana.ramirez@uagrm.edu.bo'),
('Luis', 'Fernández', '73456789', 'luis.fernandez@uagrm.edu.bo'),
('Patricia', 'Gómez', '64567890', 'patricia.gomez@uagrm.edu.bo'),
('Jorge', 'Salazar', '75678901', 'jorge.salazar@uagrm.edu.bo');

INSERT INTO Tipo_Reserva (nombre) VALUES
('Clase práctica'),
('Examen'),
('Tutoría'),
('Uso libre');

INSERT INTO Mantenimiento (fecha, descripcion, estado, laboratorio_id) VALUES
('2026-04-01', 'Limpieza general de equipos y ventilación.', 'Completado', 1),
('2026-04-03', 'Actualización de software en todas las máquinas.', 'Completado', 2),
('2026-04-05', 'Reparación de 3 monitores dañados.', 'En progreso', 3),
('2026-04-06', 'Instalación de nuevo cableado de red.', 'Pendiente', 4),
('2026-04-10', 'Mantenimiento preventivo de servidores.', 'Pendiente', 5);

INSERT INTO Reserva (fecha, hora_inicio, hora_fin, motivo, laboratorio_id, docente_id, tipo_reserva_id) VALUES
('2026-04-07', '08:00:00', '10:00:00', 'Clase de Programación I', 1, 1, 1),
('2026-04-07', '10:00:00', '12:00:00', 'Práctica de Redes', 2, 2, 1),
('2026-04-08', '14:00:00', '16:00:00', 'Taller de Diseño Web', 3, 3, 3),
('2026-04-09', '08:00:00', '10:00:00', 'Laboratorio de Base de Datos', 4, 4, 1),
('2026-04-09', '16:00:00', '18:00:00', 'Clase de Electrónica Digital', 5, 5, 1),
('2026-04-10', '08:00:00', '10:00:00', 'Examen Práctico de Programación II', 1, 2, 2);
