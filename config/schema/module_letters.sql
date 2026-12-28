-- VSES Module: Appreciation Letters & Notifications
-- Import order: vses_db.sql -> modul3.sql -> module_letters.sql (this file)
USE `vses_db`;

CREATE TABLE IF NOT EXISTS `certificates` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `video_id` INT UNSIGNED NOT NULL,
    `reference_no` VARCHAR(60) NOT NULL,
    `verify_token` CHAR(32) NOT NULL,
    -- snapshot of the details at the time of issue, so an issued letter does not change
    `project_title` VARCHAR(200) NOT NULL,
    `class_code` VARCHAR(20) NOT NULL,
    `course_code` VARCHAR(20) NOT NULL,
    `course_name` VARCHAR(150) NOT NULL,
    `semester` VARCHAR(10) NOT NULL,
    `lecturer_name` VARCHAR(100) NOT NULL,
    `issued_at` DATETIME NOT NULL,
    `revoked_at` DATETIME NULL,
    `created` DATETIME NOT NULL,
    `modified` DATETIME NOT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_cert_video` (`video_id`),
    UNIQUE KEY `uq_cert_ref` (`reference_no`),
    UNIQUE KEY `uq_cert_token` (`verify_token`),
    CONSTRAINT `fk_cert_video` FOREIGN KEY (`video_id`) REFERENCES `videos`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `certificate_recipients` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `certificate_id` INT UNSIGNED NOT NULL,
    `user_id` INT UNSIGNED NULL,
    `name` VARCHAR(100) NOT NULL,
    `student_no` VARCHAR(20) NOT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_certrec` (`certificate_id`, `student_no`),
    CONSTRAINT `fk_certrec_cert` FOREIGN KEY (`certificate_id`) REFERENCES `certificates`(`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_certrec_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `notifications` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` INT UNSIGNED NOT NULL,
    `title` VARCHAR(150) NOT NULL,
    `message` VARCHAR(500) NOT NULL,
    `link` VARCHAR(255) NULL,
    `email_status` ENUM('off','sent','failed') NOT NULL DEFAULT 'off',
    `read_at` DATETIME NULL,
    `created` DATETIME NOT NULL,
    PRIMARY KEY (`id`),
    KEY `idx_notif_user_read` (`user_id`, `read_at`),
    CONSTRAINT `fk_notif_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
