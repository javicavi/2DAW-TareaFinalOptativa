-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: localhost:3306
-- Tiempo de generación: 21-01-2026 a las 12:59:51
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
-- Base de datos: `basedatos`
--
CREATE DATABASE IF NOT EXISTS `basedatos` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `basedatos`;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `chats`
--

DROP TABLE IF EXISTS `chats`;
CREATE TABLE `chats` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `operador_id` int(11) DEFAULT NULL,
  `estado` enum('abierto','cerrado','','') NOT NULL DEFAULT 'abierto',
  `fecha_creacion` datetime NOT NULL,
  `fecha_cierre` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

DROP TABLE IF EXISTS `usuarios`;
CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(150) NOT NULL,
  `verificado` tinyint(4) NOT NULL DEFAULT 0 COMMENT '0 no verificado,\r\n1 verificado',
  `token` varchar(255) NOT NULL,
  `dni` varchar(9) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `apellidos` varchar(100) NOT NULL,
  `rol` tinyint(4) NOT NULL DEFAULT 1 COMMENT '0 admin,\r\n1 user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `email`, `password`, `verificado`, `token`, `dni`, `nombre`, `apellidos`, `rol`) VALUES
(9, 'admin@gmail.com', '$2y$10$IQgpe7p9pUWHXUsrl3KA.um7s7D8YYuRCqB2p4Wi7TU/qDprnA/Mq', 1, 'dc1cdc6ee450a4c5483b2e31c973ebf9a63301e7a879e943c545d9e12546600d', '00000000A', 'Rodrigo', 'Díaz de Vivar', 0),
(10, 'user@gmail.com', '$2y$10$JG9hLKwHGv2f4eVU4mV8D.Y0Q1BJju26yEp7m8KVi0XJCF4.QSTjG', 1, '26d1f634cc382a2cb3bb41fb4d41c5487892e408c85925badeafddf6baf266a0', '12345678A', 'Hernán', 'Cortés', 1),
(21, 'blasdelezo@gmail.com', '$2y$10$KjF4Vb2OmZY0/1pJY4c0Ae9lT4emE0QD3ttQKXeIR5uM3sRp7tYAO', 1, 'a94f13e2b8ad4c33ae2da78bc5cf1ee7', '12345378A', 'Blas', 'de Lezo', 1),
(22, 'juansebastian.elcano@gmail.com', '$2y$10$KjF4Vb2OmZY0/1pJY4c0Ae9lT4emE0QD3ttQKXeIR5uM3sRp7tYAO', 1, 'b82c56ad4fbb4182a0ac217ca864d9f3', '23456789B', 'Juan Sebastián', 'Elcano', 1),
(23, 'francisco.pizarro@gmail.com', '$2y$10$KjF4Vb2OmZY0/1pJY4c0Ae9lT4emE0QD3ttQKXeIR5uM3sRp7tYAO', 0, 'c47e20b2f3bd4f8993cf01e9218a73d9', '34567890C', 'Francisco', 'Pizarro', 1),
(24, 'fernando.magallanes@gmail.com', '$2y$10$KjF4Vb2OmZY0/1pJY4c0Ae9lT4emE0QD3ttQKXeIR5uM3sRp7tYAO', 1, 'd05b31e3c9214ce2a932e6c41eb954af', '45678901D', 'Fernando', 'de Magallanes', 1);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `chats`
--
ALTER TABLE `chats`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `dni` (`dni`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `chats`
--
ALTER TABLE `chats`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
