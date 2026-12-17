-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1:3306
-- Tiempo de generación: 10-12-2026 a las 08:12:51
-- Versión del servidor: 9.7.4
-- Versión de PHP: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `taller`
--
CREATE DATABASE IF NOT EXISTS `taller` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `taller`;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `clientes`
--

DROP TABLE IF EXISTS `clientes`;
CREATE TABLE IF NOT EXISTS `clientes` (
  `CURP` varchar(18) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `apellidos` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `direccion` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telefono` varchar(15) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`CURP`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `clientes`
--

INSERT INTO `clientes` (`CURP`, `nombre`, `apellidos`, `direccion`, `telefono`) VALUES
('ACDC120101JASKKA1S', 'Luciano', 'Marin', 'Santoscoy', '4771234567'),
('DCMV110223AABNLL12', 'Diego', 'Sniper', 'su casa', '4772468101'),
('ZLED05080912ASKLMM', 'Eduardo', 'Zamora', 'UDL Torres Landa', '477 123 4567');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle_reparacion`
--

DROP TABLE IF EXISTS `detalle_reparacion`;
CREATE TABLE IF NOT EXISTS `detalle_reparacion` (
  `idDetalle` int NOT NULL AUTO_INCREMENT,
  `idReparacion` int DEFAULT NULL,
  `idRefaccion` int DEFAULT NULL,
  `cantidad` int DEFAULT NULL,
  `precioUnitario` decimal(10,2) DEFAULT NULL,
  `importe` decimal(10,2) DEFAULT NULL,
  PRIMARY KEY (`idDetalle`),
  KEY `idReparacion` (`idReparacion`),
  KEY `idRefaccion` (`idRefaccion`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `detalle_reparacion`
--

INSERT INTO `detalle_reparacion` (`idDetalle`, `idReparacion`, `idRefaccion`, `cantidad`, `precioUnitario`, `importe`) VALUES
(1, 3, 4, 1, 4000.00, 4000.00),
(2, 5, 5, 1, 800.00, 800.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `facturas`
--

DROP TABLE IF EXISTS `facturas`;
CREATE TABLE IF NOT EXISTS `facturas` (
  `idFactura` int NOT NULL AUTO_INCREMENT,
  `idReparacion` int DEFAULT NULL,
  `fecha` datetime DEFAULT NULL,
  `subtotal` decimal(10,2) DEFAULT NULL,
  `iva` decimal(10,2) DEFAULT NULL,
  `total` decimal(10,2) DEFAULT NULL,
  PRIMARY KEY (`idFactura`),
  UNIQUE KEY `idReparacion` (`idReparacion`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `facturas`
--

INSERT INTO `facturas` (`idFactura`, `idReparacion`, `fecha`, `subtotal`, `iva`, `total`) VALUES
(1, 4, '2026-12-09 19:17:06', 4500.00, 720.00, 5220.00),
(2, 3, '2026-12-10 07:25:25', 4300.00, 688.00, 4988.00),
(3, 5, '2026-12-10 08:05:15', 1200.00, 192.00, 1392.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `mano_obra`
--

DROP TABLE IF EXISTS `mano_obra`;
CREATE TABLE IF NOT EXISTS `mano_obra` (
  `idManoObra` int NOT NULL AUTO_INCREMENT,
  `idReparacion` int DEFAULT NULL,
  `descripcion` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `costo` decimal(10,2) DEFAULT NULL,
  PRIMARY KEY (`idManoObra`),
  KEY `idReparacion` (`idReparacion`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `mano_obra`
--

INSERT INTO `mano_obra` (`idManoObra`, `idReparacion`, `descripcion`, `costo`) VALUES
(1, 4, 'Repintado parcial', 4500.00),
(2, 3, 'Cambio completo de Rin', 300.00),
(3, 5, 'Cambio de frenos', 400.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `mecanicos`
--

DROP TABLE IF EXISTS `mecanicos`;
CREATE TABLE IF NOT EXISTS `mecanicos` (
  `idMecanico` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `apellidos` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telefono` varchar(15) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `especialidad` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `estatus` tinyint DEFAULT '1',
  PRIMARY KEY (`idMecanico`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `mecanicos`
--

INSERT INTO `mecanicos` (`idMecanico`, `nombre`, `apellidos`, `telefono`, `especialidad`, `estatus`) VALUES
(1, 'Luis', 'Ortega Ruiz', '7711234567', 'Motor', 1),
(2, 'Ana', 'Pérez Soto', '7717654321', 'Frenos y suspensión', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `mecanicos_reparacion`
--

DROP TABLE IF EXISTS `mecanicos_reparacion`;
CREATE TABLE IF NOT EXISTS `mecanicos_reparacion` (
  `idMecanico` int NOT NULL,
  `idReparacion` int NOT NULL,
  `funcion` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`idMecanico`,`idReparacion`),
  KEY `idReparacion` (`idReparacion`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `mecanicos_reparacion`
--

INSERT INTO `mecanicos_reparacion` (`idMecanico`, `idReparacion`, `funcion`) VALUES
(1, 4, 'Pintura'),
(2, 5, 'Auxiliar');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `refacciones`
--

DROP TABLE IF EXISTS `refacciones`;
CREATE TABLE IF NOT EXISTS `refacciones` (
  `idRefaccion` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `descripcion` text COLLATE utf8mb4_unicode_ci,
  `precio` decimal(10,2) DEFAULT NULL,
  `existencias` int DEFAULT NULL,
  `estatus` tinyint DEFAULT '1',
  PRIMARY KEY (`idRefaccion`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `refacciones`
--

INSERT INTO `refacciones` (`idRefaccion`, `nombre`, `descripcion`, `precio`, `existencias`, `estatus`) VALUES
(1, 'Balatas delanteras', 'Juego cerámico', 450.00, 20, 1),
(2, 'Filtro de aceite', 'Universal', 120.50, 40, 1),
(3, 'Batería 12V', '60 Ah', 1850.00, 8, 1),
(4, 'Rin', 'Rin de automóvil estándar', 4000.00, 0, 0),
(5, 'Frenos', 'Frenos de auto', 800.00, 2, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `reparaciones`
--

DROP TABLE IF EXISTS `reparaciones`;
CREATE TABLE IF NOT EXISTS `reparaciones` (
  `idReparacion` int NOT NULL AUTO_INCREMENT,
  `placas` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `fechaEntrada` date DEFAULT NULL,
  `horaEntrada` time DEFAULT NULL,
  `fechaSalida` date DEFAULT NULL,
  `descripcion` text COLLATE utf8mb4_unicode_ci,
  `idMecanico` int DEFAULT NULL,
  `estatus` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT 'pendiente',
  PRIMARY KEY (`idReparacion`),
  KEY `placas` (`placas`),
  KEY `idMecanico` (`idMecanico`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `reparaciones`
--

INSERT INTO `reparaciones` (`idReparacion`, `placas`, `fechaEntrada`, `horaEntrada`, `fechaSalida`, `descripcion`, `idMecanico`, `estatus`) VALUES
(1, 'GT01G', '2026-12-08', '18:54:22', NULL, 'Tarda demasiado en encender', 2, 'pendiente'),
(2, 'GT01G', '2026-12-08', '18:55:43', NULL, 'Se comenta que el vehículo tiene problemas al momento de encender con la llave', 1, 'pendiente'),
(3, 'ML1234', '2026-12-08', '19:08:16', '2026-12-10', 'La llanta delantera se ladea hacia la izquierda', 1, 'terminada'),
(4, 'LM23A', '2026-12-09', '08:25:27', '2026-12-09', 'se le cayó la pintura', 2, 'terminada'),
(5, 'LM23A', '2026-12-10', '08:03:07', '2026-12-10', 'Problema con los frenos', 1, 'terminada');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

DROP TABLE IF EXISTS `usuarios`;
CREATE TABLE IF NOT EXISTS `usuarios` (
  `idUsuario` int NOT NULL AUTO_INCREMENT,
  `usuario` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `rol` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `estatus` tinyint DEFAULT '1',
  PRIMARY KEY (`idUsuario`),
  UNIQUE KEY `usuario` (`usuario`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`idUsuario`, `usuario`, `password`, `nombre`, `rol`, `estatus`) VALUES
(1, 'admin', '$2y$12$2Xfv/LS3mIDuh8amx97XhehvxlH7FjRW/zNFkpDWQFGRw8wQmqATO', 'Administrador', 'administrador', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `vehiculos`
--

DROP TABLE IF EXISTS `vehiculos`;
CREATE TABLE IF NOT EXISTS `vehiculos` (
  `placas` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `modelo` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `color` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `CURP` varchar(18) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`placas`),
  KEY `CURP` (`CURP`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `vehiculos`
--

INSERT INTO `vehiculos` (`placas`, `modelo`, `color`, `CURP`) VALUES
('GT01G', 'Nissan Versa', 'Blanco', 'ACDC120101JASKKA1S'),
('ML1234', 'Chevrolet Aveo', 'Rojo', 'DCMV110223AABNLL12'),
('LM23A', 'Corvet', 'Negro', 'ZLED05080912ASKLMM');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
