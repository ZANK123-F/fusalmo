-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 26-05-2026 a las 00:50:06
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
-- Base de datos: `formulariosfusalmo`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `formularios`
--

CREATE TABLE `formularios` (
  `id` int(11) NOT NULL,
  `nombre` varchar(200) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `color` varchar(20) DEFAULT '#673AB7',
  `estado` enum('borrador','activo','inactivo') DEFAULT 'borrador',
  `usuario_creador_id` int(11) DEFAULT NULL,
  `fecha_creacion` datetime DEFAULT current_timestamp(),
  `fecha_actualizacion` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `formularios`
--

INSERT INTO `formularios` (`id`, `nombre`, `descripcion`, `color`, `estado`, `usuario_creador_id`, `fecha_creacion`, `fecha_actualizacion`) VALUES
(1, 'Formulario de beca', 'este formulario esta diseñado para la aplicacion de becas', '#3ab652', 'activo', 1, '2026-01-25 18:26:01', '2026-01-25 22:44:28'),
(13, 'formulario de datos personales', 'datos personales', '#0400ff', 'activo', 3, '2026-01-26 08:27:41', '2026-01-26 08:31:57'),
(15, 'form base', 'ninios', '#e1ff00', 'activo', 1, '2026-05-25 15:15:37', '2026-05-25 15:17:55'),
(16, 'formulario de becas', 'becas', '#0a0217', 'borrador', 2, '2026-05-25 15:22:25', '2026-05-25 15:22:59');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `formularios_programas`
--

CREATE TABLE `formularios_programas` (
  `id` int(11) NOT NULL,
  `formulario_id` int(11) NOT NULL,
  `programa_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `formularios_programas`
--

INSERT INTO `formularios_programas` (`id`, `formulario_id`, `programa_id`) VALUES
(4, 1, 1),
(34, 13, 1),
(33, 13, 4),
(45, 15, 2),
(44, 15, 4),
(47, 16, 3),
(46, 16, 4);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `historial_acciones`
--

CREATE TABLE `historial_acciones` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) DEFAULT NULL,
  `accion` varchar(100) NOT NULL,
  `tabla_afectada` varchar(100) DEFAULT NULL,
  `registro_id` int(11) DEFAULT NULL,
  `descripcion` text DEFAULT NULL,
  `fecha_accion` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `historial_acciones`
--

INSERT INTO `historial_acciones` (`id`, `usuario_id`, `accion`, `tabla_afectada`, `registro_id`, `descripcion`, `fecha_accion`) VALUES
(1, 1, 'inicio_sesion', 'usuarios', 1, 'Usuario inició sesión correctamente', '2026-01-25 18:23:17'),
(2, 2, 'inicio_sesion', 'usuarios', 2, 'Usuario inició sesión correctamente', '2026-01-25 18:23:24'),
(3, 2, 'Cierre de sesión', 'usuarios', 2, 'Usuario cerró sesión', '2026-01-25 18:24:09'),
(4, 1, 'inicio_sesion', 'usuarios', 1, 'Usuario inició sesión correctamente', '2026-01-25 18:24:21'),
(5, 1, 'Crear formulario', 'formularios', 1, 'Formulario creado: Formulario de beca', '2026-01-25 18:26:01'),
(6, 1, 'Cierre de sesión', 'usuarios', 1, 'Usuario cerró sesión', '2026-01-25 18:29:43'),
(7, 2, 'inicio_sesion', 'usuarios', 2, 'Usuario inició sesión correctamente', '2026-01-25 18:30:31'),
(8, 2, 'Cierre de sesión', 'usuarios', 2, 'Usuario cerró sesión', '2026-01-25 18:31:04'),
(9, 1, 'inicio_sesion', 'usuarios', 1, 'Usuario inició sesión correctamente', '2026-01-25 18:31:09'),
(10, 1, 'Crear programa', 'programas', 4, 'Programa creado: programa de derechos', '2026-01-25 18:38:31'),
(11, 1, 'Cierre de sesión', 'usuarios', 1, 'Usuario cerró sesión', '2026-01-25 18:39:56'),
(12, 2, 'inicio_sesion', 'usuarios', 2, 'Usuario inició sesión correctamente', '2026-01-25 18:40:00'),
(13, 2, 'Cierre de sesión', 'usuarios', 2, 'Usuario cerró sesión', '2026-01-25 18:40:49'),
(14, 1, 'inicio_sesion', 'usuarios', 1, 'Usuario inició sesión correctamente', '2026-01-25 18:41:10'),
(15, 1, 'Publicar formulario', 'formularios', 1, 'Formulario publicado', '2026-01-25 18:42:50'),
(16, 1, 'Cierre de sesión', 'usuarios', 1, 'Usuario cerró sesión', '2026-01-25 18:42:53'),
(17, 2, 'inicio_sesion', 'usuarios', 2, 'Usuario inició sesión correctamente', '2026-01-25 18:42:58'),
(18, 2, 'Cierre de sesión', 'usuarios', 2, 'Usuario cerró sesión', '2026-01-25 19:00:51'),
(19, 1, 'inicio_sesion', 'usuarios', 1, 'Usuario inició sesión correctamente', '2026-01-25 19:00:55'),
(20, 1, 'Cierre de sesión', 'usuarios', 1, 'Usuario cerró sesión', '2026-01-25 19:01:04'),
(21, 1, 'inicio_sesion', 'usuarios', 1, 'Usuario inició sesión correctamente', '2026-01-25 19:01:06'),
(22, 1, 'Crear formulario', 'formularios', 2, 'Formulario creado: formulario de opniiones', '2026-01-25 19:02:15'),
(23, 1, 'Cierre de sesión', 'usuarios', 1, 'Usuario cerró sesión', '2026-01-25 19:03:54'),
(24, 2, 'inicio_sesion', 'usuarios', 2, 'Usuario inició sesión correctamente', '2026-01-25 19:03:58'),
(25, 2, 'crear_formulario', 'formularios', 3, 'Creó formulario: formualrio de usuaurio', '2026-01-25 19:04:18'),
(26, 2, 'responder_formulario', 'respuestas_formulario', 3, 'Respuesta enviada al formulario: Formulario de beca', '2026-01-25 19:20:37'),
(27, 2, 'Cierre de sesión', 'usuarios', 2, 'Usuario cerró sesión', '2026-01-25 19:21:07'),
(28, 1, 'inicio_sesion', 'usuarios', 1, 'Usuario inició sesión correctamente', '2026-01-25 19:21:12'),
(29, 1, 'Cierre de sesión', 'usuarios', 1, 'Usuario cerró sesión', '2026-01-25 19:25:58'),
(30, 2, 'inicio_sesion', 'usuarios', 2, 'Usuario inició sesión correctamente', '2026-01-25 19:26:02'),
(31, 2, 'responder_formulario', 'respuestas_formulario', 4, 'Respuesta enviada al formulario: formualrio de usuaurio', '2026-01-25 19:26:15'),
(32, 2, 'Cierre de sesión', 'usuarios', 2, 'Usuario cerró sesión', '2026-01-25 19:29:05'),
(33, 2, 'inicio_sesion', 'usuarios', 2, 'Usuario inició sesión correctamente', '2026-01-25 19:29:08'),
(34, 2, 'Cierre de sesión', 'usuarios', 2, 'Usuario cerró sesión', '2026-01-25 20:29:14'),
(35, 2, 'inicio_sesion', 'usuarios', 2, 'Usuario inició sesión correctamente', '2026-01-25 20:29:17'),
(36, 2, 'Cierre de sesión', 'usuarios', 2, 'Usuario cerró sesión', '2026-01-25 20:35:39'),
(37, 1, 'inicio_sesion', 'usuarios', 1, 'Usuario inició sesión correctamente', '2026-01-25 20:35:46'),
(38, 1, 'Cierre de sesión', 'usuarios', 1, 'Usuario cerró sesión', '2026-01-25 21:00:23'),
(39, 1, 'inicio_sesion', 'usuarios', 1, 'Usuario inició sesión correctamente', '2026-01-25 21:00:25'),
(40, 1, 'Cierre de sesión', 'usuarios', 1, 'Usuario cerró sesión', '2026-01-25 21:00:30'),
(41, 2, 'inicio_sesion', 'usuarios', 2, 'Usuario inició sesión correctamente', '2026-01-25 21:00:34'),
(42, 2, 'responder_formulario', 'respuestas_formulario', 5, 'Respuesta enviada al formulario: formulario de opniiones', '2026-01-25 21:09:58'),
(43, 2, 'responder_formulario', 'respuestas_formulario', 6, 'Respuesta enviada al formulario: formualrio de usuaurio', '2026-01-25 21:10:21'),
(44, 2, 'Cierre de sesión', 'usuarios', 2, 'Usuario cerró sesión', '2026-01-25 21:11:34'),
(45, 1, 'inicio_sesion', 'usuarios', 1, 'Usuario inició sesión correctamente', '2026-01-25 21:11:38'),
(46, 1, 'Crear usuario', 'usuarios', 3, 'Usuario creado: FRANLY AZAEL', '2026-01-25 21:12:21'),
(47, 1, 'Cierre de sesión', 'usuarios', 1, 'Usuario cerró sesión', '2026-01-25 21:12:25'),
(48, 3, 'inicio_sesion', 'usuarios', 3, 'Usuario inició sesión correctamente', '2026-01-25 21:12:30'),
(49, 3, 'Crear formulario', 'formularios', 9, 'Formulario creado: FRANLY AZAEL', '2026-01-25 21:14:58'),
(50, 3, 'Cierre de sesión', 'usuarios', 3, 'Usuario cerró sesión', '2026-01-25 22:06:32'),
(51, 2, 'inicio_sesion', 'usuarios', 2, 'Usuario inició sesión correctamente', '2026-01-25 22:06:59'),
(52, 2, 'crear_formulario', 'formularios', 10, 'Creó formulario: formulario de boda', '2026-01-25 22:08:14'),
(53, 2, 'Cierre de sesión', 'usuarios', 2, 'Usuario cerró sesión', '2026-01-25 22:12:07'),
(54, 3, 'inicio_sesion', 'usuarios', 3, 'Usuario inició sesión correctamente', '2026-01-25 22:12:11'),
(55, 3, 'Eliminar formulario', 'formularios', 10, 'Formulario eliminado: formulario de boda', '2026-01-25 22:12:33'),
(56, 3, 'Editar programa', 'programas', 4, 'Programa editado: programa de vereno', '2026-01-25 22:45:38'),
(57, 3, 'Editar programa', 'programas', 1, 'Programa editado: Programa Educativo', '2026-01-25 22:45:59'),
(58, 3, 'Cierre de sesión', 'usuarios', 3, 'Usuario cerró sesión', '2026-01-25 23:39:31'),
(59, 3, 'inicio_sesion', 'usuarios', 3, 'Usuario inició sesión correctamente', '2026-01-25 23:39:35'),
(60, 3, 'Cierre de sesión', 'usuarios', 3, 'Usuario cerró sesión', '2026-01-26 00:40:05'),
(61, 2, 'inicio_sesion', 'usuarios', 2, 'Usuario inició sesión correctamente', '2026-01-26 00:40:16'),
(62, 2, 'crear_formulario', 'formularios', 11, 'Creó formulario: formulario pepsi', '2026-01-26 00:53:34'),
(63, 2, 'responder_formulario', 'respuestas_formulario', 7, 'Respuesta enviada al formulario: formulario pepsi', '2026-01-26 00:57:21'),
(64, 2, 'Cierre de sesión', 'usuarios', 2, 'Usuario cerró sesión', '2026-01-26 01:01:06'),
(65, 3, 'inicio_sesion', 'usuarios', 3, 'Usuario inició sesión correctamente', '2026-01-26 01:01:11'),
(66, 3, 'Editar usuario', 'usuarios', 2, 'Usuario editado: zank', '2026-01-26 01:01:45'),
(67, 3, 'Publicar formulario', 'formularios', 11, 'Formulario publicado', '2026-01-26 01:13:23'),
(68, 3, 'Publicar formulario', 'formularios', 11, 'Formulario publicado', '2026-01-26 01:18:27'),
(69, 3, 'Cierre de sesión', 'usuarios', 3, 'Usuario cerró sesión', '2026-01-26 01:19:13'),
(70, 3, 'inicio_sesion', 'usuarios', 3, 'Usuario inició sesión correctamente', '2026-01-26 01:19:28'),
(71, 3, 'Cierre de sesión', 'usuarios', 3, 'Usuario cerró sesión', '2026-01-26 01:19:43'),
(72, 1, 'inicio_sesion', 'usuarios', 1, 'Usuario inició sesión correctamente', '2026-01-26 01:20:03'),
(73, 1, 'Editar usuario', 'usuarios', 2, 'Usuario editado: zank', '2026-01-26 01:20:23'),
(74, 1, 'Cierre de sesión', 'usuarios', 1, 'Usuario cerró sesión', '2026-01-26 01:20:28'),
(75, 2, 'inicio_sesion', 'usuarios', 2, 'Usuario inició sesión correctamente', '2026-01-26 01:20:32'),
(76, 2, 'Cierre de sesión', 'usuarios', 2, 'Usuario cerró sesión', '2026-01-26 01:28:55'),
(77, 2, 'inicio_sesion', 'usuarios', 2, 'Usuario inició sesión correctamente', '2026-01-26 01:29:02'),
(78, 2, 'Cierre de sesión', 'usuarios', 2, 'Usuario cerró sesión', '2026-01-26 01:31:11'),
(79, 2, 'inicio_sesion', 'usuarios', 2, 'Usuario inició sesión correctamente', '2026-01-26 01:31:12'),
(80, 2, 'Cierre de sesión', 'usuarios', 2, 'Usuario cerró sesión', '2026-01-26 01:31:33'),
(81, 3, 'inicio_sesion', 'usuarios', 3, 'Usuario inició sesión correctamente', '2026-01-26 01:33:24'),
(82, 3, 'Cierre de sesión', 'usuarios', 3, 'Usuario cerró sesión', '2026-01-26 01:35:06'),
(83, 3, 'inicio_sesion', 'usuarios', 3, 'Usuario inició sesión correctamente', '2026-01-26 01:37:18'),
(84, 3, 'Eliminar formulario', 'formularios', 11, 'Formulario eliminado: formulario pepsi', '2026-01-26 01:38:48'),
(85, 3, 'Eliminar formulario', 'formularios', 9, 'Formulario eliminado: FRANLY AZAEL', '2026-01-26 01:38:57'),
(86, 3, 'Crear formulario', 'formularios', 12, 'Formulario creado: Encuensta de satisfaccion', '2026-01-26 01:42:18'),
(87, 3, 'Publicar formulario', 'formularios', 12, 'Formulario publicado', '2026-01-26 01:45:59'),
(88, 3, 'Crear usuario', 'usuarios', 4, 'Usuario creado: rene', '2026-01-26 01:47:04'),
(89, 3, 'Editar programa', 'programas', 4, 'Programa editado: programa de verano', '2026-01-26 01:47:41'),
(90, 3, 'Cierre de sesión', 'usuarios', 3, 'Usuario cerró sesión', '2026-01-26 01:48:26'),
(91, 2, 'inicio_sesion', 'usuarios', 2, 'Usuario inició sesión correctamente', '2026-01-26 01:48:33'),
(92, 2, 'responder_formulario', 'respuestas_formulario', 8, 'Respuesta enviada al formulario: Encuensta de satisfaccion', '2026-01-26 01:50:48'),
(93, 2, 'Cierre de sesión', 'usuarios', 2, 'Usuario cerró sesión', '2026-01-26 01:57:15'),
(94, 3, 'inicio_sesion', 'usuarios', 3, 'Usuario inició sesión correctamente', '2026-01-26 08:27:01'),
(95, 3, 'Eliminar formulario', 'formularios', 12, 'Formulario eliminado: Encuensta de satisfaccion', '2026-01-26 08:27:14'),
(96, 3, 'Eliminar formulario', 'formularios', 3, 'Formulario eliminado: formualrio de usuaurio', '2026-01-26 08:27:16'),
(97, 3, 'Eliminar formulario', 'formularios', 2, 'Formulario eliminado: formulario de opniiones', '2026-01-26 08:27:19'),
(98, 3, 'Crear formulario', 'formularios', 13, 'Formulario creado: formulario de datos personales', '2026-01-26 08:27:41'),
(99, 3, 'Cierre de sesión', 'usuarios', 3, 'Usuario cerró sesión', '2026-01-26 08:31:22'),
(100, 2, 'inicio_sesion', 'usuarios', 2, 'Usuario inició sesión correctamente', '2026-01-26 08:31:29'),
(101, 2, 'Cierre de sesión', 'usuarios', 2, 'Usuario cerró sesión', '2026-01-26 08:31:41'),
(102, 3, 'inicio_sesion', 'usuarios', 3, 'Usuario inició sesión correctamente', '2026-01-26 08:31:46'),
(103, 3, 'Publicar formulario', 'formularios', 13, 'Formulario publicado', '2026-01-26 08:31:57'),
(104, 3, 'Eliminar usuario', 'usuarios', 4, 'Usuario eliminado: rene', '2026-01-26 08:32:18'),
(105, 3, 'Crear programa', 'programas', 5, 'Programa creado: programadeinsercicon la boral', '2026-01-26 08:32:32'),
(106, 3, 'Eliminar programa', 'programas', 5, 'Programa eliminado: programadeinsercicon la boral', '2026-01-26 08:32:35'),
(107, 3, 'Editar programa', 'programas', 4, 'Programa editado: programa de vereno', '2026-01-26 08:32:42'),
(108, 3, 'Cierre de sesión', 'usuarios', 3, 'Usuario cerró sesión', '2026-01-26 08:32:51'),
(109, 2, 'inicio_sesion', 'usuarios', 2, 'Usuario inició sesión correctamente', '2026-01-26 08:32:56'),
(110, 2, 'responder_formulario', 'respuestas_formulario', 9, 'Respuesta enviada al formulario: formulario de datos personales', '2026-01-26 08:34:08'),
(111, 2, 'Cierre de sesión', 'usuarios', 2, 'Usuario cerró sesión', '2026-01-26 08:34:29'),
(112, 1, 'inicio_sesion', 'usuarios', 1, 'Usuario inició sesión correctamente', '2026-01-26 08:34:34'),
(113, 1, 'Cierre de sesión', 'usuarios', 1, 'Usuario cerró sesión', '2026-01-26 08:35:14'),
(114, 3, 'inicio_sesion', 'usuarios', 3, 'Usuario inició sesión correctamente', '2026-01-26 09:19:23'),
(115, 3, 'Crear formulario', 'formularios', 14, 'Formulario creado: Incripcion de academias deportivas 2026', '2026-01-26 09:21:26'),
(116, 3, 'Publicar formulario', 'formularios', 14, 'Formulario publicado', '2026-01-26 09:26:25'),
(117, 3, 'Crear programa', 'programas', 6, 'Programa creado: STEAM MAKER', '2026-01-26 09:29:27'),
(118, 3, 'Cierre de sesión', 'usuarios', 3, 'Usuario cerró sesión', '2026-01-26 09:30:12'),
(119, 2, 'inicio_sesion', 'usuarios', 2, 'Usuario inició sesión correctamente', '2026-01-26 09:30:24'),
(120, 2, 'Cierre de sesión', 'usuarios', 2, 'Usuario cerró sesión', '2026-01-26 09:30:45'),
(121, 3, 'inicio_sesion', 'usuarios', 3, 'Usuario inició sesión correctamente', '2026-01-26 09:30:50'),
(122, 3, 'Cierre de sesión', 'usuarios', 3, 'Usuario cerró sesión', '2026-01-26 09:34:16'),
(123, 2, 'inicio_sesion', 'usuarios', 2, 'Usuario inició sesión correctamente', '2026-01-26 09:34:20'),
(124, 2, 'Cierre de sesión', 'usuarios', 2, 'Usuario cerró sesión', '2026-01-26 09:36:49'),
(125, 2, 'inicio_sesion', 'usuarios', 2, 'Usuario inició sesión correctamente', '2026-01-26 09:36:51'),
(126, 2, 'inicio_sesion', 'usuarios', 2, 'Usuario inició sesión correctamente', '2026-01-30 18:22:52'),
(127, 2, 'Cierre de sesión', 'usuarios', 2, 'Usuario cerró sesión', '2026-01-30 18:23:38'),
(128, 3, 'inicio_sesion', 'usuarios', 3, 'Usuario inició sesión correctamente', '2026-01-30 18:23:44'),
(129, 3, 'inicio_sesion', 'usuarios', 3, 'Usuario inició sesión correctamente', '2026-05-25 14:37:42'),
(130, 3, 'Cierre de sesión', 'usuarios', 3, 'Usuario cerró sesión', '2026-05-25 14:38:48'),
(131, 2, 'inicio_sesion', 'usuarios', 2, 'Usuario inició sesión correctamente', '2026-05-25 14:39:00'),
(132, 2, 'Cierre de sesión', 'usuarios', 2, 'Usuario cerró sesión', '2026-05-25 14:39:42'),
(133, 1, 'inicio_sesion', 'usuarios', 1, 'Usuario inició sesión correctamente', '2026-05-25 14:39:48'),
(134, 1, 'Eliminar formulario', 'formularios', 14, 'Formulario eliminado: Incripcion de academias deportivas 2026', '2026-05-25 15:00:51'),
(135, 1, 'Cierre de sesión', 'usuarios', 1, 'Usuario cerró sesión', '2026-05-25 15:04:21'),
(136, 1, 'inicio_sesion', 'usuarios', 1, 'Usuario inició sesión correctamente', '2026-05-25 15:11:53'),
(137, 1, 'Crear formulario', 'formularios', 15, 'Formulario creado: form base', '2026-05-25 15:15:37'),
(138, 1, 'Publicar formulario', 'formularios', 15, 'Formulario publicado', '2026-05-25 15:17:55'),
(139, 1, 'Cierre de sesión', 'usuarios', 1, 'Usuario cerró sesión', '2026-05-25 15:19:59'),
(140, 2, 'inicio_sesion', 'usuarios', 2, 'Usuario inició sesión correctamente', '2026-05-25 15:20:13'),
(141, 2, 'crear_formulario', 'formularios', 16, 'Creó formulario: formulario de becas', '2026-05-25 15:22:25'),
(142, 2, 'responder_formulario', 'respuestas_formulario', 10, 'Respuesta enviada al formulario: form base', '2026-05-25 15:24:51'),
(143, 2, 'Cierre de sesión', 'usuarios', 2, 'Usuario cerró sesión', '2026-05-25 15:26:48'),
(144, 2, 'inicio_sesion', 'usuarios', 2, 'Usuario inició sesión correctamente', '2026-05-25 16:49:39');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `obligatoriedad_programa`
--

CREATE TABLE `obligatoriedad_programa` (
  `id` int(11) NOT NULL,
  `pregunta_id` int(11) NOT NULL,
  `programa_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `preguntas`
--

CREATE TABLE `preguntas` (
  `id` int(11) NOT NULL,
  `seccion_id` int(11) NOT NULL,
  `texto_pregunta` text NOT NULL,
  `descripcion_ayuda` text DEFAULT NULL,
  `tipo_campo` enum('texto_corto','texto_largo','seleccion','casilla_verificacion','opcion_multiple','imagen','fecha','numero','correo','telefono') NOT NULL,
  `opciones_respuesta` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`opciones_respuesta`)),
  `orden` int(11) DEFAULT 1,
  `es_obligatoria` tinyint(1) DEFAULT 0,
  `es_condicional` tinyint(1) DEFAULT 0,
  `pregunta_referencia_id` int(11) DEFAULT NULL,
  `respuesta_condicion` text DEFAULT NULL,
  `accion_condicion` enum('mostrar','ocultar') DEFAULT 'mostrar',
  `estado` enum('activo','inactivo') DEFAULT 'activo',
  `fecha_creacion` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `preguntas`
--

INSERT INTO `preguntas` (`id`, `seccion_id`, `texto_pregunta`, `descripcion_ayuda`, `tipo_campo`, `opciones_respuesta`, `orden`, `es_obligatoria`, `es_condicional`, `pregunta_referencia_id`, `respuesta_condicion`, `accion_condicion`, `estado`, `fecha_creacion`) VALUES
(1, 1, 'cual es tu nombre???', NULL, 'texto_largo', NULL, 1, 1, 0, NULL, NULL, 'mostrar', 'activo', '2026-01-25 18:26:05'),
(2, 1, 'cual es tu apellido?', NULL, 'texto_corto', NULL, 2, 1, 0, NULL, NULL, 'mostrar', 'activo', '2026-01-25 18:26:47'),
(3, 1, 'carga  una imagen', NULL, 'imagen', NULL, 3, 0, 0, NULL, NULL, 'mostrar', 'activo', '2026-01-25 18:28:13'),
(24, 19, '¿A qué programa pertenece?', NULL, 'seleccion', '[\"programa de verano\",\"Programa Deportivo\",\"Programa Educativo\",\"Programa Social\"]', 1, 1, 0, NULL, NULL, 'mostrar', 'activo', '2026-01-26 08:27:41'),
(27, 20, 'Ingrese su nombre ', NULL, 'numero', NULL, 1, 1, 0, NULL, NULL, 'mostrar', 'activo', '2026-01-26 08:28:54'),
(28, 20, 'Ingerse sus apellidos', NULL, 'texto_corto', NULL, 2, 0, 0, NULL, NULL, 'mostrar', 'activo', '2026-01-26 08:29:45'),
(29, 20, 'Ingrese una foto suya', NULL, 'imagen', NULL, 3, 0, 0, NULL, NULL, 'mostrar', 'activo', '2026-01-26 08:30:30'),
(37, 23, '¿A qué programa pertenece?', NULL, 'seleccion', '[\"programa de vereno\",\"Programa Deportivo\"]', 1, 1, 0, NULL, NULL, 'mostrar', 'activo', '2026-05-25 15:15:37'),
(38, 23, 'nombres', NULL, 'texto_corto', NULL, 2, 1, 0, NULL, NULL, 'mostrar', 'activo', '2026-05-25 15:16:47'),
(40, 24, 'anios de estudio', NULL, 'numero', NULL, 1, 0, 0, NULL, NULL, 'mostrar', 'activo', '2026-05-25 15:17:08'),
(41, 25, '¿A qué programa pertenece?', NULL, 'seleccion', '[\"programa de vereno\",\"STEAM MAKER\"]', 1, 1, 0, NULL, NULL, 'mostrar', 'activo', '2026-05-25 15:22:25'),
(42, 25, 'tipo de beca', NULL, 'texto_corto', NULL, 2, 1, 0, NULL, NULL, 'mostrar', 'activo', '2026-05-25 15:22:35');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `programas`
--

CREATE TABLE `programas` (
  `id` int(11) NOT NULL,
  `nombre` varchar(150) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `estado` enum('activo','inactivo') DEFAULT 'activo',
  `fecha_creacion` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `programas`
--

INSERT INTO `programas` (`id`, `nombre`, `descripcion`, `estado`, `fecha_creacion`) VALUES
(1, 'Programa Educativo', 'Programa de educacin', 'activo', '2026-01-25 17:40:40'),
(2, 'Programa Social', 'Programa de asistencia social comunitaria', 'activo', '2026-01-25 17:40:40'),
(3, 'Programa Deportivo', 'Programa de actividades deportivas y recreativas', 'activo', '2026-01-25 17:40:40'),
(4, 'programa de vereno', 'verano fusalmo', 'activo', '2026-01-25 18:38:31'),
(6, 'STEAM MAKER', 'descripcion', 'activo', '2026-01-26 09:29:27');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `respuestas_detalle`
--

CREATE TABLE `respuestas_detalle` (
  `id` int(11) NOT NULL,
  `respuesta_formulario_id` int(11) NOT NULL,
  `pregunta_id` int(11) NOT NULL,
  `valor_respuesta` longtext DEFAULT NULL,
  `fecha_respuesta` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `respuestas_detalle`
--

INSERT INTO `respuestas_detalle` (`id`, `respuesta_formulario_id`, `pregunta_id`, `valor_respuesta`, `fecha_respuesta`) VALUES
(1, 3, 1, 'franly marroquin', '2026-01-25 19:20:37'),
(2, 3, 2, 'marroquin', '2026-01-25 19:20:37'),
(17, 9, 24, 'Programa Deportivo', '2026-01-26 08:34:08'),
(18, 9, 27, 'franly marroquin', '2026-01-26 08:34:08'),
(19, 9, 28, 'carmona', '2026-01-26 08:34:08'),
(20, 10, 37, 'programa de vereno', '2026-05-25 15:24:51'),
(21, 10, 38, 'franly marroquin', '2026-05-25 15:24:51'),
(22, 10, 40, '5', '2026-05-25 15:24:51');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `respuestas_formulario`
--

CREATE TABLE `respuestas_formulario` (
  `id` int(11) NOT NULL,
  `formulario_id` int(11) NOT NULL,
  `usuario_id` int(11) DEFAULT NULL,
  `programa_id` int(11) DEFAULT NULL,
  `fecha_registro` datetime DEFAULT current_timestamp(),
  `ip_registro` varchar(45) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `respuestas_formulario`
--

INSERT INTO `respuestas_formulario` (`id`, `formulario_id`, `usuario_id`, `programa_id`, `fecha_registro`, `ip_registro`) VALUES
(3, 1, 2, NULL, '2026-01-25 19:20:37', NULL),
(9, 13, 2, NULL, '2026-01-26 08:34:08', NULL),
(10, 15, 2, NULL, '2026-05-25 15:24:51', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `secciones`
--

CREATE TABLE `secciones` (
  `id` int(11) NOT NULL,
  `formulario_id` int(11) NOT NULL,
  `nombre` varchar(200) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `orden` int(11) DEFAULT 1,
  `es_condicional` tinyint(1) DEFAULT 0,
  `pregunta_referencia_id` int(11) DEFAULT NULL,
  `respuesta_condicion` text DEFAULT NULL,
  `estado` enum('activo','inactivo') DEFAULT 'activo',
  `fecha_creacion` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `secciones`
--

INSERT INTO `secciones` (`id`, `formulario_id`, `nombre`, `descripcion`, `orden`, `es_condicional`, `pregunta_referencia_id`, `respuesta_condicion`, `estado`, `fecha_creacion`) VALUES
(1, 1, 'Datos personales', 'En esta seccion brindara su nombre  paea posteriores consultas', 1, 0, NULL, NULL, 'activo', '2026-01-25 18:26:01'),
(19, 13, 'Programa perteneciente', 'Sección principal del formulario', 1, 0, NULL, NULL, 'activo', '2026-01-26 08:27:41'),
(20, 13, 'Datos personales', NULL, 2, 0, NULL, NULL, 'activo', '2026-01-26 08:28:46'),
(23, 15, 'informacion personal', 'Sección principal del formulario', 1, 0, NULL, NULL, 'activo', '2026-05-25 15:15:37'),
(24, 15, 'datos de bachilleratpo', NULL, 2, 0, NULL, NULL, 'activo', '2026-05-25 15:17:01'),
(25, 16, 'Sección 1', 'Descripción de la sección', 1, 0, NULL, NULL, 'activo', '2026-05-25 15:22:25');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `correo` varchar(150) NOT NULL,
  `contrasena` varchar(255) NOT NULL,
  `rol` enum('administrador','usuario') DEFAULT 'usuario',
  `estado` enum('activo','inactivo') DEFAULT 'activo',
  `fecha_creacion` datetime DEFAULT current_timestamp(),
  `fecha_actualizacion` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre`, `correo`, `contrasena`, `rol`, `estado`, `fecha_creacion`, `fecha_actualizacion`) VALUES
(1, 'Administrador Sistema', 'admin@fusalmo.org', '$2y$10$6zwsZKupDyktfugjUVip8.WrSFbjsvTIIi4IUzamSXhMLetxwXT2G', 'administrador', 'activo', '2026-01-25 17:40:40', '2026-01-25 18:22:46'),
(2, 'zank', 'usuario@fusalmo.sv', '$2y$10$w/iRXkZN1YNaLs80HqbQruIlGchi05TJwMblVR.cmwtpAsPCJXoSi', 'usuario', 'activo', '2026-01-25 17:40:40', '2026-01-26 01:20:23'),
(3, 'FRANLY AZAEL', 'franly@administrador.com', '$2y$10$//8.l/1ljWN6nFcSlaliSuguRDIj9npiuVUlR7wRBmmyfTKDYhmvy', 'administrador', 'activo', '2026-01-25 21:12:21', '2026-01-25 21:12:21');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `formularios`
--
ALTER TABLE `formularios`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_creador_id` (`usuario_creador_id`);

--
-- Indices de la tabla `formularios_programas`
--
ALTER TABLE `formularios_programas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_formulario_programa` (`formulario_id`,`programa_id`),
  ADD KEY `programa_id` (`programa_id`);

--
-- Indices de la tabla `historial_acciones`
--
ALTER TABLE `historial_acciones`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Indices de la tabla `obligatoriedad_programa`
--
ALTER TABLE `obligatoriedad_programa`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_pregunta_programa` (`pregunta_id`,`programa_id`),
  ADD KEY `programa_id` (`programa_id`);

--
-- Indices de la tabla `preguntas`
--
ALTER TABLE `preguntas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `seccion_id` (`seccion_id`);

--
-- Indices de la tabla `programas`
--
ALTER TABLE `programas`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `respuestas_detalle`
--
ALTER TABLE `respuestas_detalle`
  ADD PRIMARY KEY (`id`),
  ADD KEY `respuesta_formulario_id` (`respuesta_formulario_id`),
  ADD KEY `pregunta_id` (`pregunta_id`);

--
-- Indices de la tabla `respuestas_formulario`
--
ALTER TABLE `respuestas_formulario`
  ADD PRIMARY KEY (`id`),
  ADD KEY `formulario_id` (`formulario_id`),
  ADD KEY `usuario_id` (`usuario_id`),
  ADD KEY `programa_id` (`programa_id`);

--
-- Indices de la tabla `secciones`
--
ALTER TABLE `secciones`
  ADD PRIMARY KEY (`id`),
  ADD KEY `formulario_id` (`formulario_id`),
  ADD KEY `fk_seccion_pregunta_ref` (`pregunta_referencia_id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `correo` (`correo`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `formularios`
--
ALTER TABLE `formularios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT de la tabla `formularios_programas`
--
ALTER TABLE `formularios_programas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT de la tabla `historial_acciones`
--
ALTER TABLE `historial_acciones`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=145;

--
-- AUTO_INCREMENT de la tabla `obligatoriedad_programa`
--
ALTER TABLE `obligatoriedad_programa`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `preguntas`
--
ALTER TABLE `preguntas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT de la tabla `programas`
--
ALTER TABLE `programas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `respuestas_detalle`
--
ALTER TABLE `respuestas_detalle`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT de la tabla `respuestas_formulario`
--
ALTER TABLE `respuestas_formulario`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `secciones`
--
ALTER TABLE `secciones`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `formularios`
--
ALTER TABLE `formularios`
  ADD CONSTRAINT `formularios_ibfk_1` FOREIGN KEY (`usuario_creador_id`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `formularios_programas`
--
ALTER TABLE `formularios_programas`
  ADD CONSTRAINT `formularios_programas_ibfk_1` FOREIGN KEY (`formulario_id`) REFERENCES `formularios` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `formularios_programas_ibfk_2` FOREIGN KEY (`programa_id`) REFERENCES `programas` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `historial_acciones`
--
ALTER TABLE `historial_acciones`
  ADD CONSTRAINT `historial_acciones_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `obligatoriedad_programa`
--
ALTER TABLE `obligatoriedad_programa`
  ADD CONSTRAINT `obligatoriedad_programa_ibfk_1` FOREIGN KEY (`pregunta_id`) REFERENCES `preguntas` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `obligatoriedad_programa_ibfk_2` FOREIGN KEY (`programa_id`) REFERENCES `programas` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `preguntas`
--
ALTER TABLE `preguntas`
  ADD CONSTRAINT `preguntas_ibfk_1` FOREIGN KEY (`seccion_id`) REFERENCES `secciones` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `respuestas_detalle`
--
ALTER TABLE `respuestas_detalle`
  ADD CONSTRAINT `respuestas_detalle_ibfk_1` FOREIGN KEY (`respuesta_formulario_id`) REFERENCES `respuestas_formulario` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `respuestas_detalle_ibfk_2` FOREIGN KEY (`pregunta_id`) REFERENCES `preguntas` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `respuestas_formulario`
--
ALTER TABLE `respuestas_formulario`
  ADD CONSTRAINT `respuestas_formulario_ibfk_1` FOREIGN KEY (`formulario_id`) REFERENCES `formularios` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `respuestas_formulario_ibfk_2` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `respuestas_formulario_ibfk_3` FOREIGN KEY (`programa_id`) REFERENCES `programas` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `secciones`
--
ALTER TABLE `secciones`
  ADD CONSTRAINT `fk_seccion_pregunta_ref` FOREIGN KEY (`pregunta_referencia_id`) REFERENCES `preguntas` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `secciones_ibfk_1` FOREIGN KEY (`formulario_id`) REFERENCES `formularios` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
