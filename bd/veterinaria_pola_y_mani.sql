-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 24-11-2026 a las 22:03:01
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `veterinaria_pola_y_mani`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cita`
--

CREATE TABLE `cita` (
  `ID_Cita` int(11) NOT NULL,
  `ID_Mascota` int(11) NOT NULL,
  `ID_Dueno` int(11) NOT NULL,
  `Fecha` date DEFAULT NULL,
  `Hora` varchar(20) DEFAULT NULL,
  `Estado` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `cita`
--

INSERT INTO `cita` (`ID_Cita`, `ID_Mascota`, `ID_Dueno`, `Fecha`, `Hora`, `Estado`) VALUES
(10000000, 10000000, 10000000, '2026-11-25', '09:00', 'Pendiente'),
(10000001, 10000001, 10000001, '2026-11-25', '10:00', 'Confirmada'),
(10000002, 10000002, 10000002, '2026-11-26', '11:30', 'Pendiente'),
(10000003, 10000003, 10000003, '2026-11-26', '12:00', 'Confirmada'),
(10000004, 10000004, 10000004, '2026-11-27', '09:30', 'Completada'),
(10000005, 10000005, 10000005, '2026-11-27', '13:00', 'Pendiente'),
(10000006, 10000006, 10000006, '2026-11-28', '10:30', 'Cancelada'),
(10000007, 10000007, 10000007, '2026-11-28', '15:00', 'Confirmada'),
(10000008, 10000008, 10000008, '2026-11-29', '16:00', 'Pendiente'),
(10000009, 10000009, 10000009, '2026-11-30', '17:00', 'Confirmada');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `dueno`
--

CREATE TABLE `dueno` (
  `ID_Dueno` int(11) NOT NULL,
  `Nombre` varchar(100) NOT NULL,
  `Apellidos` varchar(150) NOT NULL,
  `Edad` tinyint(3) UNSIGNED DEFAULT NULL,
  `Telefono` varchar(20) DEFAULT NULL,
  `CorreoElectronico` varchar(254) DEFAULT NULL,
  `Direccion` varchar(255) DEFAULT NULL,
  `Ciudad` varchar(100) DEFAULT NULL,
  `FechaDeInscripcion` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `dueno`
--
--Datos ficticios de dueños de mascotas
INSERT INTO `dueno` (`ID_Dueno`, `Nombre`, `Apellidos`, `Edad`, `Telefono`, `CorreoElectronico`, `Direccion`, `Ciudad`, `FechaDeInscripcion`) VALUES
(10000000, 'Carlos', 'García López', 35, '5551234567', 'carlos.ejemplo@mail.com', 'Av. Ejemplo 123', 'Ciudad de México', '2024-01-15'),
(10000001, 'María', 'Rodríguez Pérez', 28, '5552345678', 'maria.ejemplo@mail.com', 'Calle Example 45', 'Guadalajara', '2024-02-10'),
(10000002, 'José', 'Martínez Sánchez', 42, '5553456789', 'jose.ejemplo@mail.com', 'Av. Papaya 89', 'Monterrey', '2024-03-05'),
(10000003, 'Ana', 'López Hernández', 31, '5554567890', 'ana.ejemplo@mail.com', 'Calle Cerretianos 56', 'Puebla', '2024-03-20'),
(10000004, 'Luis', 'González Ramírez', 25, '5555678901', 'luis.ejemplo@mail.com', 'Av. Holasoyjavier 78', 'Querétaro', '2024-04-12'),
(10000005, 'Laura', 'Hernández Torres', 39, '5556789012', 'laura.ejemplo@mail.com', 'Calle Orcosz 90', 'Mérida', '2024-05-18'),
(10000006, 'Pedro', 'Sánchez Flores', 45, '5557890123', 'pedro.ejemplo@mail.com', 'Av. RubberDucky 234', 'Toluca', '2024-06-22'),
(10000007, 'Sofía', 'Ramírez Díaz', 27, '5558901234', 'sofia.ejemplo@mail.com', 'Calle KasaneTeto 67', 'León', '2024-07-14'),
(10000008, 'Miguel', 'Torres Castro', 33, '5559012345', 'miguel.ejemplo@mail.com', 'Av. Shrek 345', 'Cancún', '2024-08-09'),
(10000009, 'Valentina', 'Flores Morales', 29, '5550123456', 'valentina.ejemplo@mail.com', 'Calle nosequemasinventarxd 12', 'Tijuana', '2024-09-01');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `mascota`
--

CREATE TABLE `mascota` (
  `ID_Mascota` int(11) NOT NULL,
  `ID_Dueno` int(11) NOT NULL,
  `Nombre` varchar(100) NOT NULL,
  `Genero` varchar(20) DEFAULT NULL,
  `Especie` varchar(50) DEFAULT NULL,
  `Raza` varchar(100) DEFAULT NULL,
  `Peso` decimal(6,2) DEFAULT NULL,
  `FechaDeNacimiento` date DEFAULT NULL,
  `Estado` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `mascota`
--

INSERT INTO `mascota` (`ID_Mascota`, `ID_Dueno`, `Nombre`, `Genero`, `Especie`, `Raza`, `Peso`, `FechaDeNacimiento`, `Estado`) VALUES
(10000000, 10000000, 'Max', 'Macho', 'Perro', 'Labrador', 28.50, '2020-05-12', 'Activo'),
(10000001, 10000001, 'Luna', 'Hembra', 'Gato', 'Persa', 4.20, '2021-08-20', 'Activo'),
(10000002, 10000002, 'Rocky', 'Macho', 'Perro', 'Pastor Alemán', 32.80, '2019-03-15', 'Activo'),
(10000003, 10000003, 'Mia', 'Hembra', 'Gato', 'Siamés', 3.80, '2022-01-10', 'Activo'),
(10000004, 10000004, 'Toby', 'Macho', 'Perro', 'Chihuahua', 2.50, '2023-06-05', 'Activo'),
(10000005, 10000005, 'Nala', 'Hembra', 'Perro', 'Golden Retriever', 25.60, '2020-11-18', 'Activo'),
(10000006, 10000006, 'Coco', 'Macho', 'Conejo', 'Mini Lop', 1.90, '2022-07-22', 'Activo'),
(10000007, 10000007, 'Bella', 'Hembra', 'Perro', 'Poodle', 6.30, '2021-04-30', 'Activo'),
(10000008, 10000008, 'Simba', 'Macho', 'Gato', 'Bengalí', 5.10, '2020-09-14', 'Activo'),
(10000009, 10000009, 'Kira', 'Hembra', 'Perro', 'Husky Siberiano', 22.40, '2019-12-25', 'Activo');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `cita`
--
ALTER TABLE `cita`
  ADD PRIMARY KEY (`ID_Cita`),
  ADD KEY `FK_Cita_Mascota` (`ID_Mascota`),
  ADD KEY `FK_Cita_Dueno` (`ID_Dueno`);

--
-- Indices de la tabla `dueno`
--
ALTER TABLE `dueno`
  ADD PRIMARY KEY (`ID_Dueno`);

--
-- Indices de la tabla `mascota`
--
ALTER TABLE `mascota`
  ADD PRIMARY KEY (`ID_Mascota`),
  ADD KEY `FK_Mascota_Dueno` (`ID_Dueno`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `cita`
--
ALTER TABLE `cita`
  MODIFY `ID_Cita` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10000010;

--
-- AUTO_INCREMENT de la tabla `dueno`
--
ALTER TABLE `dueno`
  MODIFY `ID_Dueno` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10000010;

--
-- AUTO_INCREMENT de la tabla `mascota`
--
ALTER TABLE `mascota`
  MODIFY `ID_Mascota` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10000010;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `cita`
--
ALTER TABLE `cita`
  ADD CONSTRAINT `FK_Cita_Dueno` FOREIGN KEY (`ID_Dueno`) REFERENCES `dueno` (`ID_Dueno`),
  ADD CONSTRAINT `FK_Cita_Mascota` FOREIGN KEY (`ID_Mascota`) REFERENCES `mascota` (`ID_Mascota`);

--
-- Filtros para la tabla `mascota`
--
ALTER TABLE `mascota`
  ADD CONSTRAINT `FK_Mascota_Dueno` FOREIGN KEY (`ID_Dueno`) REFERENCES `dueno` (`ID_Dueno`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
