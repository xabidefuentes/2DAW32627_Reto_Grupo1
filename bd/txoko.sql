-- =====================================================================
-- TXOKO (red social) - tablas y datos de prueba, para importar a mano
-- Orden: 1) este script   2) bd/rastro.sql
-- Mismas tablas que crea "php artisan migrate --seed".
-- Usuarios de prueba (contrasena txoko1234): admin@txoko.test, ane@txoko.test, iker@txoko.test
-- =====================================================================
CREATE DATABASE IF NOT EXISTS txoko CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE txoko;
SET NAMES utf8mb4;

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*M!100616 SET @OLD_NOTE_VERBOSITY=@@NOTE_VERBOSITY, NOTE_VERBOSITY=0 */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE IF NOT EXISTS `chats` (
  `idChat` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `esGrupo` tinyint(1) NOT NULL DEFAULT 0,
  `nombreGrupo` varchar(60) DEFAULT NULL,
  `fechaCreacion` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`idChat`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE IF NOT EXISTS `comentarios` (
  `idComentario` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `texto` varchar(500) NOT NULL,
  `fecha` timestamp NOT NULL DEFAULT current_timestamp(),
  `idUsuario` int(10) unsigned NOT NULL,
  `idPublicacion` int(10) unsigned NOT NULL,
  PRIMARY KEY (`idComentario`),
  KEY `comentarios_idusuario_foreign` (`idUsuario`),
  KEY `comentarios_idpublicacion_foreign` (`idPublicacion`),
  CONSTRAINT `comentarios_idpublicacion_foreign` FOREIGN KEY (`idPublicacion`) REFERENCES `publicaciones` (`idPublicacion`) ON DELETE CASCADE,
  CONSTRAINT `comentarios_idusuario_foreign` FOREIGN KEY (`idUsuario`) REFERENCES `usuarios` (`idUsuario`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

INSERT IGNORE INTO `comentarios` (`idComentario`, `texto`, `fecha`, `idUsuario`, `idPublicacion`) VALUES (1,'Qué envidia, el sábado me apunto','2026-12-02 08:28:30',2,1),
(2,'Brutal la foto','2026-12-02 08:28:30',3,3);
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE IF NOT EXISTS `etiquetas` (
  `idPublicacion` int(10) unsigned NOT NULL,
  `idUsuario` int(10) unsigned NOT NULL,
  PRIMARY KEY (`idPublicacion`,`idUsuario`),
  KEY `etiquetas_idusuario_foreign` (`idUsuario`),
  CONSTRAINT `etiquetas_idpublicacion_foreign` FOREIGN KEY (`idPublicacion`) REFERENCES `publicaciones` (`idPublicacion`) ON DELETE CASCADE,
  CONSTRAINT `etiquetas_idusuario_foreign` FOREIGN KEY (`idUsuario`) REFERENCES `usuarios` (`idUsuario`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

INSERT IGNORE INTO `etiquetas` (`idPublicacion`, `idUsuario`) VALUES (1,2),
(2,3);
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE IF NOT EXISTS `likes` (
  `idUsuario` int(10) unsigned NOT NULL,
  `idPublicacion` int(10) unsigned NOT NULL,
  `fecha` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`idUsuario`,`idPublicacion`),
  KEY `likes_idpublicacion_foreign` (`idPublicacion`),
  CONSTRAINT `likes_idpublicacion_foreign` FOREIGN KEY (`idPublicacion`) REFERENCES `publicaciones` (`idPublicacion`) ON DELETE CASCADE,
  CONSTRAINT `likes_idusuario_foreign` FOREIGN KEY (`idUsuario`) REFERENCES `usuarios` (`idUsuario`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

INSERT IGNORE INTO `likes` (`idUsuario`, `idPublicacion`, `fecha`) VALUES (2,1,'2026-12-02 08:28:30'),
(3,2,'2026-12-02 08:28:30'),
(3,3,'2026-12-02 08:28:30');
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE IF NOT EXISTS `mensajes` (
  `idMensaje` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `texto` text NOT NULL,
  `fecha` timestamp NOT NULL DEFAULT current_timestamp(),
  `leido` tinyint(1) NOT NULL DEFAULT 0,
  `idChat` int(10) unsigned NOT NULL,
  `idUsuario` int(10) unsigned NOT NULL,
  PRIMARY KEY (`idMensaje`),
  KEY `mensajes_idchat_foreign` (`idChat`),
  KEY `mensajes_idusuario_foreign` (`idUsuario`),
  CONSTRAINT `mensajes_idchat_foreign` FOREIGN KEY (`idChat`) REFERENCES `chats` (`idChat`) ON DELETE CASCADE,
  CONSTRAINT `mensajes_idusuario_foreign` FOREIGN KEY (`idUsuario`) REFERENCES `usuarios` (`idUsuario`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

INSERT IGNORE INTO `migrations` (`id`, `migration`, `batch`) VALUES (1,'2026_12_01_000000_crear_tablas_txoko',1);
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE IF NOT EXISTS `notificaciones` (
  `idNotificacion` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `tipo` varchar(20) NOT NULL,
  `leida` tinyint(1) NOT NULL DEFAULT 0,
  `fecha` timestamp NOT NULL DEFAULT current_timestamp(),
  `idUsuario` int(10) unsigned NOT NULL,
  `idEmisor` int(10) unsigned NOT NULL,
  `idPublicacion` int(10) unsigned DEFAULT NULL,
  PRIMARY KEY (`idNotificacion`),
  KEY `notificaciones_idusuario_foreign` (`idUsuario`),
  KEY `notificaciones_idemisor_foreign` (`idEmisor`),
  KEY `notificaciones_idpublicacion_foreign` (`idPublicacion`),
  CONSTRAINT `notificaciones_idemisor_foreign` FOREIGN KEY (`idEmisor`) REFERENCES `usuarios` (`idUsuario`) ON DELETE CASCADE,
  CONSTRAINT `notificaciones_idpublicacion_foreign` FOREIGN KEY (`idPublicacion`) REFERENCES `publicaciones` (`idPublicacion`) ON DELETE CASCADE,
  CONSTRAINT `notificaciones_idusuario_foreign` FOREIGN KEY (`idUsuario`) REFERENCES `usuarios` (`idUsuario`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE IF NOT EXISTS `participa` (
  `idChat` int(10) unsigned NOT NULL,
  `idUsuario` int(10) unsigned NOT NULL,
  `leido` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`idChat`,`idUsuario`),
  KEY `participa_idusuario_foreign` (`idUsuario`),
  CONSTRAINT `participa_idchat_foreign` FOREIGN KEY (`idChat`) REFERENCES `chats` (`idChat`) ON DELETE CASCADE,
  CONSTRAINT `participa_idusuario_foreign` FOREIGN KEY (`idUsuario`) REFERENCES `usuarios` (`idUsuario`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE IF NOT EXISTS `publicaciones` (
  `idPublicacion` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `imagenUrl` varchar(255) NOT NULL,
  `pieFoto` varchar(500) DEFAULT NULL,
  `ubicacion` varchar(100) DEFAULT NULL,
  `fechaPublicacion` timestamp NOT NULL DEFAULT current_timestamp(),
  `idUsuario` int(10) unsigned NOT NULL,
  PRIMARY KEY (`idPublicacion`),
  KEY `publicaciones_idusuario_foreign` (`idUsuario`),
  CONSTRAINT `publicaciones_idusuario_foreign` FOREIGN KEY (`idUsuario`) REFERENCES `usuarios` (`idUsuario`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

INSERT IGNORE INTO `publicaciones` (`idPublicacion`, `imagenUrl`, `pieFoto`, `ubicacion`, `fechaPublicacion`, `idUsuario`) VALUES (1,'publicaciones/atardecer.svg','Última sesión antes del frío','Muskiz','2026-12-02 08:28:30',3),
(2,'publicaciones/noche.svg','Noche de cuadrilla','Bilbao','2026-12-02 08:28:30',2),
(3,'publicaciones/montanas.svg','Domingo de monte','Gorbea','2026-12-02 08:28:30',2),
(4,'publicaciones/anillo.svg','Mi nuevo dibujo',NULL,'2026-12-02 08:28:30',3);
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE IF NOT EXISTS `sigue` (
  `idSeguidor` int(10) unsigned NOT NULL,
  `idSeguido` int(10) unsigned NOT NULL,
  `estado` enum('pendiente','aceptado') NOT NULL DEFAULT 'aceptado',
  `fecha` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`idSeguidor`,`idSeguido`),
  KEY `sigue_idseguido_foreign` (`idSeguido`),
  CONSTRAINT `sigue_idseguido_foreign` FOREIGN KEY (`idSeguido`) REFERENCES `usuarios` (`idUsuario`) ON DELETE CASCADE,
  CONSTRAINT `sigue_idseguidor_foreign` FOREIGN KEY (`idSeguidor`) REFERENCES `usuarios` (`idUsuario`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

INSERT IGNORE INTO `sigue` (`idSeguidor`, `idSeguido`, `estado`, `fecha`) VALUES (2,3,'aceptado','2026-12-02 08:28:30'),
(3,2,'aceptado','2026-12-02 08:28:30');
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE IF NOT EXISTS `usuarios` (
  `idUsuario` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `email` varchar(255) NOT NULL,
  `passwordHash` varchar(255) NOT NULL,
  `bio` text DEFAULT NULL,
  `fotoPerfil` varchar(255) DEFAULT NULL,
  `fechaRegistro` timestamp NOT NULL DEFAULT current_timestamp(),
  `privacidad` enum('publica','privada') NOT NULL DEFAULT 'publica',
  `tokenConfirmacion` varchar(64) DEFAULT NULL,
  `confirmado` tinyint(1) NOT NULL DEFAULT 0,
  `rol` enum('usuario','admin') NOT NULL DEFAULT 'usuario',
  PRIMARY KEY (`idUsuario`),
  UNIQUE KEY `usuarios_username_unique` (`username`),
  UNIQUE KEY `usuarios_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

INSERT IGNORE INTO `usuarios` (`idUsuario`, `username`, `email`, `passwordHash`, `bio`, `fotoPerfil`, `fechaRegistro`, `privacidad`, `tokenConfirmacion`, `confirmado`, `rol`) VALUES (1,'admin','admin@txoko.test','$2y$12$wOpJPLvKQwoPcV4602puI.239YLBPRL/HYlbY3NXZyPCI1.250p1m','Administración de Txoko',NULL,'2026-12-02 08:28:28','publica',NULL,1,'admin'),
(2,'ane','ane@txoko.test','$2y$12$yzrMG3EheTAOabGZg1UX2eE96f/A0nuK6D.4ZROQ2xzugpB4vFs4O','Surf, libros y mi cuadrilla de Muskiz.',NULL,'2026-12-02 08:28:28','publica',NULL,1,'usuario'),
(3,'iker','iker@txoko.test','$2y$12$XHsTPAunjKsI.RaD0RvVRumkNu/Dg9KqT838brx85o01.nZX8T0b.','4º de ESO. Siempre con poca batería.',NULL,'2026-12-02 08:28:29','publica',NULL,1,'usuario'),
(4,'maialen','maialen@txoko.test','$2y$12$.Vj94HeAC.FssRjm.wt13.Z4LfNhNVwYNRaJORou/RhQUWbVm.XTq','Dibujo y libros de arte.',NULL,'2026-12-02 08:28:29','privada',NULL,1,'usuario'),
(5,'jon','jon@txoko.test','$2y$12$p33CxDee4KQmvuHMX/b.eOPPn0JiTL8oKcETD0PZMEmsl3ZQWJa5.','Profesor jubilado. Vendo libros en el Rastro.',NULL,'2026-12-02 08:28:29','publica',NULL,1,'usuario');
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*M!100616 SET NOTE_VERBOSITY=@OLD_NOTE_VERBOSITY */;

