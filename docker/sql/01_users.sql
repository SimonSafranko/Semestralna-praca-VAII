-- Tabuľka používateľov a testovacie účty (heslo všetkých účtov: heslo123).

CREATE TABLE IF NOT EXISTS `users`
(
    `id`        INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `login`     VARCHAR(50)  NOT NULL,
    `name`      VARCHAR(100) NOT NULL,
    `email`     VARCHAR(100) NOT NULL,
    `password`  VARCHAR(255) NOT NULL,
    `role`      VARCHAR(10)  NOT NULL DEFAULT 'user',
    `createdAt` DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE (`login`),
    UNIQUE (`email`)
);

INSERT INTO `users` (`login`, `name`, `email`, `password`, `role`, `createdAt`)
VALUES ('admin', 'Administrátor', 'admin@carsellandcompare.sk',
        '$2y$10$MtQt96nrr5zEN2INRccT3eRtjTkS3.a0xKiw1/e5WoDjoyJ0PLl5u', 'admin', '2026-10-01 08:00:00'),
       ('peter', 'Peter Kováč', 'peter.kovac@example.com',
        '$2y$10$ZjsMOac4TGt5t985.gYAyOjsVAOlbHBbU2rdvNuakpeKYclt545ny', 'user', '2026-10-01 09:00:00'),
       ('jana', 'Jana Malá', 'jana.mala@example.com',
        '$2y$10$CaELkYAKsTYDwAzCepuVJu96cqLTFbMyTuJhyTy0X.Jru9ptZy6vO', 'user', '2026-10-01 10:00:00'),
       ('autocentrum', 'AutoCentrum s.r.o.', 'info@autocentrum.example.com',
        '$2y$10$1DE2X5XKEK.IcY.xb9pnK.Z.L.W4vIWysK6VMO6GtEJUNMV48lDgS', 'user', '2026-10-01 11:00:00');
