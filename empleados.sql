-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 01-03-2026 a las 04:48:40
-- Versión del servidor: 8.0.43
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `empresa`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `empleados`
--

CREATE TABLE `empleados` (
  `id` int NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `apellido` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `puesto` varchar(100) DEFAULT NULL,
  `departamento` varchar(100) DEFAULT NULL,
  `salario` decimal(10,2) DEFAULT NULL,
  `fecha_ingreso` date DEFAULT NULL,
  `estado` varchar(50) DEFAULT NULL,
  `direccion` varchar(200) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `empleados`
--

INSERT INTO `empleados` (`id`, `nombre`, `apellido`, `email`, `telefono`, `puesto`, `departamento`, `salario`, `fecha_ingreso`, `estado`, `direccion`) VALUES
(1, 'Juan', 'Pérez', 'juan@empresa.com', '2221234567', 'Gerente', 'Ventas', 25000.00, '2020-05-10', 'Activo', 'Puebla'),
(2, 'Ana', 'López', 'ana@empresa.com', '2229876543', 'Contador', 'Finanzas', 18000.00, '2019-03-15', 'Activo', 'CDMX'),
(3, 'Carlos', 'Ramírez', 'carlos@empresa.com', '2224567890', 'Desarrollador', 'TI', 22000.00, '2021-07-01', 'Activo', 'Guadalajara'),
(4, 'Laura', 'Gómez', 'laura@empresa.com', '2227894561', 'RH', 'Recursos Humanos', 17000.00, '2018-09-20', 'Inactivo', 'Monterrey'),
(5, 'Pedro', 'Martínez', 'pedro@empresa.com', '2226543210', 'Soporte', 'TI', 15000.00, '2022-01-10', 'Activo', 'Puebla'),
(6, 'Mauricio', 'Tapia Soliz ', 'mauricio@empresas.com', '2022110083', 'Desarrollador ', 'TI', 2500.00, '2025-07-20', 'Puebla', 'Av. 42 sur 310');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `empleados`
--
ALTER TABLE `empleados`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `empleados`
--
ALTER TABLE `empleados`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
