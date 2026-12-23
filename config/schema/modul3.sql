-- VSES Module 3: Lecturer Dashboard (Videos & Evaluations)
USE `vses_db`;

CREATE TABLE IF NOT EXISTS `videos` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `classroom_id` INT UNSIGNED NOT NULL,
    `student_id` INT UNSIGNED NULL,
    `title` VARCHAR(200) NOT NULL,
    `description` TEXT NULL,
    `video_path` VARCHAR(255) NOT NULL,
    `thumbnail_path` VARCHAR(255) NULL,
    `status` ENUM('submitted','under_review','correction_requested','approved') NOT NULL DEFAULT 'submitted',
    `is_published` TINYINT(1) NOT NULL DEFAULT 0,
    `submitted_at` DATETIME NOT NULL,
    `locked_at` DATETIME NULL,
    `locked_by` INT UNSIGNED NULL,
    `created` DATETIME NOT NULL,
    `modified` DATETIME NOT NULL,
    PRIMARY KEY (`id`),
    CONSTRAINT `fk_videos_classroom` FOREIGN KEY (`classroom_id`) REFERENCES `classrooms`(`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_videos_student` FOREIGN KEY (`student_id`) REFERENCES `students`(`id`) ON DELETE SET NULL,
    CONSTRAINT `fk_videos_locked_by` FOREIGN KEY (`locked_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `evaluations` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `video_id` INT UNSIGNED NOT NULL,
    `evaluator_id` INT UNSIGNED NOT NULL,
    `decision` ENUM('comment','request_correction','approve') NOT NULL DEFAULT 'comment',
    `score` INT NULL,
    `comment` TEXT NOT NULL,
    `created` DATETIME NOT NULL,
    PRIMARY KEY (`id`),
    CONSTRAINT `fk_eval_video` FOREIGN KEY (`video_id`) REFERENCES `videos`(`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_eval_evaluator` FOREIGN KEY (`evaluator_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;