-- Pomáhalo AI
-- Tabuľka automobilov (ponúk na predaj) a ukážkové dáta.
-- Každé auto patrí jednému predajcovi (users 1:N cars).

CREATE TABLE IF NOT EXISTS `cars`
(
    `id`           INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    `userId`       INT UNSIGNED  NOT NULL,
    `brand`        VARCHAR(50)   NOT NULL,
    `model`        VARCHAR(80)   NOT NULL,
    `year`         SMALLINT      NOT NULL,
    `price`        INT UNSIGNED  NOT NULL,
    `mileage`      INT UNSIGNED  NOT NULL,
    `fuel`         VARCHAR(20)   NOT NULL,
    `transmission` VARCHAR(20)   NOT NULL,
    `power`        SMALLINT      NOT NULL,
    `engine`       SMALLINT      NULL,
    `bodyType`     VARCHAR(20)   NOT NULL,
    `description`  TEXT          NULL,
    -- informačné (auditné) stĺpce
    `isValid`      TINYINT(1)    NOT NULL DEFAULT 1,
    `createdAt`    DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `createdBy`    VARCHAR(100)  NOT NULL DEFAULT 'system',
    `updatedAt`    DATETIME      NULL,
    `updatedBy`    VARCHAR(100)  NULL,
    PRIMARY KEY (`id`),
    FOREIGN KEY (`userId`) REFERENCES `users` (`id`) ON DELETE CASCADE
);

INSERT INTO `cars` (`userId`, `brand`, `model`, `year`, `price`, `mileage`, `fuel`, `transmission`, `power`, `engine`,
                    `bodyType`, `description`, `isValid`, `createdAt`, `createdBy`, `updatedAt`, `updatedBy`)
VALUES (2, 'Škoda', 'Octavia Combi 2.0 TDI', 2020, 18900, 98000, 'Diesel', 'Automatická', 110, 1968, 'Kombi',
        'Prvý majiteľ, servisná knižka, nové pneumatiky.', 1, '2026-10-02 09:15:00', 'Peter Kováč', NULL, NULL),
       (4, 'Volkswagen', 'Golf VIII 1.5 TSI', 2022, 21500, 41000, 'Benzín', 'Manuálna', 96, 1498, 'Hatchback',
        'Kupované na Slovensku, nehavarované.', 1, '2026-10-05 14:40:00', 'AutoCentrum s.r.o.', NULL, NULL),
       (3, 'Hyundai', 'i30 Wagon 1.5 DPI', 2019, 16700, 76500, 'Benzín', 'Manuálna', 88, 1482, 'Kombi',
        'Ťažné zariadenie, zimné pneumatiky v cene.', 1, '2026-10-11 18:05:00', 'Jana Malá',
        '2026-10-15 10:20:00', 'Jana Malá'),
       (4, 'Toyota', 'Corolla TS 1.8 Hybrid', 2021, 19400, 63000, 'Hybrid', 'Automatická', 90, 1798, 'Kombi',
        'Nízka spotreba, adaptívny tempomat.', 1, '2026-10-20 08:30:00', 'AutoCentrum s.r.o.', NULL, NULL),
       (2, 'Tesla', 'Model 3 Long Range', 2021, 29900, 72000, 'Elektro', 'Automatická', 324, NULL, 'Sedan',
        'Autopilot, tepelné čerpadlo, batéria v záruke.', 0, '2026-10-28 16:50:00', 'Peter Kováč',
        '2026-11-03 12:00:00', 'Peter Kováč');
