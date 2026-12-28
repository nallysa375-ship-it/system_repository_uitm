-- Run ONCE, after Husna's files: modul3.sql, modul_organisation.sql,
-- sample_published_video.sql, modul_organisation_v2.sql. (Replaces student_module.sql)
USE `vses_db`;

ALTER TABLE `videos`
    ADD COLUMN `github_url` VARCHAR(255) NULL AFTER `tech_stack`,
    ADD COLUMN `publish_consent` TINYINT(1) NOT NULL DEFAULT 0 AFTER `github_url`;

ALTER TABLE `project_members` CHANGE `project_id` `video_id` INT NOT NULL;
ALTER TABLE `project_files`   CHANGE `project_id` `video_id` INT NOT NULL;
ALTER TABLE `status_history`  CHANGE `project_id` `video_id` INT NOT NULL;
ALTER TABLE `change_requests` CHANGE `project_id` `video_id` INT NOT NULL;

DROP TABLE IF EXISTS `projects`;
