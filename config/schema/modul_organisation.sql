-- VSES Module: Organisation / Visitor (Browse projects + offers)
-- Run AFTER vses_db.sql and modul3.sql  (phpMyAdmin > vses_db > Import)
USE `vses_db`;

CREATE TABLE IF NOT EXISTS `offers` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `video_id` INT UNSIGNED NOT NULL,
    `organisation_id` INT UNSIGNED NOT NULL,
    `type` ENUM('internship','contract') NOT NULL DEFAULT 'internship',
    `message` TEXT NULL,
    `status` ENUM('sent','accepted','declined') NOT NULL DEFAULT 'sent',
    `created` DATETIME NOT NULL,
    `modified` DATETIME NOT NULL,
    PRIMARY KEY (`id`),
    KEY `idx_offers_video` (`video_id`),
    KEY `idx_offers_organisation` (`organisation_id`),
    CONSTRAINT `fk_offers_video` FOREIGN KEY (`video_id`) REFERENCES `videos`(`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_offers_organisation` FOREIGN KEY (`organisation_id`) REFERENCES `organisations`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
