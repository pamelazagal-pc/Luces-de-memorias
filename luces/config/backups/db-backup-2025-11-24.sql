

DROP TABLE IF EXISTS `ahorcado`;


CREATE TABLE `ahorcado` (
  `idahorcado` int(11) NOT NULL AUTO_INCREMENT,
  `respuesta` varchar(45) DEFAULT NULL,
  `clasificacion` varchar(45) DEFAULT NULL,
  `dificultad` int(11) DEFAULT NULL,
  PRIMARY KEY (`idahorcado`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO ahorcado VALUES("1","Naranja","Fruta","1");
INSERT INTO ahorcado VALUES("2","Platano","Fruta","1");
INSERT INTO ahorcado VALUES("3","Escuela","Lugar","2");
INSERT INTO ahorcado VALUES("4","Hospital","Lugar","2");
INSERT INTO ahorcado VALUES("5","Rinoceronte","Animal","3");
INSERT INTO ahorcado VALUES("6","Ajolote","Animal","3");
INSERT INTO ahorcado VALUES("7","ornitorrinco","animal","3");





DROP TABLE IF EXISTS `anagrama`;


CREATE TABLE `anagrama` (
  `idanagrama` int(11) NOT NULL AUTO_INCREMENT,
  `respuesta` varchar(45) DEFAULT NULL,
  `grupo` varchar(45) DEFAULT NULL,
  `dificultad` int(11) DEFAULT NULL,
  PRIMARY KEY (`idanagrama`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO anagrama VALUES("1","Mesa","Objeto","1");
INSERT INTO anagrama VALUES("2","Goma","Objeto","1");
INSERT INTO anagrama VALUES("3","Mariposa","Animal","2");
INSERT INTO anagrama VALUES("4","Tiburon","Animal","2");
INSERT INTO anagrama VALUES("5","Arquitectura","Profesión","3");
INSERT INTO anagrama VALUES("6","Aero","Profesión","1");
INSERT INTO anagrama VALUES("8","pedro","nombre","2");
INSERT INTO anagrama VALUES("9","hola","cuando saludas","1");
INSERT INTO anagrama VALUES("10","cebolla","verdura","2");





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
) ENGINE=InnoDB AUTO_INCREMENT=42 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO detallejuego VALUES("12","easy","1.5","juego de agilidad mental","0.044","300","0","9","0","0");
INSERT INTO detallejuego VALUES("13","medium","2","juego de agilidad mental","0.098","300","0","10","0","0");
INSERT INTO detallejuego VALUES("14","easy","1.5","juego de agilidad mental","0.081","300","0","6","0","0");
INSERT INTO detallejuego VALUES("15","easy","1.5","juego de agilidad mental","0.041","300","0","2","0","0");
INSERT INTO detallejuego VALUES("16","easy","1.5","juego de agilidad mental","0.045","300","0","1","0","0");
INSERT INTO detallejuego VALUES("17","easy","1.5","juego de agilidad mental","0.058","300","0","9","0","0");
INSERT INTO detallejuego VALUES("18","easy","1.5","juego de agilidad mental","0.044","300","0","2","0","0");
INSERT INTO detallejuego VALUES("19","easy","4","juego de creatividad","8.652","200","0","0","2","0");
INSERT INTO detallejuego VALUES("20","easy","1.5","juego de agilidad mental","0.052","300","0","9","0","0");
INSERT INTO detallejuego VALUES("21","easy","4","Juego de retencion de memoria","31.825","100","1","0","0","0");
INSERT INTO detallejuego VALUES("23","easy","4","juego de visualizacion","3","100","0","0","0","0");
INSERT INTO detallejuego VALUES("24","medium","5","juego de visualizacion","5","100","0","0","0","0");
INSERT INTO detallejuego VALUES("25","medium","5","juego de visualizacion","7","100","0","0","0","2");
INSERT INTO detallejuego VALUES("26","easy","4","Juego de retencion de memoria","68.006","100","1","0","0","0");
INSERT INTO detallejuego VALUES("27","easy","1.5","juego de agilidad mental","0.094","300","0","1","0","0");
INSERT INTO detallejuego VALUES("28","medium","5","juego de creatividad","40.014","200","0","0","3","0");
INSERT INTO detallejuego VALUES("29","medium","5","juego de creatividad","23.265","200","0","0","4","0");
INSERT INTO detallejuego VALUES("30","easy","1.5","juego de agilidad mental","0.043","300","0","1","0","0");
INSERT INTO detallejuego VALUES("31","easy","4","juego de creatividad","12.99","200","0","0","2","0");
INSERT INTO detallejuego VALUES("32","easy","4","Juego de retencion de memoria","34.49","100","1","0","0","0");
INSERT INTO detallejuego VALUES("33","easy","4","juego de visualizacion","4","100","0","0","0","1");
INSERT INTO detallejuego VALUES("34","easy","4","juego de creatividad","10.197","200","0","0","2","0");
INSERT INTO detallejuego VALUES("35","easy","4","juego de creatividad","13.135","200","0","0","1","0");
INSERT INTO detallejuego VALUES("36","easy","4","juego de creatividad","5.646","200","0","0","1","0");
INSERT INTO detallejuego VALUES("37","easy","1.5","juego de agilidad mental","0.041","300","0","9","0","0");
INSERT INTO detallejuego VALUES("38","easy","4","juego de visualizacion","8","100","0","0","0","1");
INSERT INTO detallejuego VALUES("39","easy","4","juego de creatividad","6.952","200","0","0","1","0");
INSERT INTO detallejuego VALUES("40","easy","1.5","juego de agilidad mental","0.04","300","","9","","");
INSERT INTO detallejuego VALUES("41","easy","1.5","juego de agilidad mental","0.063","300","","6","","");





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






DROP TABLE IF EXISTS `diferencia`;


CREATE TABLE `diferencia` (
  `iddiferencia` int(11) NOT NULL AUTO_INCREMENT,
  `respuesta` varchar(45) DEFAULT NULL,
  `clasificacion` varchar(45) DEFAULT NULL,
  `dificultad` varchar(45) DEFAULT NULL,
  `correcta` varchar(45) DEFAULT NULL,
  PRIMARY KEY (`iddiferencia`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO diferencia VALUES("1","5","espacio","facil","5");
INSERT INTO diferencia VALUES("2","10","ardilla","medio","10");
INSERT INTO diferencia VALUES("3","15","chica","dificil","15");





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
) ENGINE=InnoDB AUTO_INCREMENT=76 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO sesion VALUES("1","2025-11-14","32","0","0","0");
INSERT INTO sesion VALUES("2","2025-11-16","45","0","0","0");
INSERT INTO sesion VALUES("3","2025-11-16","32","0","0","0");
INSERT INTO sesion VALUES("4","2025-11-16","32","0","0","0");
INSERT INTO sesion VALUES("5","2025-11-16","32","0","0","0");
INSERT INTO sesion VALUES("6","2025-11-16","32","0","0","0");
INSERT INTO sesion VALUES("7","2025-11-16","51","0","0","0");
INSERT INTO sesion VALUES("8","2025-11-16","51","0","0","0");
INSERT INTO sesion VALUES("18","2025-11-17","32","0","0","0");
INSERT INTO sesion VALUES("20","2025-11-17","32","0","0","0");
INSERT INTO sesion VALUES("22","2025-11-17","1","12","0","0");
INSERT INTO sesion VALUES("23","2025-11-17","45","0","0","0");
INSERT INTO sesion VALUES("24","2025-11-17","1","13","0","0");
INSERT INTO sesion VALUES("25","2025-11-17","32","0","0","0");
INSERT INTO sesion VALUES("26","2025-11-17","1","14","0","0");
INSERT INTO sesion VALUES("27","2025-11-17","1","15","0","0");
INSERT INTO sesion VALUES("28","2025-11-17","32","0","0","0");
INSERT INTO sesion VALUES("29","2025-11-17","32","16","0","0");
INSERT INTO sesion VALUES("30","2025-11-17","45","0","0","0");
INSERT INTO sesion VALUES("31","2025-11-17","45","17","0","0");
INSERT INTO sesion VALUES("32","2025-11-17","45","18","0","0");
INSERT INTO sesion VALUES("33","2025-11-17","32","19","0","0");
INSERT INTO sesion VALUES("34","2025-11-17","45","20","0","0");
INSERT INTO sesion VALUES("35","2025-11-17","45","21","0","0");
INSERT INTO sesion VALUES("36","2025-11-17","45","23","0","0");
INSERT INTO sesion VALUES("37","2025-11-17","45","24","0","0");
INSERT INTO sesion VALUES("38","2025-11-17","45","25","0","0");
INSERT INTO sesion VALUES("39","2025-11-18","52","0","0","0");
INSERT INTO sesion VALUES("40","2025-11-18","52","0","0","0");
INSERT INTO sesion VALUES("41","2025-11-19","32","0","0","0");
INSERT INTO sesion VALUES("42","2025-11-21","32","0","0","0");
INSERT INTO sesion VALUES("43","2025-11-21","32","0","0","0");
INSERT INTO sesion VALUES("44","2025-11-21","32","0","0","0");
INSERT INTO sesion VALUES("45","2025-11-21","32","0","0","0");
INSERT INTO sesion VALUES("46","2025-11-21","32","0","0","0");
INSERT INTO sesion VALUES("47","2025-11-21","32","26","0","0");
INSERT INTO sesion VALUES("48","2025-11-21","32","27","0","0");
INSERT INTO sesion VALUES("49","2025-11-21","32","0","0","0");
INSERT INTO sesion VALUES("50","2025-11-21","32","0","0","0");
INSERT INTO sesion VALUES("51","2025-11-22","53","0","0","0");
INSERT INTO sesion VALUES("52","2025-11-22","53","0","0","0");
INSERT INTO sesion VALUES("53","2025-11-22","32","28","0","0");
INSERT INTO sesion VALUES("54","2025-11-22","32","29","0","0");
INSERT INTO sesion VALUES("55","2025-11-22","53","30","0","0");
INSERT INTO sesion VALUES("56","2025-11-22","32","31","0","0");
INSERT INTO sesion VALUES("57","2025-11-22","53","32","0","0");
INSERT INTO sesion VALUES("58","2025-11-22","53","33","0","0");
INSERT INTO sesion VALUES("59","2025-11-22","32","34","0","0");
INSERT INTO sesion VALUES("60","2025-11-22","32","35","0","0");
INSERT INTO sesion VALUES("61","2025-11-22","53","0","0","0");
INSERT INTO sesion VALUES("62","2025-11-22","32","36","0","0");
INSERT INTO sesion VALUES("63","2025-11-22","53","37","0","0");
INSERT INTO sesion VALUES("64","2025-11-22","32","0","0","0");
INSERT INTO sesion VALUES("65","2025-11-22","32","38","0","0");
INSERT INTO sesion VALUES("66","2025-11-22","32","39","0","0");
INSERT INTO sesion VALUES("67","2025-11-23","32","","","");
INSERT INTO sesion VALUES("68","2025-11-23","32","40","","");
INSERT INTO sesion VALUES("69","2025-11-23","32","41","","");
INSERT INTO sesion VALUES("70","2025-11-23","32","","","");
INSERT INTO sesion VALUES("71","2025-11-23","32","","","");
INSERT INTO sesion VALUES("72","2025-11-23","32","","","");
INSERT INTO sesion VALUES("73","2025-11-23","32","","","");
INSERT INTO sesion VALUES("74","2025-11-23","32","","","");
INSERT INTO sesion VALUES("75","2025-11-23","32","","","");





DROP TABLE IF EXISTS `superusuario`;


CREATE TABLE `superusuario` (
  `idSupUsuario` int(11) NOT NULL AUTO_INCREMENT,
  `nom` varchar(45) NOT NULL,
  `ape` varchar(45) NOT NULL,
  `fenaci` date NOT NULL,
  `telefono` varchar(45) NOT NULL,
  `email` varchar(45) NOT NULL,
  `relacion` varchar(45) NOT NULL,
  `contraseña` varchar(250) NOT NULL,
  `idUsuario` int(11) NOT NULL,
  PRIMARY KEY (`idSupUsuario`),
  KEY `idUsuario` (`idUsuario`),
  CONSTRAINT `superusuario_ibfk_1` FOREIGN KEY (`idUsuario`) REFERENCES `usuario` (`idUsuario`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO superusuario VALUES("2","Uri Martinez Jahen","asd","2025-11-06","845-784-8565","dzbo230089@upemor.edu.mx","familiar","$2y$10$i4M.uRia8ZAe.QWYtknMAuwCoq3KjmNn77HoPm","32");
INSERT INTO superusuario VALUES("3","Uri Martinez Jahen","asd","2021-01-23","845-784-8565","correo@gmaill.com","familiar","$2y$10$.pkI66JLnP0h78LFRzLWLuj0H04qJGBJgj/axA","33");
INSERT INTO superusuario VALUES("4","Uri Martinez Jahen","asd","2025-11-11","845-784-8565","correo11@gmaill.com","familiar","$2y$10$OxarODl13n0IcTyl1Ub1eORjFg89P5/5Li9Ss8","34");
INSERT INTO superusuario VALUES("5","ads","asd","2025-11-02","456-481-4512","correo111@gmaill.com","familiar","$2y$10$xbpqDfVuX4ll1tG0Ym2wcuJQXiSEk1UNB9tj6No2jTyerWnnaQ0Iq","35");





DROP TABLE IF EXISTS `usuario`;


CREATE TABLE `usuario` (
  `idUsuario` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(255) NOT NULL,
  `apellidos` varchar(45) NOT NULL,
  `fechaNac` date NOT NULL,
  `email` varchar(45) NOT NULL,
  `contraseña` varchar(255) NOT NULL,
  PRIMARY KEY (`idUsuario`)
) ENGINE=InnoDB AUTO_INCREMENT=54 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO usuario VALUES("1","sisisis","intento si","2025-11-05","prueba@gmail.com","contraseña");
INSERT INTO usuario VALUES("32","BLANCA PAMELA","intento si","2025-10-27","mjuo230383@upemor.edu.mx","$2y$10$hJfYxUCSv1.GgFc/VUGhveiHTKAzpmkBD3ZmuRvCxvh9ncTai6aCO");
INSERT INTO usuario VALUES("33","Cuau","intento si","2025-11-07","correodeberas@gmail.com","$2y$10$Z0YYccSgPoI1awT0t3Yp5euZyF4MNa5JCrpzZ/DznEDwVMLswOnNm");
INSERT INTO usuario VALUES("34","URI JOSAFAT","intento si","2025-10-29","zacgamer1504@gmail.com","$2y$10$8.9blpmFYHDQBbshNzYwWuCXn87FcJToEbd4bIX0jn/xSAEYyQLTi");
INSERT INTO usuario VALUES("35","hh","carlos","2025-11-04","asdasd@gmail.com","$2y$10$vPWl2gwrTvfOGy0uQYREeujPGWfIjD6pVzmetrOBGDy7MCz3sP3J.");
INSERT INTO usuario VALUES("36","sii","bodoque","2025-10-26","qwer@gmail.com","$2y$10$rnQ88/YjXREBq0YvVNsVneGfpbM818JTUfI9fc12C/Ng3qcuv0fee");
INSERT INTO usuario VALUES("37","sii","asddf","2025-10-27","casaamazoncuenta@gmail.com","$2y$10$X/l/gDuNAPO7YBYul4xJi.W1syAUTdXkNjAxckTmERZwB3s/NqXnO");
INSERT INTO usuario VALUES("38","qqqqq","Delago Zagal","2025-10-29","zacgamer1504jahen@gmail.com","$2y$10$xRh2YERe/K7yyN3Vrv1hv.f.tDMImx4Hcp9DIClcftRuCirTTRNk.");
INSERT INTO usuario VALUES("39","wwwwww","qqqqq","2025-10-26","zacgamer1504jahen@gmail.com","$2y$10$EBhoE7M3Sb74rYqDzacsTewk3HT9LPV3xaVLan0.k/0St.8kWzblm");
INSERT INTO usuario VALUES("40","llll","qqqq","2025-11-01","qwewqe@gmail.com","$2y$10$pDKAOmvh06hWxwe6igqfxuBNn39SR64fXRBSm6a6h1NEdmwS/0J9W");
INSERT INTO usuario VALUES("41","222","222","2025-11-04","2222@gmail.com","$2y$10$URqCfwRkPlW4SalqwpFcdeI/9OTHNfxk6fSSAHrFTRKxkuRVw5Tfq");
INSERT INTO usuario VALUES("42","4444","44444","2025-11-01","4444@gmail.com","$2y$10$8aWFs8m7hoWLKEA6G6ISKeWCcGwab/YmH3xOwVd7HYDgvEf6FHSgO");
INSERT INTO usuario VALUES("43","5555","Delago Zagal","2025-10-28","5555@gmail.com","$2y$10$KHDawFZYyMCdgOAna6dU3upg1rBuf40Nx03tbiccYqlib4LXAqHfS");
INSERT INTO usuario VALUES("44","6666","6666","2025-10-29","6663@gmail.com","$2y$10$efyKRCtrbckPG2tJyOuqp.FfCnB5iiUMRKMDxdyjr55ZgKFdCVxRK");
INSERT INTO usuario VALUES("45","pedro","Delago Zagal","2025-11-01","pedro@gmail.com","$2y$10$TZE9FKBX//zApm6c0gtSmuaxIXAF06rCNXc/d.uMVwTA/1RA/zgKG");
INSERT INTO usuario VALUES("46","cuau","cuau","2025-10-29","cuau@gmail.com","$2y$10$1hq5AOZ.s5WCQna7dMDzjebzgfp1kLArKQSjH9OMPSpYkMNGWpoqq");
INSERT INTO usuario VALUES("47","lopes","lopes","2025-10-26","lopes@gmail.com","$2y$10$oUByP3qv9rFB.uN9faVw8O9hItuUFdclZ8n4MlGn/Pvcaz6IFVJ8S");
INSERT INTO usuario VALUES("48","DAVID","Delago Zagal","2025-10-28","david@gmail","$2y$10$U8UAtMle50AyasdJRQB4/u4BrLHWcDOWr19QYmRYmWvMYqEcC5UVG");
INSERT INTO usuario VALUES("49","Joel Yosset","Cordero Beltrán","2005-11-02","cbjo231091@upemor.edu.mx","$2y$10$7QCvjB0YEmLCGu9GBPANxOi6dB4116pDnXx3kd7MbPbwlvQL2QSaG");
INSERT INTO usuario VALUES("50","Moisex","Juarez Rodriguez","2000-04-12","moysex@gmail.com","$2y$10$/NCmDa1Ds8kaPxa1pdCYteMQi4/u7I5F98fjmYqJ4fJAUU7Ekw7ji");
INSERT INTO usuario VALUES("51","si","intento si","2025-11-03","si@gmail.com","$2y$10$AFTBOkk0Lmx3oH9vwpkA3en0VcINWyIpwAAu9cD9Coy7qoJkEraUm");
INSERT INTO usuario VALUES("52","pedro","vazques","2025-11-03","pedrovazque@gmail.com","$2y$10$.ImfU5/bsqYHe0q.QooWtuv.ZLGzRhBahJBzlIfzmnqOqQZu96s7a");
INSERT INTO usuario VALUES("53","maria fernanda","arroyo","2003-11-04","arroyo340@gmail.com","$2y$10$UtiLCsDXveVdFUaoMlr72.KwNJCYA7D.T593GI7Kpu.AZFi81ijpq");



