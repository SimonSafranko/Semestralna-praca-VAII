CREATE TABLE `users` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `login` varchar(50) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(10) NOT NULL DEFAULT 'user',
  `createdAt` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `login` (`login`),
  UNIQUE KEY `email` (`email`)
);

INSERT INTO `users` VALUES
(1,'admin','Administrátor','admin@carsellandcompare.sk','$2y$10$MtQt96nrr5zEN2INRccT3eRtjTkS3.a0xKiw1/e5WoDjoyJ0PLl5u','admin','2026-10-01 08:00:00'),
(2,'peter','Peter Kováč','peter.kovac@example.com','$2y$10$ZjsMOac4TGt5t985.gYAyOjsVAOlbHBbU2rdvNuakpeKYclt545ny','user','2026-10-01 09:00:00'),
(3,'jana','Jana Malá','jana.mala@example.com','$2y$10$CaELkYAKsTYDwAzCepuVJu96cqLTFbMyTuJhyTy0X.Jru9ptZy6vO','user','2026-10-01 10:00:00'),
(4,'autocentrum','AutoCentrum s.r.o.','info@autocentrum.example.com','$2y$10$1DE2X5XKEK.IcY.xb9pnK.Z.L.W4vIWysK6VMO6GtEJUNMV48lDgS','user','2026-10-01 11:00:00');

CREATE TABLE `cars` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `userId` int(10) unsigned NOT NULL,
  `brand` varchar(50) NOT NULL,
  `model` varchar(80) NOT NULL,
  `year` smallint(6) NOT NULL,
  `price` int(10) unsigned NOT NULL,
  `mileage` int(10) unsigned NOT NULL,
  `fuel` varchar(20) NOT NULL,
  `transmission` varchar(20) NOT NULL,
  `power` smallint(6) NOT NULL,
  `engine` smallint(6) DEFAULT NULL,
  `bodyType` varchar(20) NOT NULL,
  `description` text DEFAULT NULL,
  `isValid` tinyint(1) NOT NULL DEFAULT 1,
  `createdAt` datetime NOT NULL DEFAULT current_timestamp(),
  `createdBy` varchar(100) NOT NULL DEFAULT 'system',
  `updatedAt` datetime DEFAULT NULL,
  `updatedBy` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `userId` (`userId`),
  FOREIGN KEY (`userId`) REFERENCES `users` (`id`) ON DELETE CASCADE
);

INSERT INTO `cars` VALUES
(1,2,'Škoda','Octavia Combi 2.0 TDI',2020,18900,98000,'Diesel','Automatická',110,1968,'Kombi','Prvý majiteľ, servisná knižka, nové pneumatiky.',1,'2026-10-02 09:15:00','Peter Kováč',NULL,NULL),
(2,4,'Volkswagen','Golf VIII 1.5 TSI',2022,21500,41000,'Benzín','Manuálna',96,1498,'Hatchback','Kupované na Slovensku, nehavarované.',1,'2026-10-05 14:40:00','AutoCentrum s.r.o.',NULL,NULL),
(3,3,'Hyundai','i30 Wagon 1.5 DPI',2019,16700,76500,'Benzín','Manuálna',88,1482,'Kombi','Ťažné zariadenie, zimné pneumatiky v cene.',1,'2026-10-11 18:05:00','Jana Malá','2026-10-15 10:20:00','Jana Malá'),
(4,4,'Toyota','Corolla TS 1.8 Hybrid',2021,19400,63000,'Hybrid','Automatická',90,1798,'Kombi','Nízka spotreba, adaptívny tempomat.',1,'2026-10-20 08:30:00','AutoCentrum s.r.o.',NULL,NULL),
(5,2,'Tesla','Model 3 Long Range',2021,29900,72000,'Elektro','Automatická',324,NULL,'Sedan','Autopilot, tepelné čerpadlo, batéria v záruke.',0,'2026-10-28 16:50:00','Peter Kováč','2026-11-03 12:00:00','Peter Kováč');

CREATE TABLE `messages` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `carId` int(10) unsigned NOT NULL,
  `senderId` int(10) unsigned NOT NULL,
  `recipientId` int(10) unsigned NOT NULL,
  `text` text NOT NULL,
  `createdAt` datetime NOT NULL DEFAULT current_timestamp(),
  `updatedAt` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `carId` (`carId`),
  KEY `senderId` (`senderId`),
  KEY `recipientId` (`recipientId`),
  FOREIGN KEY (`carId`) REFERENCES `cars` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`senderId`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`recipientId`) REFERENCES `users` (`id`) ON DELETE CASCADE
);

INSERT INTO `messages` VALUES
(1,1,3,2,'Dobrý deň, je Octavia ešte k dispozícii? Dala by sa dohodnúť obhliadka cez víkend?','2026-10-06 19:12:00',NULL),
(2,2,2,4,'Zdravím, aká je posledná cena pri platbe v hotovosti?','2026-10-08 08:45:00',NULL),
(3,4,3,4,'Mala by som záujem o Corollu. Bolo auto servisované v autorizovanom servise?','2026-10-22 17:30:00','2026-10-22 17:41:00'),
(4,3,2,3,'Dobrý deň, sú zimné pneumatiky na diskoch?','2026-10-25 11:05:00',NULL);

CREATE TABLE `favourites` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `userId` int(10) unsigned NOT NULL,
  `carId` int(10) unsigned NOT NULL,
  `createdAt` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `userId` (`userId`,`carId`),
  KEY `carId` (`carId`),
  FOREIGN KEY (`userId`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`carId`) REFERENCES `cars` (`id`) ON DELETE CASCADE
);

INSERT INTO `favourites` VALUES
(1,3,1,'2026-10-07 20:00:00'),
(2,2,4,'2026-10-21 09:00:00');
