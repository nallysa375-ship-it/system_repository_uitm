-- Run ONCE, after modul_organisation.sql and sample_published_video.sql
USE `vses_db`;

ALTER TABLE `videos`
    ADD COLUMN `category` VARCHAR(60) NULL AFTER `description`,
    ADD COLUMN `tech_stack` VARCHAR(150) NULL AFTER `category`;

CREATE TABLE IF NOT EXISTS `bookmarks` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `organisation_id` INT UNSIGNED NOT NULL,
    `video_id` INT UNSIGNED NOT NULL,
    `created` DATETIME NOT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_bookmarks_org_video` (`organisation_id`, `video_id`),
    KEY `idx_bookmarks_video` (`video_id`),
    CONSTRAINT `fk_bookmarks_organisation` FOREIGN KEY (`organisation_id`) REFERENCES `organisations`(`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_bookmarks_video` FOREIGN KEY (`video_id`) REFERENCES `videos`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

UPDATE `videos` SET `category`='Mobile App', `tech_stack`='Flutter, Firebase', `thumbnail_path`='img/campus.jpg', `video_path`='videos/campus.mp4' WHERE `title` LIKE '[DEMO] Smart Campus%';
UPDATE `videos` SET `category`='E-Commerce', `tech_stack`='PHP, MySQL, Bootstrap', `thumbnail_path`='img/food.jpg', `video_path`='videos/food.mp4' WHERE `title` LIKE '[DEMO] Local Food%';
UPDATE `videos` SET `category`='Booking', `tech_stack`='PHP, MySQL, JavaScript', `thumbnail_path`='img/library.jpg', `video_path`='videos/library.mp4' WHERE `title` LIKE '[DEMO] Library Seat%';
UPDATE `videos` SET `category`='Community', `tech_stack`='PHP, MySQL', `thumbnail_path`='img/charity.jpg', `video_path`='videos/charity.mp4' WHERE `title` LIKE '[DEMO] Online Charity%';
UPDATE `videos` SET `category`='Management', `tech_stack`='PHP, MySQL, Bootstrap', `thumbnail_path`='img/event.jpg', `video_path`='videos/event.mp4' WHERE `title` LIKE '[DEMO] Event Registration%';