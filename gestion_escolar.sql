-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 05-11-2025 a las 00:06:43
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
-- Base de datos: `gestion_escolar`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `administrador`
--
-- Creación: 11-10-2025 a las 01:12:39
-- Última actualización: 19-10-2025 a las 23:41:31
--

CREATE TABLE `administrador` (
  `id_admin` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ajedrez`
--
-- Creación: 17-09-2025 a las 18:54:43
-- Última actualización: 16-10-2025 a las 19:12:27
--

CREATE TABLE `ajedrez` (
  `id` int(11) NOT NULL,
  `Nombre` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Matricula` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Semestre_y_Grupo` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Especialidad` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `artesanias`
--
-- Creación: 18-09-2025 a las 19:22:38
-- Última actualización: 17-10-2025 a las 19:47:41
--

CREATE TABLE `artesanias` (
  `id` int(11) NOT NULL,
  `Nombre` varchar(255) NOT NULL,
  `Matricula` varchar(30) NOT NULL,
  `Semestre_y_Grupo` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Especialidad` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `asistencias_ajedrez`
--
-- Creación: 18-09-2025 a las 16:33:26
-- Última actualización: 20-10-2025 a las 16:41:16
--

CREATE TABLE `asistencias_ajedrez` (
  `id` int(11) NOT NULL,
  `alumno_id` int(11) NOT NULL,
  `club` varchar(50) NOT NULL,
  `clase_1` tinyint(1) DEFAULT 0,
  `clase_2` tinyint(1) DEFAULT 0,
  `clase_3` tinyint(1) DEFAULT 0,
  `clase_4` tinyint(1) DEFAULT 0,
  `clase_5` tinyint(1) DEFAULT 0,
  `clase_6` tinyint(1) DEFAULT 0,
  `clase_7` tinyint(1) DEFAULT 0,
  `clase_8` tinyint(1) DEFAULT 0,
  `clase_9` tinyint(1) DEFAULT 0,
  `clase_10` tinyint(1) DEFAULT 0,
  `clase_11` tinyint(1) DEFAULT 0,
  `clase_12` tinyint(1) DEFAULT 0,
  `clase_13` tinyint(1) DEFAULT 0,
  `clase_14` tinyint(1) DEFAULT 0,
  `clase_15` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `asistencias_artesanias`
--
-- Creación: 18-09-2025 a las 19:19:37
-- Última actualización: 16-10-2025 a las 19:31:28
--

CREATE TABLE `asistencias_artesanias` (
  `id` int(11) NOT NULL,
  `alumno_id` int(11) NOT NULL,
  `club` varchar(50) NOT NULL,
  `clase_1` tinyint(1) DEFAULT 0,
  `clase_2` tinyint(1) DEFAULT 0,
  `clase_3` tinyint(1) DEFAULT 0,
  `clase_4` tinyint(1) DEFAULT 0,
  `clase_5` tinyint(1) DEFAULT 0,
  `clase_6` tinyint(1) DEFAULT 0,
  `clase_7` tinyint(1) DEFAULT 0,
  `clase_8` tinyint(1) DEFAULT 0,
  `clase_9` tinyint(1) DEFAULT 0,
  `clase_10` tinyint(1) DEFAULT 0,
  `clase_11` tinyint(1) DEFAULT 0,
  `clase_12` tinyint(1) DEFAULT 0,
  `clase_13` tinyint(1) DEFAULT 0,
  `clase_14` tinyint(1) DEFAULT 0,
  `clase_15` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `asistencias_atletismo`
--
-- Creación: 22-09-2025 a las 18:49:03
-- Última actualización: 16-10-2025 a las 17:58:47
--

CREATE TABLE `asistencias_atletismo` (
  `id` int(11) NOT NULL,
  `alumno_id` int(11) NOT NULL,
  `club` varchar(50) NOT NULL,
  `clase_1` tinyint(1) DEFAULT 0,
  `clase_2` tinyint(1) DEFAULT 0,
  `clase_3` tinyint(1) DEFAULT 0,
  `clase_4` tinyint(1) DEFAULT 0,
  `clase_5` tinyint(1) DEFAULT 0,
  `clase_6` tinyint(1) DEFAULT 0,
  `clase_7` tinyint(1) DEFAULT 0,
  `clase_8` tinyint(1) DEFAULT 0,
  `clase_9` tinyint(1) DEFAULT 0,
  `clase_10` tinyint(1) DEFAULT 0,
  `clase_11` tinyint(1) DEFAULT 0,
  `clase_12` tinyint(1) DEFAULT 0,
  `clase_13` tinyint(1) DEFAULT 0,
  `clase_14` tinyint(1) DEFAULT 0,
  `clase_15` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `asistencias_banda_monumental`
--
-- Creación: 30-09-2025 a las 19:21:47
-- Última actualización: 16-10-2025 a las 18:08:21
--

CREATE TABLE `asistencias_banda_monumental` (
  `id` int(11) NOT NULL,
  `alumno_id` int(11) NOT NULL,
  `club` varchar(50) NOT NULL,
  `clase_1` tinyint(1) DEFAULT 0,
  `clase_2` tinyint(1) DEFAULT 0,
  `clase_3` tinyint(1) DEFAULT 0,
  `clase_4` tinyint(1) DEFAULT 0,
  `clase_5` tinyint(1) DEFAULT 0,
  `clase_6` tinyint(1) DEFAULT 0,
  `clase_7` tinyint(1) DEFAULT 0,
  `clase_8` tinyint(1) DEFAULT 0,
  `clase_9` tinyint(1) DEFAULT 0,
  `clase_10` tinyint(1) DEFAULT 0,
  `clase_11` tinyint(1) DEFAULT 0,
  `clase_12` tinyint(1) DEFAULT 0,
  `clase_13` tinyint(1) DEFAULT 0,
  `clase_14` tinyint(1) DEFAULT 0,
  `clase_15` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `asistencias_banda_reglamentaria`
--
-- Creación: 22-09-2025 a las 18:49:27
-- Última actualización: 16-10-2025 a las 18:03:47
--

CREATE TABLE `asistencias_banda_reglamentaria` (
  `id` int(11) NOT NULL,
  `alumno_id` int(11) NOT NULL,
  `club` varchar(50) NOT NULL,
  `clase_1` tinyint(1) DEFAULT 0,
  `clase_2` tinyint(1) DEFAULT 0,
  `clase_3` tinyint(1) DEFAULT 0,
  `clase_4` tinyint(1) DEFAULT 0,
  `clase_5` tinyint(1) DEFAULT 0,
  `clase_6` tinyint(1) DEFAULT 0,
  `clase_7` tinyint(1) DEFAULT 0,
  `clase_8` tinyint(1) DEFAULT 0,
  `clase_9` tinyint(1) DEFAULT 0,
  `clase_10` tinyint(1) DEFAULT 0,
  `clase_11` tinyint(1) DEFAULT 0,
  `clase_12` tinyint(1) DEFAULT 0,
  `clase_13` tinyint(1) DEFAULT 0,
  `clase_14` tinyint(1) DEFAULT 0,
  `clase_15` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `asistencias_banderolas`
--
-- Creación: 24-09-2025 a las 16:14:19
-- Última actualización: 16-10-2025 a las 18:16:16
--

CREATE TABLE `asistencias_banderolas` (
  `id` int(11) NOT NULL,
  `alumno_id` int(11) NOT NULL,
  `club` varchar(50) NOT NULL,
  `clase_1` tinyint(1) DEFAULT 0,
  `clase_2` tinyint(1) DEFAULT 0,
  `clase_3` tinyint(1) DEFAULT 0,
  `clase_4` tinyint(1) DEFAULT 0,
  `clase_5` tinyint(1) DEFAULT 0,
  `clase_6` tinyint(1) DEFAULT 0,
  `clase_7` tinyint(1) DEFAULT 0,
  `clase_8` tinyint(1) DEFAULT 0,
  `clase_9` tinyint(1) DEFAULT 0,
  `clase_10` tinyint(1) DEFAULT 0,
  `clase_11` tinyint(1) DEFAULT 0,
  `clase_12` tinyint(1) DEFAULT 0,
  `clase_13` tinyint(1) DEFAULT 0,
  `clase_14` tinyint(1) DEFAULT 0,
  `clase_15` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `asistencias_basquetbol_femenil`
--
-- Creación: 22-09-2025 a las 18:49:43
-- Última actualización: 16-10-2025 a las 18:22:56
--

CREATE TABLE `asistencias_basquetbol_femenil` (
  `id` int(11) NOT NULL,
  `alumno_id` int(11) NOT NULL,
  `club` varchar(50) NOT NULL,
  `clase_1` tinyint(1) DEFAULT 0,
  `clase_2` tinyint(1) DEFAULT 0,
  `clase_3` tinyint(1) DEFAULT 0,
  `clase_4` tinyint(1) DEFAULT 0,
  `clase_5` tinyint(1) DEFAULT 0,
  `clase_6` tinyint(1) DEFAULT 0,
  `clase_7` tinyint(1) DEFAULT 0,
  `clase_8` tinyint(1) DEFAULT 0,
  `clase_9` tinyint(1) DEFAULT 0,
  `clase_10` tinyint(1) DEFAULT 0,
  `clase_11` tinyint(1) DEFAULT 0,
  `clase_12` tinyint(1) DEFAULT 0,
  `clase_13` tinyint(1) DEFAULT 0,
  `clase_14` tinyint(1) DEFAULT 0,
  `clase_15` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `asistencias_basquetbol_varonil`
--
-- Creación: 24-09-2025 a las 15:40:00
-- Última actualización: 16-10-2025 a las 18:31:42
--

CREATE TABLE `asistencias_basquetbol_varonil` (
  `id` int(11) NOT NULL,
  `alumno_id` int(11) NOT NULL,
  `club` varchar(50) NOT NULL,
  `clase_1` tinyint(1) DEFAULT 0,
  `clase_2` tinyint(1) DEFAULT 0,
  `clase_3` tinyint(1) DEFAULT 0,
  `clase_4` tinyint(1) DEFAULT 0,
  `clase_5` tinyint(1) DEFAULT 0,
  `clase_6` tinyint(1) DEFAULT 0,
  `clase_7` tinyint(1) DEFAULT 0,
  `clase_8` tinyint(1) DEFAULT 0,
  `clase_9` tinyint(1) DEFAULT 0,
  `clase_10` tinyint(1) DEFAULT 0,
  `clase_11` tinyint(1) DEFAULT 0,
  `clase_12` tinyint(1) DEFAULT 0,
  `clase_13` tinyint(1) DEFAULT 0,
  `clase_14` tinyint(1) DEFAULT 0,
  `clase_15` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `asistencias_bastoneras`
--
-- Creación: 24-09-2025 a las 16:01:06
-- Última actualización: 16-10-2025 a las 18:39:13
--

CREATE TABLE `asistencias_bastoneras` (
  `id` int(11) NOT NULL,
  `alumno_id` int(11) NOT NULL,
  `club` varchar(50) NOT NULL,
  `clase_1` tinyint(1) DEFAULT 0,
  `clase_2` tinyint(1) DEFAULT 0,
  `clase_3` tinyint(1) DEFAULT 0,
  `clase_4` tinyint(1) DEFAULT 0,
  `clase_5` tinyint(1) DEFAULT 0,
  `clase_6` tinyint(1) DEFAULT 0,
  `clase_7` tinyint(1) DEFAULT 0,
  `clase_8` tinyint(1) DEFAULT 0,
  `clase_9` tinyint(1) DEFAULT 0,
  `clase_10` tinyint(1) DEFAULT 0,
  `clase_11` tinyint(1) DEFAULT 0,
  `clase_12` tinyint(1) DEFAULT 0,
  `clase_13` tinyint(1) DEFAULT 0,
  `clase_14` tinyint(1) DEFAULT 0,
  `clase_15` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `asistencias_boxeo`
--
-- Creación: 22-09-2025 a las 18:50:32
-- Última actualización: 16-10-2025 a las 18:45:37
--

CREATE TABLE `asistencias_boxeo` (
  `id` int(11) NOT NULL,
  `alumno_id` int(11) NOT NULL,
  `club` varchar(50) NOT NULL,
  `clase_1` tinyint(1) DEFAULT 0,
  `clase_2` tinyint(1) DEFAULT 0,
  `clase_3` tinyint(1) DEFAULT 0,
  `clase_4` tinyint(1) DEFAULT 0,
  `clase_5` tinyint(1) DEFAULT 0,
  `clase_6` tinyint(1) DEFAULT 0,
  `clase_7` tinyint(1) DEFAULT 0,
  `clase_8` tinyint(1) DEFAULT 0,
  `clase_9` tinyint(1) DEFAULT 0,
  `clase_10` tinyint(1) DEFAULT 0,
  `clase_11` tinyint(1) DEFAULT 0,
  `clase_12` tinyint(1) DEFAULT 0,
  `clase_13` tinyint(1) DEFAULT 0,
  `clase_14` tinyint(1) DEFAULT 0,
  `clase_15` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `asistencias_dancelatino`
--
-- Creación: 24-09-2025 a las 17:12:59
-- Última actualización: 16-10-2025 a las 18:56:53
--

CREATE TABLE `asistencias_dancelatino` (
  `id` int(11) NOT NULL,
  `alumno_id` int(11) NOT NULL,
  `club` varchar(50) NOT NULL,
  `clase_1` tinyint(1) DEFAULT 0,
  `clase_2` tinyint(1) DEFAULT 0,
  `clase_3` tinyint(1) DEFAULT 0,
  `clase_4` tinyint(1) DEFAULT 0,
  `clase_5` tinyint(1) DEFAULT 0,
  `clase_6` tinyint(1) DEFAULT 0,
  `clase_7` tinyint(1) DEFAULT 0,
  `clase_8` tinyint(1) DEFAULT 0,
  `clase_9` tinyint(1) DEFAULT 0,
  `clase_10` tinyint(1) DEFAULT 0,
  `clase_11` tinyint(1) DEFAULT 0,
  `clase_12` tinyint(1) DEFAULT 0,
  `clase_13` tinyint(1) DEFAULT 0,
  `clase_14` tinyint(1) DEFAULT 0,
  `clase_15` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `asistencias_danza`
--
-- Creación: 22-09-2025 a las 18:50:46
-- Última actualización: 16-10-2025 a las 18:51:18
--

CREATE TABLE `asistencias_danza` (
  `id` int(11) NOT NULL,
  `alumno_id` int(11) NOT NULL,
  `club` varchar(50) NOT NULL,
  `clase_1` tinyint(1) DEFAULT 0,
  `clase_2` tinyint(1) DEFAULT 0,
  `clase_3` tinyint(1) DEFAULT 0,
  `clase_4` tinyint(1) DEFAULT 0,
  `clase_5` tinyint(1) DEFAULT 0,
  `clase_6` tinyint(1) DEFAULT 0,
  `clase_7` tinyint(1) DEFAULT 0,
  `clase_8` tinyint(1) DEFAULT 0,
  `clase_9` tinyint(1) DEFAULT 0,
  `clase_10` tinyint(1) DEFAULT 0,
  `clase_11` tinyint(1) DEFAULT 0,
  `clase_12` tinyint(1) DEFAULT 0,
  `clase_13` tinyint(1) DEFAULT 0,
  `clase_14` tinyint(1) DEFAULT 0,
  `clase_15` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `asistencias_dibujo`
--
-- Creación: 22-09-2025 a las 18:51:12
-- Última actualización: 16-10-2025 a las 22:53:31
--

CREATE TABLE `asistencias_dibujo` (
  `id` int(11) NOT NULL,
  `alumno_id` int(11) NOT NULL,
  `club` varchar(50) NOT NULL,
  `clase_1` tinyint(1) DEFAULT 0,
  `clase_2` tinyint(1) DEFAULT 0,
  `clase_3` tinyint(1) DEFAULT 0,
  `clase_4` tinyint(1) DEFAULT 0,
  `clase_5` tinyint(1) DEFAULT 0,
  `clase_6` tinyint(1) DEFAULT 0,
  `clase_7` tinyint(1) DEFAULT 0,
  `clase_8` tinyint(1) DEFAULT 0,
  `clase_9` tinyint(1) DEFAULT 0,
  `clase_10` tinyint(1) DEFAULT 0,
  `clase_11` tinyint(1) DEFAULT 0,
  `clase_12` tinyint(1) DEFAULT 0,
  `clase_13` tinyint(1) DEFAULT 0,
  `clase_14` tinyint(1) DEFAULT 0,
  `clase_15` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `asistencias_futbol_femenil`
--
-- Creación: 22-09-2025 a las 18:51:29
-- Última actualización: 16-10-2025 a las 19:00:04
--

CREATE TABLE `asistencias_futbol_femenil` (
  `id` int(11) NOT NULL,
  `alumno_id` int(11) NOT NULL,
  `club` varchar(50) NOT NULL,
  `clase_1` tinyint(1) DEFAULT 0,
  `clase_2` tinyint(1) DEFAULT 0,
  `clase_3` tinyint(1) DEFAULT 0,
  `clase_4` tinyint(1) DEFAULT 0,
  `clase_5` tinyint(1) DEFAULT 0,
  `clase_6` tinyint(1) DEFAULT 0,
  `clase_7` tinyint(1) DEFAULT 0,
  `clase_8` tinyint(1) DEFAULT 0,
  `clase_9` tinyint(1) DEFAULT 0,
  `clase_10` tinyint(1) DEFAULT 0,
  `clase_11` tinyint(1) DEFAULT 0,
  `clase_12` tinyint(1) DEFAULT 0,
  `clase_13` tinyint(1) DEFAULT 0,
  `clase_14` tinyint(1) DEFAULT 0,
  `clase_15` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `asistencias_futbol_varonil`
--
-- Creación: 24-09-2025 a las 18:19:35
-- Última actualización: 16-10-2025 a las 19:24:48
--

CREATE TABLE `asistencias_futbol_varonil` (
  `id` int(11) NOT NULL,
  `alumno_id` int(11) NOT NULL,
  `club` varchar(50) NOT NULL,
  `clase_1` tinyint(1) DEFAULT 0,
  `clase_2` tinyint(1) DEFAULT 0,
  `clase_3` tinyint(1) DEFAULT 0,
  `clase_4` tinyint(1) DEFAULT 0,
  `clase_5` tinyint(1) DEFAULT 0,
  `clase_6` tinyint(1) DEFAULT 0,
  `clase_7` tinyint(1) DEFAULT 0,
  `clase_8` tinyint(1) DEFAULT 0,
  `clase_9` tinyint(1) DEFAULT 0,
  `clase_10` tinyint(1) DEFAULT 0,
  `clase_11` tinyint(1) DEFAULT 0,
  `clase_12` tinyint(1) DEFAULT 0,
  `clase_13` tinyint(1) DEFAULT 0,
  `clase_14` tinyint(1) DEFAULT 0,
  `clase_15` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `asistencias_idiomas`
--
-- Creación: 24-09-2025 a las 18:35:14
-- Última actualización: 16-10-2025 a las 19:08:59
--

CREATE TABLE `asistencias_idiomas` (
  `id` int(11) NOT NULL,
  `alumno_id` int(11) NOT NULL,
  `club` varchar(50) NOT NULL,
  `clase_1` tinyint(1) DEFAULT 0,
  `clase_2` tinyint(1) DEFAULT 0,
  `clase_3` tinyint(1) DEFAULT 0,
  `clase_4` tinyint(1) DEFAULT 0,
  `clase_5` tinyint(1) DEFAULT 0,
  `clase_6` tinyint(1) DEFAULT 0,
  `clase_7` tinyint(1) DEFAULT 0,
  `clase_8` tinyint(1) DEFAULT 0,
  `clase_9` tinyint(1) DEFAULT 0,
  `clase_10` tinyint(1) DEFAULT 0,
  `clase_11` tinyint(1) DEFAULT 0,
  `clase_12` tinyint(1) DEFAULT 0,
  `clase_13` tinyint(1) DEFAULT 0,
  `clase_14` tinyint(1) DEFAULT 0,
  `clase_15` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `asistencias_manualidades`
--
-- Creación: 22-09-2025 a las 18:51:58
-- Última actualización: 16-10-2025 a las 19:03:35
--

CREATE TABLE `asistencias_manualidades` (
  `id` int(11) NOT NULL,
  `alumno_id` int(11) NOT NULL,
  `club` varchar(50) NOT NULL,
  `clase_1` tinyint(1) DEFAULT 0,
  `clase_2` tinyint(1) DEFAULT 0,
  `clase_3` tinyint(1) DEFAULT 0,
  `clase_4` tinyint(1) DEFAULT 0,
  `clase_5` tinyint(1) DEFAULT 0,
  `clase_6` tinyint(1) DEFAULT 0,
  `clase_7` tinyint(1) DEFAULT 0,
  `clase_8` tinyint(1) DEFAULT 0,
  `clase_9` tinyint(1) DEFAULT 0,
  `clase_10` tinyint(1) DEFAULT 0,
  `clase_11` tinyint(1) DEFAULT 0,
  `clase_12` tinyint(1) DEFAULT 0,
  `clase_13` tinyint(1) DEFAULT 0,
  `clase_14` tinyint(1) DEFAULT 0,
  `clase_15` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `asistencias_mariachi`
--
-- Creación: 24-09-2025 a las 18:47:36
-- Última actualización: 16-10-2025 a las 22:57:37
--

CREATE TABLE `asistencias_mariachi` (
  `id` int(11) NOT NULL,
  `alumno_id` int(11) NOT NULL,
  `club` varchar(50) NOT NULL,
  `clase_1` tinyint(1) DEFAULT 0,
  `clase_2` tinyint(1) DEFAULT 0,
  `clase_3` tinyint(1) DEFAULT 0,
  `clase_4` tinyint(1) DEFAULT 0,
  `clase_5` tinyint(1) DEFAULT 0,
  `clase_6` tinyint(1) DEFAULT 0,
  `clase_7` tinyint(1) DEFAULT 0,
  `clase_8` tinyint(1) DEFAULT 0,
  `clase_9` tinyint(1) DEFAULT 0,
  `clase_10` tinyint(1) DEFAULT 0,
  `clase_11` tinyint(1) DEFAULT 0,
  `clase_12` tinyint(1) DEFAULT 0,
  `clase_13` tinyint(1) DEFAULT 0,
  `clase_14` tinyint(1) DEFAULT 0,
  `clase_15` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `asistencias_panderos`
--
-- Creación: 22-09-2025 a las 18:52:16
-- Última actualización: 16-10-2025 a las 19:16:55
--

CREATE TABLE `asistencias_panderos` (
  `id` int(11) NOT NULL,
  `alumno_id` int(11) NOT NULL,
  `club` varchar(50) NOT NULL,
  `clase_1` tinyint(1) DEFAULT 0,
  `clase_2` tinyint(1) DEFAULT 0,
  `clase_3` tinyint(1) DEFAULT 0,
  `clase_4` tinyint(1) DEFAULT 0,
  `clase_5` tinyint(1) DEFAULT 0,
  `clase_6` tinyint(1) DEFAULT 0,
  `clase_7` tinyint(1) DEFAULT 0,
  `clase_8` tinyint(1) DEFAULT 0,
  `clase_9` tinyint(1) DEFAULT 0,
  `clase_10` tinyint(1) DEFAULT 0,
  `clase_11` tinyint(1) DEFAULT 0,
  `clase_12` tinyint(1) DEFAULT 0,
  `clase_13` tinyint(1) DEFAULT 0,
  `clase_14` tinyint(1) DEFAULT 0,
  `clase_15` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `asistencias_robotica`
--
-- Creación: 30-09-2025 a las 16:20:32
-- Última actualización: 16-10-2025 a las 22:48:46
--

CREATE TABLE `asistencias_robotica` (
  `id` int(11) NOT NULL,
  `alumno_id` int(11) NOT NULL,
  `club` varchar(50) NOT NULL,
  `clase_1` tinyint(1) DEFAULT 0,
  `clase_2` tinyint(1) DEFAULT 0,
  `clase_3` tinyint(1) DEFAULT 0,
  `clase_4` tinyint(1) DEFAULT 0,
  `clase_5` tinyint(1) DEFAULT 0,
  `clase_6` tinyint(1) DEFAULT 0,
  `clase_7` tinyint(1) DEFAULT 0,
  `clase_8` tinyint(1) DEFAULT 0,
  `clase_9` tinyint(1) DEFAULT 0,
  `clase_10` tinyint(1) DEFAULT 0,
  `clase_11` tinyint(1) DEFAULT 0,
  `clase_12` tinyint(1) DEFAULT 0,
  `clase_13` tinyint(1) DEFAULT 0,
  `clase_14` tinyint(1) DEFAULT 0,
  `clase_15` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `asistencias_rondalla`
--
-- Creación: 09-09-2025 a las 19:23:10
-- Última actualización: 16-10-2025 a las 19:22:16
--

CREATE TABLE `asistencias_rondalla` (
  `id` int(11) NOT NULL,
  `alumno_id` int(11) NOT NULL,
  `club` varchar(50) NOT NULL,
  `clase_1` tinyint(1) DEFAULT 0,
  `clase_2` tinyint(1) DEFAULT 0,
  `clase_3` tinyint(1) DEFAULT 0,
  `clase_4` tinyint(1) DEFAULT 0,
  `clase_5` tinyint(1) DEFAULT 0,
  `clase_6` tinyint(1) DEFAULT 0,
  `clase_7` tinyint(1) DEFAULT 0,
  `clase_8` tinyint(1) DEFAULT 0,
  `clase_9` tinyint(1) DEFAULT 0,
  `clase_10` tinyint(1) DEFAULT 0,
  `clase_11` tinyint(1) DEFAULT 0,
  `clase_12` tinyint(1) DEFAULT 0,
  `clase_13` tinyint(1) DEFAULT 0,
  `clase_14` tinyint(1) DEFAULT 0,
  `clase_15` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `asistencias_suertes_charras`
--
-- Creación: 30-09-2025 a las 16:21:09
-- Última actualización: 16-10-2025 a las 23:05:13
--

CREATE TABLE `asistencias_suertes_charras` (
  `id` int(11) NOT NULL,
  `alumno_id` int(11) NOT NULL,
  `club` varchar(50) NOT NULL,
  `clase_1` tinyint(1) DEFAULT 0,
  `clase_2` tinyint(1) DEFAULT 0,
  `clase_3` tinyint(1) DEFAULT 0,
  `clase_4` tinyint(1) DEFAULT 0,
  `clase_5` tinyint(1) DEFAULT 0,
  `clase_6` tinyint(1) DEFAULT 0,
  `clase_7` tinyint(1) DEFAULT 0,
  `clase_8` tinyint(1) DEFAULT 0,
  `clase_9` tinyint(1) DEFAULT 0,
  `clase_10` tinyint(1) DEFAULT 0,
  `clase_11` tinyint(1) DEFAULT 0,
  `clase_12` tinyint(1) DEFAULT 0,
  `clase_13` tinyint(1) DEFAULT 0,
  `clase_14` tinyint(1) DEFAULT 0,
  `clase_15` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `asistencias_taekwondo`
--
-- Creación: 30-09-2025 a las 16:20:50
-- Última actualización: 16-10-2025 a las 22:45:03
--

CREATE TABLE `asistencias_taekwondo` (
  `id` int(11) NOT NULL,
  `alumno_id` int(11) NOT NULL,
  `club` varchar(50) NOT NULL,
  `clase_1` tinyint(1) DEFAULT 0,
  `clase_2` tinyint(1) DEFAULT 0,
  `clase_3` tinyint(1) DEFAULT 0,
  `clase_4` tinyint(1) DEFAULT 0,
  `clase_5` tinyint(1) DEFAULT 0,
  `clase_6` tinyint(1) DEFAULT 0,
  `clase_7` tinyint(1) DEFAULT 0,
  `clase_8` tinyint(1) DEFAULT 0,
  `clase_9` tinyint(1) DEFAULT 0,
  `clase_10` tinyint(1) DEFAULT 0,
  `clase_11` tinyint(1) DEFAULT 0,
  `clase_12` tinyint(1) DEFAULT 0,
  `clase_13` tinyint(1) DEFAULT 0,
  `clase_14` tinyint(1) DEFAULT 0,
  `clase_15` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `asistencias_teatro`
--
-- Creación: 22-09-2025 a las 18:52:45
--

CREATE TABLE `asistencias_teatro` (
  `id` int(11) NOT NULL,
  `alumno_id` int(11) NOT NULL,
  `club` varchar(50) NOT NULL,
  `clase_1` tinyint(1) DEFAULT 0,
  `clase_2` tinyint(1) DEFAULT 0,
  `clase_3` tinyint(1) DEFAULT 0,
  `clase_4` tinyint(1) DEFAULT 0,
  `clase_5` tinyint(1) DEFAULT 0,
  `clase_6` tinyint(1) DEFAULT 0,
  `clase_7` tinyint(1) DEFAULT 0,
  `clase_8` tinyint(1) DEFAULT 0,
  `clase_9` tinyint(1) DEFAULT 0,
  `clase_10` tinyint(1) DEFAULT 0,
  `clase_11` tinyint(1) DEFAULT 0,
  `clase_12` tinyint(1) DEFAULT 0,
  `clase_13` tinyint(1) DEFAULT 0,
  `clase_14` tinyint(1) DEFAULT 0,
  `clase_15` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `asistencias_volibol_femenil`
--
-- Creación: 30-09-2025 a las 16:20:09
-- Última actualización: 16-10-2025 a las 23:02:00
--

CREATE TABLE `asistencias_volibol_femenil` (
  `id` int(11) NOT NULL,
  `alumno_id` int(11) NOT NULL,
  `club` varchar(50) NOT NULL,
  `clase_1` tinyint(1) DEFAULT 0,
  `clase_2` tinyint(1) DEFAULT 0,
  `clase_3` tinyint(1) DEFAULT 0,
  `clase_4` tinyint(1) DEFAULT 0,
  `clase_5` tinyint(1) DEFAULT 0,
  `clase_6` tinyint(1) DEFAULT 0,
  `clase_7` tinyint(1) DEFAULT 0,
  `clase_8` tinyint(1) DEFAULT 0,
  `clase_9` tinyint(1) DEFAULT 0,
  `clase_10` tinyint(1) DEFAULT 0,
  `clase_11` tinyint(1) DEFAULT 0,
  `clase_12` tinyint(1) DEFAULT 0,
  `clase_13` tinyint(1) DEFAULT 0,
  `clase_14` tinyint(1) DEFAULT 0,
  `clase_15` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `asistencias_volibol_varonil`
--
-- Creación: 30-09-2025 a las 16:19:58
-- Última actualización: 16-10-2025 a las 23:09:23
--

CREATE TABLE `asistencias_volibol_varonil` (
  `id` int(11) NOT NULL,
  `alumno_id` int(11) NOT NULL,
  `club` varchar(50) NOT NULL,
  `clase_1` tinyint(1) DEFAULT 0,
  `clase_2` tinyint(1) DEFAULT 0,
  `clase_3` tinyint(1) DEFAULT 0,
  `clase_4` tinyint(1) DEFAULT 0,
  `clase_5` tinyint(1) DEFAULT 0,
  `clase_6` tinyint(1) DEFAULT 0,
  `clase_7` tinyint(1) DEFAULT 0,
  `clase_8` tinyint(1) DEFAULT 0,
  `clase_9` tinyint(1) DEFAULT 0,
  `clase_10` tinyint(1) DEFAULT 0,
  `clase_11` tinyint(1) DEFAULT 0,
  `clase_12` tinyint(1) DEFAULT 0,
  `clase_13` tinyint(1) DEFAULT 0,
  `clase_14` tinyint(1) DEFAULT 0,
  `clase_15` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `atletismo`
--
-- Creación: 23-09-2025 a las 17:08:20
-- Última actualización: 17-10-2025 a las 19:48:15
--

CREATE TABLE `atletismo` (
  `id` int(11) NOT NULL,
  `Nombre` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Matricula` varchar(30) NOT NULL,
  `Semestre_y_Grupo` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Especialidad` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `banda_monumental`
--
-- Creación: 23-09-2025 a las 18:18:13
-- Última actualización: 17-10-2025 a las 19:49:31
--

CREATE TABLE `banda_monumental` (
  `id` int(11) NOT NULL,
  `Nombre` varchar(255) NOT NULL,
  `Matricula` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Semestre_y_Grupo` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Especialidad` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `banda_reglamentaria`
--
-- Creación: 23-09-2025 a las 17:47:20
-- Última actualización: 17-10-2025 a las 19:48:53
--

CREATE TABLE `banda_reglamentaria` (
  `id` int(11) NOT NULL,
  `Nombre` varchar(255) NOT NULL,
  `Matricula` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Semestre_y_Grupo` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Especialidad` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `banderolas`
--
-- Creación: 24-09-2025 a las 16:13:55
-- Última actualización: 17-10-2025 a las 19:50:00
--

CREATE TABLE `banderolas` (
  `id` int(11) NOT NULL,
  `Nombre` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Matricula` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Semestre_y_Grupo` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Especialidad` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `basquetbol_femenil`
--
-- Creación: 23-09-2025 a las 18:43:29
-- Última actualización: 17-10-2025 a las 19:50:44
--

CREATE TABLE `basquetbol_femenil` (
  `id` int(11) NOT NULL,
  `Nombre` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Matricula` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Semestre_y_Grupo` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Especialidad` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `basquetbol_varonil`
--
-- Creación: 24-09-2025 a las 15:40:16
-- Última actualización: 17-10-2025 a las 19:51:24
--

CREATE TABLE `basquetbol_varonil` (
  `id` int(11) NOT NULL,
  `Nombre` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Matricula` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Semestre_y_Grupo` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Especialidad` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `bastoneras`
--
-- Creación: 24-09-2025 a las 16:00:15
-- Última actualización: 17-10-2025 a las 19:51:55
--

CREATE TABLE `bastoneras` (
  `id` int(11) NOT NULL,
  `Nombre` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Matricula` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Semestre_y_Grupo` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Especialidad` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `boletas`
--
-- Creación: 21-06-2025 a las 21:22:36
-- Última actualización: 20-10-2025 a las 17:04:53
--

CREATE TABLE `boletas` (
  `id` int(11) NOT NULL,
  `alumno_id` int(11) NOT NULL,
  `club` varchar(50) NOT NULL,
  `contenido` longtext NOT NULL,
  `fecha_envio` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `boxeo`
--
-- Creación: 24-09-2025 a las 16:33:58
-- Última actualización: 17-10-2025 a las 19:52:27
--

CREATE TABLE `boxeo` (
  `id` int(11) NOT NULL,
  `Nombre` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Matricula` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Semestre_y_Grupo` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Especialidad` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `dancelatino`
--
-- Creación: 24-09-2025 a las 17:12:10
-- Última actualización: 17-10-2025 a las 19:53:40
--

CREATE TABLE `dancelatino` (
  `id` int(11) NOT NULL,
  `Nombre` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Matricula` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Semestre_y_Grupo` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Especialidad` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `danza`
--
-- Creación: 24-09-2025 a las 16:50:08
-- Última actualización: 17-10-2025 a las 19:53:00
--

CREATE TABLE `danza` (
  `id` int(11) NOT NULL,
  `Nombre` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Matricula` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Semestre_y_Grupo` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Especialidad` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `dibujo`
--
-- Creación: 24-09-2025 a las 17:28:46
-- Última actualización: 17-10-2025 a las 19:58:36
--

CREATE TABLE `dibujo` (
  `id` int(11) NOT NULL,
  `Nombre` varchar(255) NOT NULL,
  `Matricula` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Semestre_y_Grupo` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Especialidad` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `futbol_femenil`
--
-- Creación: 24-09-2025 a las 17:46:06
-- Última actualización: 17-10-2025 a las 19:54:13
--

CREATE TABLE `futbol_femenil` (
  `id` int(11) NOT NULL,
  `Nombre` varchar(255) NOT NULL,
  `Matricula` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Semestre_y_Grupo` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Especialidad` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `futbol_varonil`
--
-- Creación: 24-09-2025 a las 18:19:16
-- Última actualización: 17-10-2025 a las 19:57:12
--

CREATE TABLE `futbol_varonil` (
  `id` int(11) NOT NULL,
  `Nombre` varchar(255) NOT NULL,
  `Matricula` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Semestre_y_Grupo` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Especialidad` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `idiomas`
--
-- Creación: 24-09-2025 a las 18:34:46
-- Última actualización: 17-10-2025 a las 19:55:17
--

CREATE TABLE `idiomas` (
  `id` int(11) NOT NULL,
  `Nombre` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Matricula` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Semestre_y_Grupo` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Especialidad` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `maestros`
--
-- Creación: 22-09-2025 a las 16:16:08
-- Última actualización: 19-10-2025 a las 23:44:33
--

CREATE TABLE `maestros` (
  `id_maestro` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `maestro_clubes`
--
-- Creación: 22-09-2025 a las 16:16:08
-- Última actualización: 16-10-2025 a las 17:11:03
--

CREATE TABLE `maestro_clubes` (
  `id` int(11) NOT NULL,
  `id_maestro` int(11) NOT NULL,
  `club` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `manualidades`
--
-- Creación: 24-09-2025 a las 19:05:50
-- Última actualización: 17-10-2025 a las 19:54:42
--

CREATE TABLE `manualidades` (
  `id` int(11) NOT NULL,
  `Nombre` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Matricula` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Semestre_y_Grupo` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Especialidad` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `mariachi`
--
-- Creación: 24-09-2025 a las 18:46:58
-- Última actualización: 17-10-2025 a las 19:59:02
--

CREATE TABLE `mariachi` (
  `id` int(11) NOT NULL,
  `Nombre` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Matricula` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Semestre_y_Grupo` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Especialidad` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `panderos`
--
-- Creación: 24-09-2025 a las 15:59:32
-- Última actualización: 17-10-2025 a las 19:55:47
--

CREATE TABLE `panderos` (
  `id` int(11) NOT NULL,
  `Nombre` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Matricula` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Semestre_y_Grupo` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Especialidad` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `robotica`
--
-- Creación: 30-09-2025 a las 16:19:18
-- Última actualización: 17-10-2025 a las 19:58:13
--

CREATE TABLE `robotica` (
  `id` int(11) NOT NULL,
  `Nombre` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Matricula` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Semestre_y_Grupo` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Especialidad` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `rondalla`
--
-- Creación: 06-10-2025 a las 18:33:00
-- Última actualización: 17-10-2025 a las 19:56:46
--

CREATE TABLE `rondalla` (
  `id` int(11) NOT NULL,
  `Nombre` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Matricula` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Semestre_y_Grupo` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Especialidad` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `suertes_charras`
--
-- Creación: 30-09-2025 a las 16:19:28
-- Última actualización: 17-10-2025 a las 20:00:28
--

CREATE TABLE `suertes_charras` (
  `id` int(11) NOT NULL,
  `Nombre` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Matricula` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Semestre_y_Grupo` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Especialidad` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `taekwondo`
--
-- Creación: 30-09-2025 a las 16:18:02
-- Última actualización: 17-10-2025 a las 19:57:42
--

CREATE TABLE `taekwondo` (
  `id` int(11) NOT NULL,
  `Nombre` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Matricula` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Semestre_y_Grupo` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Especialidad` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `volibol_femenil`
--
-- Creación: 07-10-2025 a las 17:38:03
-- Última actualización: 17-10-2025 a las 19:59:59
--

CREATE TABLE `volibol_femenil` (
  `id` int(11) NOT NULL,
  `Nombre` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Matricula` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Semestre_y_Grupo` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Especialidad` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `volibol_varonil`
--
-- Creación: 30-09-2025 a las 16:18:34
-- Última actualización: 17-10-2025 a las 20:00:57
--

CREATE TABLE `volibol_varonil` (
  `id` int(11) NOT NULL,
  `Nombre` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Matricula` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Semestre_y_Grupo` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Especialidad` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `administrador`
--
ALTER TABLE `administrador`
  ADD PRIMARY KEY (`id_admin`);

--
-- Indices de la tabla `ajedrez`
--
ALTER TABLE `ajedrez`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `artesanias`
--
ALTER TABLE `artesanias`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `asistencias_ajedrez`
--
ALTER TABLE `asistencias_ajedrez`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `alumno_id` (`alumno_id`,`club`);

--
-- Indices de la tabla `asistencias_artesanias`
--
ALTER TABLE `asistencias_artesanias`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `alumno_id` (`alumno_id`,`club`);

--
-- Indices de la tabla `asistencias_atletismo`
--
ALTER TABLE `asistencias_atletismo`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `alumno_id` (`alumno_id`,`club`);

--
-- Indices de la tabla `asistencias_banda_monumental`
--
ALTER TABLE `asistencias_banda_monumental`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `alumno_id` (`alumno_id`,`club`);

--
-- Indices de la tabla `asistencias_banda_reglamentaria`
--
ALTER TABLE `asistencias_banda_reglamentaria`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `alumno_id` (`alumno_id`,`club`);

--
-- Indices de la tabla `asistencias_banderolas`
--
ALTER TABLE `asistencias_banderolas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `alumno_id` (`alumno_id`,`club`);

--
-- Indices de la tabla `asistencias_basquetbol_femenil`
--
ALTER TABLE `asistencias_basquetbol_femenil`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `alumno_id` (`alumno_id`,`club`);

--
-- Indices de la tabla `asistencias_basquetbol_varonil`
--
ALTER TABLE `asistencias_basquetbol_varonil`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `alumno_id` (`alumno_id`,`club`);

--
-- Indices de la tabla `asistencias_bastoneras`
--
ALTER TABLE `asistencias_bastoneras`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `alumno_id` (`alumno_id`,`club`);

--
-- Indices de la tabla `asistencias_boxeo`
--
ALTER TABLE `asistencias_boxeo`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `alumno_id` (`alumno_id`,`club`);

--
-- Indices de la tabla `asistencias_dancelatino`
--
ALTER TABLE `asistencias_dancelatino`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `alumno_id` (`alumno_id`,`club`);

--
-- Indices de la tabla `asistencias_danza`
--
ALTER TABLE `asistencias_danza`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `alumno_id` (`alumno_id`,`club`);

--
-- Indices de la tabla `asistencias_dibujo`
--
ALTER TABLE `asistencias_dibujo`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `alumno_id` (`alumno_id`,`club`);

--
-- Indices de la tabla `asistencias_futbol_femenil`
--
ALTER TABLE `asistencias_futbol_femenil`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `alumno_id` (`alumno_id`,`club`);

--
-- Indices de la tabla `asistencias_futbol_varonil`
--
ALTER TABLE `asistencias_futbol_varonil`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `alumno_id` (`alumno_id`,`club`);

--
-- Indices de la tabla `asistencias_idiomas`
--
ALTER TABLE `asistencias_idiomas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `alumno_id` (`alumno_id`,`club`);

--
-- Indices de la tabla `asistencias_manualidades`
--
ALTER TABLE `asistencias_manualidades`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `alumno_id` (`alumno_id`,`club`);

--
-- Indices de la tabla `asistencias_mariachi`
--
ALTER TABLE `asistencias_mariachi`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `alumno_id` (`alumno_id`,`club`);

--
-- Indices de la tabla `asistencias_panderos`
--
ALTER TABLE `asistencias_panderos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `alumno_id` (`alumno_id`,`club`);

--
-- Indices de la tabla `asistencias_robotica`
--
ALTER TABLE `asistencias_robotica`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `alumno_id` (`alumno_id`,`club`);

--
-- Indices de la tabla `asistencias_rondalla`
--
ALTER TABLE `asistencias_rondalla`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `alumno_id` (`alumno_id`,`club`);

--
-- Indices de la tabla `asistencias_suertes_charras`
--
ALTER TABLE `asistencias_suertes_charras`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `alumno_id` (`alumno_id`,`club`);

--
-- Indices de la tabla `asistencias_taekwondo`
--
ALTER TABLE `asistencias_taekwondo`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `alumno_id` (`alumno_id`,`club`);

--
-- Indices de la tabla `asistencias_teatro`
--
ALTER TABLE `asistencias_teatro`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `alumno_id` (`alumno_id`,`club`);

--
-- Indices de la tabla `asistencias_volibol_femenil`
--
ALTER TABLE `asistencias_volibol_femenil`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `alumno_id` (`alumno_id`,`club`);

--
-- Indices de la tabla `asistencias_volibol_varonil`
--
ALTER TABLE `asistencias_volibol_varonil`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `alumno_id` (`alumno_id`,`club`);

--
-- Indices de la tabla `atletismo`
--
ALTER TABLE `atletismo`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `banda_monumental`
--
ALTER TABLE `banda_monumental`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `banda_reglamentaria`
--
ALTER TABLE `banda_reglamentaria`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `banderolas`
--
ALTER TABLE `banderolas`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `basquetbol_femenil`
--
ALTER TABLE `basquetbol_femenil`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `basquetbol_varonil`
--
ALTER TABLE `basquetbol_varonil`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `bastoneras`
--
ALTER TABLE `bastoneras`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `boletas`
--
ALTER TABLE `boletas`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `boxeo`
--
ALTER TABLE `boxeo`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `dancelatino`
--
ALTER TABLE `dancelatino`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `danza`
--
ALTER TABLE `danza`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `dibujo`
--
ALTER TABLE `dibujo`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `futbol_femenil`
--
ALTER TABLE `futbol_femenil`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `futbol_varonil`
--
ALTER TABLE `futbol_varonil`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `idiomas`
--
ALTER TABLE `idiomas`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `maestros`
--
ALTER TABLE `maestros`
  ADD PRIMARY KEY (`id_maestro`);

--
-- Indices de la tabla `maestro_clubes`
--
ALTER TABLE `maestro_clubes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_maestro` (`id_maestro`);

--
-- Indices de la tabla `manualidades`
--
ALTER TABLE `manualidades`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `mariachi`
--
ALTER TABLE `mariachi`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `panderos`
--
ALTER TABLE `panderos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `robotica`
--
ALTER TABLE `robotica`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `rondalla`
--
ALTER TABLE `rondalla`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `suertes_charras`
--
ALTER TABLE `suertes_charras`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `taekwondo`
--
ALTER TABLE `taekwondo`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `volibol_femenil`
--
ALTER TABLE `volibol_femenil`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `volibol_varonil`
--
ALTER TABLE `volibol_varonil`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `administrador`
--
ALTER TABLE `administrador`
  MODIFY `id_admin` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `ajedrez`
--
ALTER TABLE `ajedrez`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `artesanias`
--
ALTER TABLE `artesanias`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `asistencias_ajedrez`
--
ALTER TABLE `asistencias_ajedrez`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `asistencias_artesanias`
--
ALTER TABLE `asistencias_artesanias`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `asistencias_atletismo`
--
ALTER TABLE `asistencias_atletismo`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `asistencias_banda_monumental`
--
ALTER TABLE `asistencias_banda_monumental`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `asistencias_banda_reglamentaria`
--
ALTER TABLE `asistencias_banda_reglamentaria`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `asistencias_banderolas`
--
ALTER TABLE `asistencias_banderolas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `asistencias_basquetbol_femenil`
--
ALTER TABLE `asistencias_basquetbol_femenil`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `asistencias_basquetbol_varonil`
--
ALTER TABLE `asistencias_basquetbol_varonil`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `asistencias_bastoneras`
--
ALTER TABLE `asistencias_bastoneras`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `asistencias_boxeo`
--
ALTER TABLE `asistencias_boxeo`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `asistencias_dancelatino`
--
ALTER TABLE `asistencias_dancelatino`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `asistencias_danza`
--
ALTER TABLE `asistencias_danza`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `asistencias_dibujo`
--
ALTER TABLE `asistencias_dibujo`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `asistencias_futbol_femenil`
--
ALTER TABLE `asistencias_futbol_femenil`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `asistencias_futbol_varonil`
--
ALTER TABLE `asistencias_futbol_varonil`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `asistencias_idiomas`
--
ALTER TABLE `asistencias_idiomas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `asistencias_manualidades`
--
ALTER TABLE `asistencias_manualidades`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `asistencias_mariachi`
--
ALTER TABLE `asistencias_mariachi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `asistencias_panderos`
--
ALTER TABLE `asistencias_panderos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `asistencias_robotica`
--
ALTER TABLE `asistencias_robotica`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `asistencias_rondalla`
--
ALTER TABLE `asistencias_rondalla`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `asistencias_suertes_charras`
--
ALTER TABLE `asistencias_suertes_charras`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `asistencias_taekwondo`
--
ALTER TABLE `asistencias_taekwondo`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `asistencias_teatro`
--
ALTER TABLE `asistencias_teatro`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `asistencias_volibol_femenil`
--
ALTER TABLE `asistencias_volibol_femenil`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `asistencias_volibol_varonil`
--
ALTER TABLE `asistencias_volibol_varonil`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `atletismo`
--
ALTER TABLE `atletismo`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `banda_monumental`
--
ALTER TABLE `banda_monumental`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `banda_reglamentaria`
--
ALTER TABLE `banda_reglamentaria`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `banderolas`
--
ALTER TABLE `banderolas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `basquetbol_femenil`
--
ALTER TABLE `basquetbol_femenil`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `basquetbol_varonil`
--
ALTER TABLE `basquetbol_varonil`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `bastoneras`
--
ALTER TABLE `bastoneras`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `boletas`
--
ALTER TABLE `boletas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `boxeo`
--
ALTER TABLE `boxeo`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `dancelatino`
--
ALTER TABLE `dancelatino`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `danza`
--
ALTER TABLE `danza`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `dibujo`
--
ALTER TABLE `dibujo`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `futbol_femenil`
--
ALTER TABLE `futbol_femenil`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `futbol_varonil`
--
ALTER TABLE `futbol_varonil`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `idiomas`
--
ALTER TABLE `idiomas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `maestros`
--
ALTER TABLE `maestros`
  MODIFY `id_maestro` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `maestro_clubes`
--
ALTER TABLE `maestro_clubes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `manualidades`
--
ALTER TABLE `manualidades`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `mariachi`
--
ALTER TABLE `mariachi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `panderos`
--
ALTER TABLE `panderos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `robotica`
--
ALTER TABLE `robotica`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `rondalla`
--
ALTER TABLE `rondalla`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `suertes_charras`
--
ALTER TABLE `suertes_charras`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `taekwondo`
--
ALTER TABLE `taekwondo`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `volibol_femenil`
--
ALTER TABLE `volibol_femenil`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `volibol_varonil`
--
ALTER TABLE `volibol_varonil`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `maestro_clubes`
--
ALTER TABLE `maestro_clubes`
  ADD CONSTRAINT `maestro_clubes_ibfk_1` FOREIGN KEY (`id_maestro`) REFERENCES `maestros` (`id_maestro`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;


/*CBTa 162*/
/* Proyect realized by Gaston.Amisael - Alexander.Guzman - Itzel.Contreras*/