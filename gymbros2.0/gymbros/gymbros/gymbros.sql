-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 04-11-2025 a las 01:01:37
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
-- Base de datos: `gymbros`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `metas_peso_mensual`
--

CREATE TABLE `metas_peso_mensual` (
  `id_meta` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `fecha_inicio_mes` date NOT NULL,
  `peso_inicial` decimal(5,2) NOT NULL,
  `peso_meta` decimal(5,2) NOT NULL,
  `meta_alcanzada` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `metas_peso_mensual`
--

INSERT INTO `metas_peso_mensual` (`id_meta`, `id_usuario`, `fecha_inicio_mes`, `peso_inicial`, `peso_meta`, `meta_alcanzada`) VALUES
(2, 2, '2025-11-01', 64.00, 67.00, 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id_producto` int(11) NOT NULL,
  `nombre` varchar(150) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `precio` decimal(10,2) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `imagen` longblob DEFAULT NULL,
  `imagen_tipo` longblob DEFAULT NULL,
  `detalle_extra` varchar(150) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id_producto`, `nombre`, `descripcion`, `precio`, `stock`, `imagen`, `imagen_tipo`, `detalle_extra`) VALUES
(22, 'aaa', 'bbb', 1111.00, 1111, '', 0x696d6167652f6a706567, 'ccc'),
(23, 'aaa', 'bbb', 1111.00, 1111, '', 0x696d6167652f6a706567, 'ccc');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `progreso_diario`
--

CREATE TABLE `progreso_diario` (
  `id_entrada` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `fecha` date NOT NULL,
  `entrenamiento_completado` tinyint(1) NOT NULL,
  `calidad_entrenamiento` int(11) NOT NULL,
  `nota` text DEFAULT NULL,
  `puntos_ganados` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `progreso_diario`
--

INSERT INTO `progreso_diario` (`id_entrada`, `id_usuario`, `fecha`, `entrenamiento_completado`, `calidad_entrenamiento`, `nota`, `puntos_ganados`) VALUES
(2, 2, '2025-10-31', 1, 3, '0', 17),
(3, 2, '2025-11-02', 1, 4, '0', 17);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `progreso_fisico`
--

CREATE TABLE `progreso_fisico` (
  `id_medicion` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `fecha` date NOT NULL,
  `peso_kg` decimal(5,2) NOT NULL,
  `altura_cm` int(11) NOT NULL,
  `imc` decimal(4,2) NOT NULL,
  `cintura_cm` decimal(5,2) DEFAULT NULL,
  `puntos_ganados` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `progreso_fisico`
--

INSERT INTO `progreso_fisico` (`id_medicion`, `id_usuario`, `fecha`, `peso_kg`, `altura_cm`, `imc`, `cintura_cm`, `puntos_ganados`) VALUES
(2, 2, '2025-11-01', 64.00, 150, 28.44, 32.00, 3);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `puntuacion_usuario`
--

CREATE TABLE `puntuacion_usuario` (
  `id_usuario` int(11) NOT NULL,
  `puntos_totales` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `puntuacion_usuario`
--

INSERT INTO `puntuacion_usuario` (`id_usuario`, `puntos_totales`) VALUES
(2, 40);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `recompensas`
--

CREATE TABLE `recompensas` (
  `id_recompensa` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `puntos_requeridos` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `recompensas`
--

INSERT INTO `recompensas` (`id_recompensa`, `nombre`, `descripcion`, `puntos_requeridos`) VALUES
(4, 'Insignia de Iniciación', '¡Primer logro! Obtienes un fondo de pantalla exclusivo de GymBros.', 20),
(5, 'Constancia de Bronce', 'Mantén 7 días de progreso. Descuento del 10% en ropa deportiva.', 50),
(6, 'Cuerpo de Acero (Nivel 1)', 'Alcanza este hito. Desbloqueas 1 clase grupal gratuita (ej: Yoga).', 150),
(7, 'Leyenda de GymBros', 'Acceso prioritario a nuevas promociones y rutinas beta.', 300);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `recompensas_obtenidas`
--

CREATE TABLE `recompensas_obtenidas` (
  `id_usuario` int(11) NOT NULL,
  `id_recompensa` int(11) NOT NULL,
  `fecha_obtenida` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `recompensas_obtenidas`
--

INSERT INTO `recompensas_obtenidas` (`id_usuario`, `id_recompensa`, `fecha_obtenida`) VALUES
(2, 4, '2025-11-02 00:53:47');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `rutinas`
--

CREATE TABLE `rutinas` (
  `id_rutina` int(11) NOT NULL,
  `clase` varchar(50) NOT NULL,
  `descripcion` text NOT NULL,
  `fecha_asignacion` datetime DEFAULT current_timestamp(),
  `id_coach` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `rutinas`
--

INSERT INTO `rutinas` (`id_rutina`, `clase`, `descripcion`, `fecha_asignacion`, `id_coach`) VALUES
(1, 'zumba', 'Una sesión típica dura entre 45 y 60 minutos y comienza con un calentamiento dinámico, seguido de coreografías que se imitan del instructor, y finaliza con un enfriamiento y estiramiento.', '2025-11-02 12:08:56', 5);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuario` int(11) NOT NULL,
  `nombres` varchar(100) NOT NULL,
  `apellidos` varchar(100) NOT NULL,
  `fecha_nacimiento` date NOT NULL,
  `sexo` enum('masculino','femenino','otro') NOT NULL,
  `correo` varchar(150) NOT NULL,
  `contrasena` varchar(255) NOT NULL,
  `rol` enum('usuario','coach','administrador') NOT NULL DEFAULT 'usuario',
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `nombres`, `apellidos`, `fecha_nacimiento`, `sexo`, `correo`, `contrasena`, `rol`, `fecha_registro`) VALUES
(1, 'SAID JAEL', 'GUTIERREZ MARTINEZ', '2025-10-16', 'masculino', 'said@gmail.com', '$2y$10$O1CBtaFvKuqHwn.cBcL6HOJEECr7LEBEqnKTZDm4hXxXmSbm.xtQK', 'administrador', '2025-10-16 23:04:09'),
(2, 'SAID JAEL', 'GUTIERREZ MARTINEZ', '2025-10-27', 'masculino', 'saiddd@gmail.com', '$2y$10$Lgv9jRO8j7FqSUQH3g8FwOLVmtZAOQnntf.wLMAZLqn8MI1VFUsUO', 'usuario', '2025-10-27 23:26:49'),
(5, 'Carlos Daniel', 'Perea Blas', '2025-10-22', 'masculino', 'carlos@gmail.com', '$2y$10$Y1J45CEsiz3ql5wmA1xWnu9.2E0fjvUnCDSFcKqhptYgSMYceynYG', 'coach', '2025-11-02 15:24:38'),
(6, 'carlosss', 'colin', '2025-11-03', 'femenino', '12345@gmail.com', '$2y$10$pNVZmGtt5h9LHnpY7nL6XO0kM2OH1t1t5GmPo9lC0rAwG6RRAar82', 'usuario', '2025-11-03 23:56:28');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `metas_peso_mensual`
--
ALTER TABLE `metas_peso_mensual`
  ADD PRIMARY KEY (`id_meta`),
  ADD UNIQUE KEY `id_usuario` (`id_usuario`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id_producto`);

--
-- Indices de la tabla `progreso_diario`
--
ALTER TABLE `progreso_diario`
  ADD PRIMARY KEY (`id_entrada`),
  ADD UNIQUE KEY `unique_diario_por_dia` (`id_usuario`,`fecha`);

--
-- Indices de la tabla `progreso_fisico`
--
ALTER TABLE `progreso_fisico`
  ADD PRIMARY KEY (`id_medicion`),
  ADD UNIQUE KEY `idx_usuario_fecha_fisico` (`id_usuario`,`fecha`);

--
-- Indices de la tabla `puntuacion_usuario`
--
ALTER TABLE `puntuacion_usuario`
  ADD PRIMARY KEY (`id_usuario`);

--
-- Indices de la tabla `recompensas`
--
ALTER TABLE `recompensas`
  ADD PRIMARY KEY (`id_recompensa`);

--
-- Indices de la tabla `recompensas_obtenidas`
--
ALTER TABLE `recompensas_obtenidas`
  ADD PRIMARY KEY (`id_usuario`,`id_recompensa`),
  ADD KEY `id_recompensa` (`id_recompensa`);

--
-- Indices de la tabla `rutinas`
--
ALTER TABLE `rutinas`
  ADD PRIMARY KEY (`id_rutina`),
  ADD KEY `id_coach` (`id_coach`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuario`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `metas_peso_mensual`
--
ALTER TABLE `metas_peso_mensual`
  MODIFY `id_meta` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id_producto` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT de la tabla `progreso_diario`
--
ALTER TABLE `progreso_diario`
  MODIFY `id_entrada` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `progreso_fisico`
--
ALTER TABLE `progreso_fisico`
  MODIFY `id_medicion` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `recompensas`
--
ALTER TABLE `recompensas`
  MODIFY `id_recompensa` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `rutinas`
--
ALTER TABLE `rutinas`
  MODIFY `id_rutina` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `progreso_diario`
--
ALTER TABLE `progreso_diario`
  ADD CONSTRAINT `progreso_diario_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`) ON DELETE CASCADE;

--
-- Filtros para la tabla `puntuacion_usuario`
--
ALTER TABLE `puntuacion_usuario`
  ADD CONSTRAINT `puntuacion_usuario_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`) ON DELETE CASCADE;

--
-- Filtros para la tabla `recompensas_obtenidas`
--
ALTER TABLE `recompensas_obtenidas`
  ADD CONSTRAINT `recompensas_obtenidas_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`) ON DELETE CASCADE,
  ADD CONSTRAINT `recompensas_obtenidas_ibfk_2` FOREIGN KEY (`id_recompensa`) REFERENCES `recompensas` (`id_recompensa`) ON DELETE CASCADE;

--
-- Filtros para la tabla `rutinas`
--
ALTER TABLE `rutinas`
  ADD CONSTRAINT `rutinas_ibfk_1` FOREIGN KEY (`id_coach`) REFERENCES `usuarios` (`id_usuario`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
