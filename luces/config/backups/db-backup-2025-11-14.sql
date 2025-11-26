

DROP TABLE IF EXISTS `ahorcado`;


CREATE TABLE `ahorcado` (
  `idahorcado` int(11) NOT NULL AUTO_INCREMENT,
  `respuesta` varchar(45) DEFAULT NULL,
  `clasificacion` varchar(45) DEFAULT NULL,
  `dificultad` int(11) DEFAULT NULL,
  PRIMARY KEY (`idahorcado`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO ahorcado VALUES("1","Naranja","Fruta","1");
INSERT INTO ahorcado VALUES("2","Platano","Fruta","1");
INSERT INTO ahorcado VALUES("3","Escuela","Lugar","2");
INSERT INTO ahorcado VALUES("4","Hospital","Lugar","2");
INSERT INTO ahorcado VALUES("5","Rinoceronte","Animal","3");
INSERT INTO ahorcado VALUES("6","Ajolote","Animal","3");





DROP TABLE IF EXISTS `anagrama`;


CREATE TABLE `anagrama` (
  `idanagrama` int(11) NOT NULL AUTO_INCREMENT,
  `respuesta` varchar(45) DEFAULT NULL,
  `grupo` varchar(45) DEFAULT NULL,
  `dificultad` int(11) DEFAULT NULL,
  PRIMARY KEY (`idanagrama`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO anagrama VALUES("1","Mesa","Objeto","1");
INSERT INTO anagrama VALUES("2","Goma","Objeto","1");
INSERT INTO anagrama VALUES("3","Mariposa","Animal","2");
INSERT INTO anagrama VALUES("4","Tiburon","Animal","2");
INSERT INTO anagrama VALUES("5","Arquitectura","Profesión","3");
INSERT INTO anagrama VALUES("6","Aero","Profesión","1");





DROP TABLE IF EXISTS `detallejuego`;


CREATE TABLE `detallejuego` (
  `iddetallejuego` int(11) NOT NULL AUTO_INCREMENT,
  `categoria` varchar(45) DEFAULT NULL,
  `tiempoBase` float DEFAULT NULL,
  `descripcion` varchar(45) DEFAULT NULL,
  `tiempoFinal` float DEFAULT NULL,
  `puntuacion` int(11) DEFAULT NULL,
  `idmemorama` int(11) DEFAULT NULL,
  `idanagrama` int(11) DEFAULT NULL,
  `idahorcado` int(11) DEFAULT NULL,
  `iddiferencia` int(11) DEFAULT NULL,
  PRIMARY KEY (`iddetallejuego`),
  KEY `idmemorama` (`idmemorama`),
  KEY `idanagrama` (`idanagrama`),
  KEY `idahorcado` (`idahorcado`),
  KEY `iddiferencia` (`iddiferencia`),
  CONSTRAINT `detallejuego_ibfk_1` FOREIGN KEY (`idmemorama`) REFERENCES `memorama` (`idmemorama`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `detallejuego_ibfk_2` FOREIGN KEY (`idanagrama`) REFERENCES `anagrama` (`idanagrama`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `detallejuego_ibfk_3` FOREIGN KEY (`idahorcado`) REFERENCES `ahorcado` (`idahorcado`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `detallejuego_ibfk_4` FOREIGN KEY (`iddiferencia`) REFERENCES `diferencia` (`iddiferencia`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;






DROP TABLE IF EXISTS `diagnostico`;


CREATE TABLE `diagnostico` (
  `idDiagnostico` int(11) NOT NULL,
  `pregunta1` varchar(45) DEFAULT NULL,
  `pregunta2` varchar(45) DEFAULT NULL,
  `pregunta3` varchar(45) DEFAULT NULL,
  `pregunta4` varchar(45) DEFAULT NULL,
  `pregunta5` varchar(45) DEFAULT NULL,
  `idUsuario` int(11) DEFAULT NULL,
  PRIMARY KEY (`idDiagnostico`),
  KEY `idUsuario` (`idUsuario`),
  CONSTRAINT `diagnostico_ibfk_1` FOREIGN KEY (`idUsuario`) REFERENCES `usuario` (`idUsuario`) ON DELETE CASCADE ON UPDATE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO diagnostico VALUES("10","5","4","5","5","4","10");





DROP TABLE IF EXISTS `diferencia`;


CREATE TABLE `diferencia` (
  `iddiferencia` int(11) NOT NULL AUTO_INCREMENT,
  `respuesta` varchar(45) DEFAULT NULL,
  `clasificacion` varchar(45) DEFAULT NULL,
  `dificultad` varchar(45) DEFAULT NULL,
  `correcta` varchar(45) DEFAULT NULL,
  PRIMARY KEY (`iddiferencia`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;






DROP TABLE IF EXISTS `lectura`;


CREATE TABLE `lectura` (
  `idlectura` int(11) NOT NULL AUTO_INCREMENT,
  `nombreLectura` varchar(45) DEFAULT NULL,
  `tipo` varchar(45) DEFAULT NULL,
  `descripcion` varchar(45) DEFAULT NULL,
  PRIMARY KEY (`idlectura`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO lectura VALUES("1"," El Erizo que No Sabía Comparti","Cuento","Cuento de aprender a compartir");
INSERT INTO lectura VALUES("2"," El Pez que Quería Ser Pájaro","Cuento","Cuento de superación personal");
INSERT INTO lectura VALUES("3"," La Ardilla Bailarina y la Nuez Mágica","Cuento","Cuento de superación personal");
INSERT INTO lectura VALUES("4"," El Dragón que Perdió su Fuego","Cuento","Cuento de amabilidad y risa");





DROP TABLE IF EXISTS `memorama`;


CREATE TABLE `memorama` (
  `idmemorama` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(45) DEFAULT NULL,
  `clasificacion` varchar(45) DEFAULT NULL,
  `dificultad` int(11) DEFAULT NULL,
  PRIMARY KEY (`idmemorama`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO memorama VALUES("1","Grupo1","Frutas","1");
INSERT INTO memorama VALUES("2","Grupo2","Frutas","2");
INSERT INTO memorama VALUES("3","Grupo3","Frutas","3");





DROP TABLE IF EXISTS `musica`;


CREATE TABLE `musica` (
  `idmusica` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(45) DEFAULT NULL,
  `tipo` varchar(45) DEFAULT NULL,
  `duracion` varchar(45) DEFAULT NULL,
  PRIMARY KEY (`idmusica`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO musica VALUES("1","El Cisne","Clásica","1 min");
INSERT INTO musica VALUES("2","Clair de Lune","Clásica","1 min");
INSERT INTO musica VALUES("3","Ruido de rio","Natural","1 min");
INSERT INTO musica VALUES("4","Ruido de árboles","Natural","1 min");
INSERT INTO musica VALUES("5","Cool jazz","Jazz","1 min");
INSERT INTO musica VALUES("6","Mack el cuchillo","Jazz","1 min");





DROP TABLE IF EXISTS `sesion`;


CREATE TABLE `sesion` (
  `idsesion` int(11) NOT NULL AUTO_INCREMENT,
  `fecha` date DEFAULT NULL,
  `idusuario` int(11) DEFAULT NULL,
  `iddetallejuego` int(11) DEFAULT NULL,
  `idmusica` int(11) DEFAULT NULL,
  `idlectura` int(11) DEFAULT NULL,
  PRIMARY KEY (`idsesion`),
  KEY `idusuario` (`idusuario`),
  KEY `iddetallejuego` (`iddetallejuego`),
  KEY `idmusica` (`idmusica`),
  KEY `idlectura` (`idlectura`),
  CONSTRAINT `idusuario` FOREIGN KEY (`idusuario`) REFERENCES `usuario` (`idUsuario`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `sesion_ibfk_1` FOREIGN KEY (`iddetallejuego`) REFERENCES `detallejuego` (`iddetallejuego`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `sesion_ibfk_2` FOREIGN KEY (`idmusica`) REFERENCES `musica` (`idmusica`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `sesion_ibfk_3` FOREIGN KEY (`idlectura`) REFERENCES `lectura` (`idlectura`) ON DELETE CASCADE ON UPDATE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;






DROP TABLE IF EXISTS `superusuario`;


CREATE TABLE `superusuario` (
  `idSupUsuario` int(11) NOT NULL AUTO_INCREMENT,
  `nom` varchar(45) NOT NULL,
  `ape` varchar(45) NOT NULL,
  `fenaci` date NOT NULL,
  `telefono` varchar(45) NOT NULL,
  `email` varchar(45) NOT NULL,
  `relacion` varchar(45) NOT NULL,
  `contraseña` varchar(45) NOT NULL,
  `idUsuario` int(11) NOT NULL,
  PRIMARY KEY (`idSupUsuario`),
  KEY `idUsuario` (`idUsuario`),
  CONSTRAINT `superusuario_ibfk_1` FOREIGN KEY (`idUsuario`) REFERENCES `usuario` (`idUsuario`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;






DROP TABLE IF EXISTS `usuario`;


CREATE TABLE `usuario` (
  `idUsuario` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(45) NOT NULL,
  `apellidos` varchar(45) NOT NULL,
  `fechaNac` date NOT NULL,
  `email` varchar(45) NOT NULL,
  `contraseña` varchar(255) NOT NULL,
  PRIMARY KEY (`idUsuario`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO usuario VALUES("5","Pamela","Zagal","2025-11-19","pamelazagal13@gmail.com","kkkkkkkkkk");
INSERT INTO usuario VALUES("6","Pamela","Zagal","2025-11-21","dzbo230089@upemor.edu.mx","$2y$10$fwjbTMZiZ.uamAtbhUgag.QrsJ4di7yzC7ZDYdIzFkIsYiIFD5gmW");
INSERT INTO usuario VALUES("7","Pamela","Zagal","2025-11-21","pamelazagal13@gmail.com","$2y$10$ILRgc.EHVYx41M3/MauYlOP.pDWRit5NTGDxc7BqdDdJNbo5RDc5y");
INSERT INTO usuario VALUES("10","Pamela","Zagal","2025-11-10","dzbo230089@upemor.edu.mx","$2y$10$mzxj/izAY5zuVTQvtOp0POeXYX1LAmv5VTfoUnHU8wi2d6Zd6YTiy");
INSERT INTO usuario VALUES("11","Pamela","Zagal","2025-11-03","dzbo230089@upemor.edu.mx","$2y$10$YyVUYsAtmkpn26SIX2IL0.yALQHKN2PdQfvZjFfyYh48AziBRgE2y");
INSERT INTO usuario VALUES("12","Oli","Zagal","2025-11-19","pamelazagal13@gmail.com","kkkkkkkkkk");
INSERT INTO usuario VALUES("13","Oliwis","Zagal","2025-11-21","pamelazagal13@gmail.com","kkkkkkkkkk");

