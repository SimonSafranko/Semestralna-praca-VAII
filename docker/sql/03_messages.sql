-- Správy medzi záujemcom a predajcom k ponuke auta (cars 1:N messages, users 1:N messages).

CREATE TABLE IF NOT EXISTS `messages`
(
    `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `carId`       INT UNSIGNED NOT NULL,
    `senderId`    INT UNSIGNED NOT NULL,
    `recipientId` INT UNSIGNED NOT NULL,
    `text`        TEXT         NOT NULL,
    `createdAt`   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updatedAt`   DATETIME     NULL,
    PRIMARY KEY (`id`),
    FOREIGN KEY (`carId`) REFERENCES `cars` (`id`) ON DELETE CASCADE,
    FOREIGN KEY (`senderId`) REFERENCES `users` (`id`) ON DELETE CASCADE,
    FOREIGN KEY (`recipientId`) REFERENCES `users` (`id`) ON DELETE CASCADE
);

INSERT INTO `messages` (`carId`, `senderId`, `recipientId`, `text`, `createdAt`, `updatedAt`)
VALUES (1, 3, 2, 'Dobrý deň, je Octavia ešte k dispozícii? Dala by sa dohodnúť obhliadka cez víkend?',
        '2026-10-06 19:12:00', NULL),
       (2, 2, 4, 'Zdravím, aká je posledná cena pri platbe v hotovosti?', '2026-10-08 08:45:00', NULL),
       (4, 3, 4, 'Mala by som záujem o Corollu. Bolo auto servisované v autorizovanom servise?',
        '2026-10-22 17:30:00', '2026-10-22 17:41:00'),
       (3, 2, 3, 'Dobrý deň, sú zimné pneumatiky na diskoch?', '2026-10-25 11:05:00', NULL);
