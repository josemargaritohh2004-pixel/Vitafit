-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 28-11-2025 a las 00:59:05
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.0.30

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
-- Estructura de tabla para la tabla `foro`
--

CREATE TABLE `foro` (
  `id` int(11) NOT NULL,
  `usuario` varchar(100) NOT NULL,
  `mensaje` text NOT NULL,
  `fecha` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `foro_likes`
--

CREATE TABLE `foro_likes` (
  `id` int(11) NOT NULL,
  `id_tema` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `fecha` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `foro_likes`
--

INSERT INTO `foro_likes` (`id`, `id_tema`, `id_usuario`, `fecha`) VALUES
(1, 1, 10, '2025-11-27 08:27:44');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `foro_respuestas`
--

CREATE TABLE `foro_respuestas` (
  `id` int(11) NOT NULL,
  `id_tema` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `mensaje` text NOT NULL,
  `fecha` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `foro_respuestas`
--

INSERT INTO `foro_respuestas` (`id`, `id_tema`, `id_usuario`, `mensaje`, `fecha`) VALUES
(1, 1, 10, 'ues no seas imbecil, mejor matate\r\n', '2025-11-27 08:28:00');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `foro_respuestas_likes`
--

CREATE TABLE `foro_respuestas_likes` (
  `id` int(11) NOT NULL,
  `id_respuesta` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `fecha` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `foro_temas`
--

CREATE TABLE `foro_temas` (
  `id` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `titulo` varchar(255) NOT NULL,
  `contenido` text NOT NULL,
  `fecha` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `foro_temas`
--

INSERT INTO `foro_temas` (`id`, `id_usuario`, `titulo`, `contenido`, `fecha`) VALUES
(1, 10, 'PESAS', 'hola', '2025-11-27 08:27:40'),
(2, 10, 'PESAS', 'hola, mate a alguien con las pesas', '2025-11-27 09:21:17');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `foro_temas_likes`
--

CREATE TABLE `foro_temas_likes` (
  `id` int(11) NOT NULL,
  `id_tema` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `fecha` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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
(3, 2, '2025-11-02', 1, 4, '0', 17),
(4, 10, '2025-11-27', 1, 5, '0', 17);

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
(2, 40),
(10, 17);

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
(1, 'zumba', 'Una sesión típica dura entre 45 y 60 minutos y comienza con un calentamiento dinámico, seguido de coreografías que se imitan del instructor, y finaliza con un enfriamiento y estiramiento.', '2025-11-02 12:08:56', 5),
(2, 'fuerza', 'Hagan pesas', '2025-11-19 20:33:26', 5);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `rutinas_usuario`
--

CREATE TABLE `rutinas_usuario` (
  `id_rutina` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `descripcion` text NOT NULL,
  `fecha_asignacion` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `rutinas_usuario`
--

INSERT INTO `rutinas_usuario` (`id_rutina`, `id_usuario`, `descripcion`, `fecha_asignacion`) VALUES
(1, 2, 'Haz ejercicio', '2025-11-20 02:32:27');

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
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp(),
  `pago` tinyint(4) DEFAULT 0,
  `plan` varchar(50) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `nombres`, `apellidos`, `fecha_nacimiento`, `sexo`, `correo`, `contrasena`, `rol`, `fecha_registro`, `pago`, `plan`, `avatar`) VALUES
(1, 'SAID JAEL', 'GUTIERREZ MARTINEZ', '2025-10-16', 'masculino', 'said@gmail.com', '$2y$10$O1CBtaFvKuqHwn.cBcL6HOJEECr7LEBEqnKTZDm4hXxXmSbm.xtQK', 'administrador', '2025-10-16 23:04:09', 0, NULL, NULL),
(2, 'SAID JAEL', 'GUTIERREZ MARTINEZ', '2025-10-27', 'masculino', 'saiddd@gmail.com', '$2y$10$Lgv9jRO8j7FqSUQH3g8FwOLVmtZAOQnntf.wLMAZLqn8MI1VFUsUO', 'usuario', '2025-10-27 23:26:49', 1, '6 meses', NULL),
(5, 'Carlos Daniel', 'Perea Blas', '2025-10-22', 'masculino', 'carlos@gmail.com', '$2y$10$yEe8IV4ZRWGv5KWefNHaKOvMYW4Fm99jMt3qBEb9hPyu8Az1W4xwO', 'coach', '2025-11-02 15:24:38', 0, NULL, NULL),
(9, 'Carlos Daniel', 'Perea Blas ', '2025-11-18', 'masculino', 'carlos123@gmail.com', '$2y$10$vctYBYHwF8NUHZkI1vE0y.doZKkZYQ5/LoNZ6F8MJXsZM5hjO9g56', 'usuario', '2025-11-19 02:09:11', 1, '1 año', NULL),
(10, 'José Margarito', 'Hernández Herrera', '2004-12-04', 'masculino', 'hjosemargarito@gmail.com', '$2y$10$DWp0ynxknEa0iCUwaeJeIuNWdR04/HlhuHbHa9vY/a1ydbuSgxk3e', 'usuario', '2025-11-27 08:10:11', 0, NULL, NULL);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `foro`
--
ALTER TABLE `foro`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `foro_likes`
--
ALTER TABLE `foro_likes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id_tema` (`id_tema`,`id_usuario`),
  ADD KEY `id_usuario` (`id_usuario`);

--
-- Indices de la tabla `foro_respuestas`
--
ALTER TABLE `foro_respuestas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_tema` (`id_tema`),
  ADD KEY `id_usuario` (`id_usuario`);

--
-- Indices de la tabla `foro_respuestas_likes`
--
ALTER TABLE `foro_respuestas_likes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unik_resp_usuario` (`id_respuesta`,`id_usuario`),
  ADD KEY `id_usuario` (`id_usuario`);

--
-- Indices de la tabla `foro_temas`
--
ALTER TABLE `foro_temas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_usuario` (`id_usuario`);

--
-- Indices de la tabla `foro_temas_likes`
--
ALTER TABLE `foro_temas_likes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unik_tema_usuario` (`id_tema`,`id_usuario`),
  ADD KEY `id_usuario` (`id_usuario`);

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
-- Indices de la tabla `rutinas_usuario`
--
ALTER TABLE `rutinas_usuario`
  ADD PRIMARY KEY (`id_rutina`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuario`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `foro`
--
ALTER TABLE `foro`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `foro_likes`
--
ALTER TABLE `foro_likes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `foro_respuestas`
--
ALTER TABLE `foro_respuestas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `foro_respuestas_likes`
--
ALTER TABLE `foro_respuestas_likes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `foro_temas`
--
ALTER TABLE `foro_temas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `foro_temas_likes`
--
ALTER TABLE `foro_temas_likes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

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
  MODIFY `id_entrada` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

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
  MODIFY `id_rutina` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `rutinas_usuario`
--
ALTER TABLE `rutinas_usuario`
  MODIFY `id_rutina` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `foro_likes`
--
ALTER TABLE `foro_likes`
  ADD CONSTRAINT `foro_likes_ibfk_1` FOREIGN KEY (`id_tema`) REFERENCES `foro_temas` (`id`),
  ADD CONSTRAINT `foro_likes_ibfk_2` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`);

--
-- Filtros para la tabla `foro_respuestas`
--
ALTER TABLE `foro_respuestas`
  ADD CONSTRAINT `foro_respuestas_ibfk_1` FOREIGN KEY (`id_tema`) REFERENCES `foro_temas` (`id`),
  ADD CONSTRAINT `foro_respuestas_ibfk_2` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`);

--
-- Filtros para la tabla `foro_respuestas_likes`
--
ALTER TABLE `foro_respuestas_likes`
  ADD CONSTRAINT `foro_respuestas_likes_ibfk_1` FOREIGN KEY (`id_respuesta`) REFERENCES `foro_respuestas` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `foro_respuestas_likes_ibfk_2` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`) ON DELETE CASCADE;

--
-- Filtros para la tabla `foro_temas`
--
ALTER TABLE `foro_temas`
  ADD CONSTRAINT `foro_temas_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`);

--
-- Filtros para la tabla `foro_temas_likes`
--
ALTER TABLE `foro_temas_likes`
  ADD CONSTRAINT `foro_temas_likes_ibfk_1` FOREIGN KEY (`id_tema`) REFERENCES `foro_temas` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `foro_temas_likes_ibfk_2` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`) ON DELETE CASCADE;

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
