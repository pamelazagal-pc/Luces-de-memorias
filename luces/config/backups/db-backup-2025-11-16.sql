

DROP TABLE IF EXISTS `ahorcado`;


CREATE TABLE `ahorcado` (
  `idahorcado` int NOT NULL AUTO_INCREMENT,
  `respuesta` varchar(45) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `clasificacion` varchar(45) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `dificultad` int DEFAULT NULL,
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
  `idanagrama` int NOT NULL AUTO_INCREMENT,
  `respuesta` varchar(45) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `grupo` varchar(45) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `dificultad` int DEFAULT NULL,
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
  `iddetallejuego` int NOT NULL AUTO_INCREMENT,
  `categoria` varchar(45) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `tiempoBase` float DEFAULT NULL,
  `descripcion` varchar(45) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `tiempoFinal` float DEFAULT NULL,
  `puntuacion` int DEFAULT NULL,
  `idmemorama` int DEFAULT NULL,
  `idanagrama` int DEFAULT NULL,
  `idahorcado` int DEFAULT NULL,
  `iddiferencia` int DEFAULT NULL,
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
  `idDiagnostico` int NOT NULL,
  `pregunta1` varchar(45) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `pregunta2` varchar(45) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `pregunta3` varchar(45) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `pregunta4` varchar(45) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `pregunta5` varchar(45) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `idUsuario` int DEFAULT NULL,
  PRIMARY KEY (`idDiagnostico`),
  KEY `idUsuario` (`idUsuario`),
  CONSTRAINT `diagnostico_ibfk_1` FOREIGN KEY (`idUsuario`) REFERENCES `usuario` (`idUsuario`) ON DELETE CASCADE ON UPDATE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;






DROP TABLE IF EXISTS `diferencia`;


CREATE TABLE `diferencia` (
  `iddiferencia` int NOT NULL AUTO_INCREMENT,
  `respuesta` varchar(45) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `clasificacion` varchar(45) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `dificultad` varchar(45) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `correcta` varchar(45) COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`iddiferencia`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;






DROP TABLE IF EXISTS `lectura`;


CREATE TABLE `lectura` (
  `idlectura` int NOT NULL AUTO_INCREMENT,
  `nombreLectura` varchar(45) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `tipo` varchar(45) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `descripcion` varchar(45) COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`idlectura`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO lectura VALUES("1"," El Erizo que No Sabía Comparti","Cuento","Cuento de aprender a compartir");
INSERT INTO lectura VALUES("2"," El Pez que Quería Ser Pájaro","Cuento","Cuento de superación personal");
INSERT INTO lectura VALUES("3"," La Ardilla Bailarina y la Nuez Mágica","Cuento","Cuento de superación personal");
INSERT INTO lectura VALUES("4"," El Dragón que Perdió su Fuego","Cuento","Cuento de amabilidad y risa");





DROP TABLE IF EXISTS `memorama`;


CREATE TABLE `memorama` (
  `idmemorama` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(45) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `clasificacion` varchar(45) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `dificultad` int DEFAULT NULL,
  PRIMARY KEY (`idmemorama`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO memorama VALUES("1","Grupo1","Frutas","1");
INSERT INTO memorama VALUES("2","Grupo2","Frutas","2");
INSERT INTO memorama VALUES("3","Grupo3","Frutas","3");





DROP TABLE IF EXISTS `musica`;


CREATE TABLE `musica` (
  `idmusica` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(45) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `tipo` varchar(45) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `duracion` varchar(45) COLLATE utf8mb4_general_ci DEFAULT NULL,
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
  `idsesion` int NOT NULL AUTO_INCREMENT,
  `fecha` date DEFAULT NULL,
  `idusuario` int DEFAULT NULL,
  `iddetallejuego` int DEFAULT NULL,
  `idmusica` int DEFAULT NULL,
  `idlectura` int DEFAULT NULL,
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
  `idSupUsuario` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(45) COLLATE utf8mb4_general_ci NOT NULL,
  `ape` varchar(45) COLLATE utf8mb4_general_ci NOT NULL,
  `fenaci` date NOT NULL,
  `telefono` varchar(45) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(45) COLLATE utf8mb4_general_ci NOT NULL,
  `relacion` varchar(45) COLLATE utf8mb4_general_ci NOT NULL,
  `contraseña` varchar(45) COLLATE utf8mb4_general_ci NOT NULL,
  `idUsuario` int NOT NULL,
  PRIMARY KEY (`idSupUsuario`),
  KEY `idUsuario` (`idUsuario`),
  CONSTRAINT `superusuario_ibfk_1` FOREIGN KEY (`idUsuario`) REFERENCES `usuario` (`idUsuario`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;






DROP TABLE IF EXISTS `usuario`;


CREATE TABLE `usuario` (
  `idUsuario` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `apellidos` varchar(45) COLLATE utf8mb4_general_ci NOT NULL,
  `fechaNac` date NOT NULL,
  `email` varchar(45) COLLATE utf8mb4_general_ci NOT NULL,
  `contraseña` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`idUsuario`)
) ENGINE=InnoDB AUTO_INCREMENT=30 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO usuario VALUES("25","BLANCA PAMELA","Delago Zagal","2025-11-05","dzbo230089@upemor.edu.mx","$2y$10$foT/gD0n/G8dRIAG4pAvW.FFblr8OCquqd9jHgs3VaDfnHS2IFYGy");
INSERT INTO usuario VALUES("26","BLANCA PAMELA","Delago Zagal","2025-10-28","mjuo230383@upemor.edu.mx","$2y$10$i2QIomMlwDo5et7cw5i0DOQJ9HATwwBpwY8OdxohzsBpHfvvL4rLu");
INSERT INTO usuario VALUES("27","BLANCA PAMELA","Delago Zagal","2025-11-02","zacgamer1504@gmail.com","$2y$10$M/wAEC5FlAlkYC5EEwh2ZOa8tI3wunYPTRRUnrKybX9RHPuUgvNfa");
INSERT INTO usuario VALUES("28","BLANCA PAMELA","Delago Zagal","2025-11-04","mjuo230383@upemor.edu.mx","$2y$10$JJvOKjNIbwjJo2RtGnDVBOOfAB12gSk2FJN0e5CCDBnDKu3zBDSNu");
INSERT INTO usuario VALUES("29","BLANCA PAMELA","Delago Zagal","2025-11-04","mjuo230383@upemor.edu.mx","$2y$10$kZSXluJrBDx.BUDG.EWqwOMWtLRyUT94qIEuFovxjU5Iu.KZp/pHS");



