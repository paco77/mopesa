-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 14-02-2026 a las 00:31:47
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.4.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `mopesa1`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `wheel_type` varchar(255) DEFAULT NULL,
  `pressure_min` varchar(255) DEFAULT NULL,
  `pressure_max` varchar(255) DEFAULT NULL,
  `manufacturer` varchar(255) DEFAULT NULL,
  `manufacture_date` varchar(255) DEFAULT NULL,
  `design` varchar(255) DEFAULT NULL,
  `clase` varchar(255) DEFAULT NULL,
  `serial_number` varchar(255) DEFAULT NULL,
  `wheel_identifier` varchar(255) DEFAULT NULL,
  `tape_size` varchar(255) DEFAULT NULL,
  `wheel_distance` varchar(255) DEFAULT NULL,
  `axle_id` varchar(255) DEFAULT NULL,
  `size` varchar(255) DEFAULT NULL,
  `grade` varchar(255) DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `tiempo` varchar(255) DEFAULT NULL,
  `re_trabajo` tinyint(1) DEFAULT 0,
  `operador` varchar(255) DEFAULT NULL,
  `turno` varchar(255) DEFAULT NULL,
  `comentario` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `orders`
--

INSERT INTO `orders` (`id`, `wheel_type`, `pressure_min`, `pressure_max`, `manufacturer`, `manufacture_date`, `design`, `clase`, `serial_number`, `wheel_identifier`, `tape_size`, `wheel_distance`, `axle_id`, `size`, `grade`, `status`, `created_at`, `updated_at`, `tiempo`, `re_trabajo`, `operador`, `turno`, `comentario`) VALUES
(1, 'RUEDA R', '200', '200', 'ACME Wheels', '2025-01-10T00:00:00', 'Industrial', 'A', 'SN-98213', 'ID', 'XL', '145', 'AX-777', '36', 'Premium', 'PENDIENTE', '2026-02-11 01:06:56', '2026-02-13 06:32:03', '{2:22,122,122}', 1, 'ADMIN_TEST', 'Mañana', 'Prueba POST exitosa: 18:31:55'),
(2, 'RUEDA L', '200', '200', 'ACME Wheels', '2025-01-10', 'Industrial', 'A', 'SN-98213', 'NUM_SERIE', 'XL', '145', 'AX-778', '36', 'Premium', 'EN PROCESO', '2026-02-11 03:58:28', '2026-02-13 04:11:01', NULL, 0, NULL, NULL, NULL);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
