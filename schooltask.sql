-- Esquema del sistema web de notas UNIOR (sobre la base de SchoolTask MVC)
-- Motor: MySQL 8.0, charset utf8mb4

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- Tablas heredadas de SchoolTask (limpieza si existían)
DROP TABLE IF EXISTS `personal_partes`;
DROP TABLE IF EXISTS `personal_tareas`;
DROP TABLE IF EXISTS `historial`;
DROP TABLE IF EXISTS `partes`;
DROP TABLE IF EXISTS `tareas`;
DROP TABLE IF EXISTS `tutelado_materias`;
DROP TABLE IF EXISTS `vinculos`;
DROP TABLE IF EXISTS `invitaciones`;
DROP TABLE IF EXISTS `tutelados`;
DROP TABLE IF EXISTS `tutores`;

-- Tablas del sistema UNIOR Notas
DROP TABLE IF EXISTS `auditoria_notas`;
DROP TABLE IF EXISTS `notas`;
DROP TABLE IF EXISTS `inscripciones`;
DROP TABLE IF EXISTS `ofertas`;
DROP TABLE IF EXISTS `modulos`;
DROP TABLE IF EXISTS `materias`;
DROP TABLE IF EXISTS `usuarios`;
DROP TABLE IF EXISTS `intentos_login`;

SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE `intentos_login` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `clave` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `intentos` int NOT NULL DEFAULT '0',
  `bloqueado_hasta` int unsigned NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_clave` (`clave`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `usuarios` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `codigo` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `rol` enum('estudiante','docente','administrativo') COLLATE utf8mb4_unicode_ci NOT NULL,
  `semestre` tinyint unsigned DEFAULT NULL,
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `debe_cambiar_password` tinyint(1) NOT NULL DEFAULT '0',
  `creado_en` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_usuario_email` (`email`),
  UNIQUE KEY `uq_usuario_codigo` (`codigo`),
  KEY `idx_usuario_rol_activo` (`rol`, `activo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `materias` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `nombre` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `semestre` tinyint unsigned NOT NULL,
  `color` char(7) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '#9e0b0f',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_materia_nombre_semestre` (`nombre`, `semestre`),
  CONSTRAINT `chk_materia_semestre` CHECK (`semestre` BETWEEN 1 AND 9)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `modulos` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `gestion` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `numero` tinyint unsigned NOT NULL,
  `fecha_inicio` date NOT NULL,
  `fecha_fin` date NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_modulo_gestion_numero` (`gestion`, `numero`),
  CONSTRAINT `chk_modulo_fechas` CHECK (`fecha_inicio` <= `fecha_fin`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `ofertas` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `materia_id` int unsigned NOT NULL,
  `modulo_id` int unsigned NOT NULL,
  `docente_id` int unsigned DEFAULT NULL,
  `turno` enum('MAÑANA','TARDE','NOCHE') COLLATE utf8mb4_unicode_ci NOT NULL,
  `hora_inicio` time NOT NULL,
  `hora_fin` time NOT NULL,
  `aula` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `fecha_cierre` date NOT NULL,
  `entregada_en` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_oferta_modulo` (`modulo_id`),
  KEY `idx_oferta_docente` (`docente_id`),
  KEY `idx_oferta_materia` (`materia_id`),
  CONSTRAINT `fk_oferta_materia` FOREIGN KEY (`materia_id`) REFERENCES `materias` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `fk_oferta_modulo` FOREIGN KEY (`modulo_id`) REFERENCES `modulos` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `fk_oferta_docente` FOREIGN KEY (`docente_id`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL,
  CONSTRAINT `chk_oferta_horas` CHECK (`hora_inicio` < `hora_fin`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `inscripciones` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `oferta_id` int unsigned NOT NULL,
  `estudiante_id` int unsigned NOT NULL,
  `creado_en` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_inscripcion` (`oferta_id`, `estudiante_id`),
  KEY `idx_inscripcion_estudiante` (`estudiante_id`),
  CONSTRAINT `fk_inscripcion_oferta` FOREIGN KEY (`oferta_id`) REFERENCES `ofertas` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_inscripcion_estudiante` FOREIGN KEY (`estudiante_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `notas` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `inscripcion_id` int unsigned NOT NULL,
  `parcial_1` tinyint unsigned DEFAULT NULL,
  `parcial_2` tinyint unsigned DEFAULT NULL,
  `examen_final` tinyint unsigned DEFAULT NULL,
  `valor` tinyint unsigned DEFAULT NULL,
  `valor_original` tinyint unsigned DEFAULT NULL COMMENT 'Primera nota entregada y publicada; no se sobreescribe en rectificaciones',
  `estado` enum('borrador','enviada','observada','publicada') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'borrador',
  `observacion` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cargada_por` int unsigned DEFAULT NULL,
  `enviada_en` datetime DEFAULT NULL,
  `validada_por` int unsigned DEFAULT NULL,
  `publicada_en` datetime DEFAULT NULL,
  `primera_vista_en` datetime DEFAULT NULL,
  `actualizada_en` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_nota_inscripcion` (`inscripcion_id`),
  KEY `idx_nota_estado` (`estado`),
  KEY `fk_nota_cargada_por` (`cargada_por`),
  KEY `fk_nota_validada_por` (`validada_por`),
  CONSTRAINT `fk_nota_inscripcion` FOREIGN KEY (`inscripcion_id`) REFERENCES `inscripciones` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_nota_cargada_por` FOREIGN KEY (`cargada_por`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_nota_validada_por` FOREIGN KEY (`validada_por`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL,
  CONSTRAINT `chk_nota_p1` CHECK (`parcial_1` IS NULL OR `parcial_1` BETWEEN 0 AND 100),
  CONSTRAINT `chk_nota_p2` CHECK (`parcial_2` IS NULL OR `parcial_2` BETWEEN 0 AND 100),
  CONSTRAINT `chk_nota_ef` CHECK (`examen_final` IS NULL OR `examen_final` BETWEEN 0 AND 100),
  CONSTRAINT `chk_nota_rango` CHECK (`valor` IS NULL OR `valor` BETWEEN 0 AND 100)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `auditoria_notas` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `nota_id` int unsigned NOT NULL,
  `usuario_id` int unsigned NOT NULL,
  `accion` enum('cargar','enviar','observar','validar_publicar','editar_en_plazo','solicitar_cambio','rectificar','rechazar_cambio') COLLATE utf8mb4_unicode_ci NOT NULL,
  `valor_anterior` tinyint unsigned DEFAULT NULL,
  `valor_nuevo` tinyint unsigned DEFAULT NULL,
  `motivo` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_auditoria_nota` (`nota_id`),
  KEY `idx_auditoria_usuario` (`usuario_id`),
  KEY `idx_auditoria_fecha` (`created_at`),
  CONSTRAINT `fk_auditoria_nota` FOREIGN KEY (`nota_id`) REFERENCES `notas` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_auditoria_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `solicitudes_rectificacion` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `nota_id` int unsigned NOT NULL,
  `docente_id` int unsigned NOT NULL,
  `parcial_1_nuevo` tinyint unsigned NOT NULL,
  `parcial_2_nuevo` tinyint unsigned NOT NULL,
  `examen_final_nuevo` tinyint unsigned NOT NULL,
  `valor_nuevo` tinyint unsigned NOT NULL,
  `motivo` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
  `estado` enum('pendiente','aprobada','rechazada') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pendiente',
  `resuelta_por` int unsigned DEFAULT NULL,
  `respuesta_admin` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `creada_en` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `resuelta_en` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_sol_nota` (`nota_id`),
  KEY `idx_sol_docente` (`docente_id`),
  KEY `idx_sol_estado` (`estado`),
  CONSTRAINT `fk_sol_nota` FOREIGN KEY (`nota_id`) REFERENCES `notas` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_sol_docente` FOREIGN KEY (`docente_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_sol_admin` FOREIGN KEY (`resuelta_por`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL,
  CONSTRAINT `chk_sol_p1` CHECK (`parcial_1_nuevo` BETWEEN 0 AND 100),
  CONSTRAINT `chk_sol_p2` CHECK (`parcial_2_nuevo` BETWEEN 0 AND 100),
  CONSTRAINT `chk_sol_ef` CHECK (`examen_final_nuevo` BETWEEN 0 AND 100),
  CONSTRAINT `chk_sol_valor` CHECK (`valor_nuevo` BETWEEN 0 AND 100)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
