-- =====================================================================
--  Video Showcase & Evaluation System (VSES) - IMS566 Group Project
--  Module: Login, User & Admin  (users, lecturers, students,
--          organisations, classrooms, activity_logs)
--
--  How to use (XAMPP / phpMyAdmin):
--    1. Open phpMyAdmin > Import > choose this file > Go
--       (it creates the database `vses_db` for you)
--    2. Demo accounts are listed at the bottom of this file.
--
--  Teammates: add your own tables (videos, evaluations, ...) AFTER
--  these, and point your foreign keys at users / students /
--  classrooms / lecturers / organisations.
-- =====================================================================

CREATE DATABASE IF NOT EXISTS `vses_db`
  DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `vses_db`;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `activity_logs`;
DROP TABLE IF EXISTS `students`;
DROP TABLE IF EXISTS `classrooms`;
DROP TABLE IF EXISTS `lecturers`;
DROP TABLE IF EXISTS `organisations`;
DROP TABLE IF EXISTS `users`;
SET FOREIGN_KEY_CHECKS = 1;

-- ---------------------------------------------------------------------
-- users : one row per login account. `role` decides where the user
--         lands after login (auto role detection).
-- ---------------------------------------------------------------------
CREATE TABLE `users` (
  `id`              INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name`            VARCHAR(100) NOT NULL,
  `email`           VARCHAR(150) NOT NULL,
  `password`        VARCHAR(255) NOT NULL,              -- bcrypt hash
  `role`            ENUM('admin','lecturer','student','organisation') NOT NULL DEFAULT 'student',
  `status`          ENUM('active','pending','inactive') NOT NULL DEFAULT 'active',
  `phone`           VARCHAR(20)  DEFAULT NULL,
  `failed_attempts` TINYINT UNSIGNED NOT NULL DEFAULT 0,  -- wrong passwords in a row
  `locked_until`    DATETIME     DEFAULT NULL,           -- temporary lock after 5 failures
  `last_login`      DATETIME     DEFAULT NULL,
  `created`         DATETIME     NOT NULL,
  `modified`        DATETIME     NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_users_email` (`email`),
  KEY `idx_users_role_status` (`role`, `status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- lecturers : extra details for users with role = 'lecturer'
-- ---------------------------------------------------------------------
CREATE TABLE `lecturers` (
  `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id`     INT UNSIGNED NOT NULL,
  `staff_no`    VARCHAR(20)  NOT NULL,
  `department`  VARCHAR(100) DEFAULT NULL,
  `position`    VARCHAR(60)  DEFAULT NULL,
  `created`     DATETIME     NOT NULL,
  `modified`    DATETIME     NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_lecturers_user` (`user_id`),
  UNIQUE KEY `uq_lecturers_staff_no` (`staff_no`),
  CONSTRAINT `fk_lecturers_user` FOREIGN KEY (`user_id`)
    REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- classrooms : a class / group (kelas), taught by one lecturer
-- ---------------------------------------------------------------------
CREATE TABLE `classrooms` (
  `id`           INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `code`         VARCHAR(20)  NOT NULL,                 -- e.g. CDIM2625A
  `course_code`  VARCHAR(20)  NOT NULL,                 -- e.g. IMS566
  `course_name`  VARCHAR(150) NOT NULL,
  `semester`     VARCHAR(10)  NOT NULL,                 -- e.g. 20264
  `lecturer_id`  INT UNSIGNED DEFAULT NULL,
  `description`  TEXT         DEFAULT NULL,
  `created`      DATETIME     NOT NULL,
  `modified`     DATETIME     NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_classrooms_code_course_sem` (`code`, `course_code`, `semester`),
  KEY `idx_classrooms_lecturer` (`lecturer_id`),
  CONSTRAINT `fk_classrooms_lecturer` FOREIGN KEY (`lecturer_id`)
    REFERENCES `lecturers` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- students : extra details for users with role = 'student'
-- ---------------------------------------------------------------------
CREATE TABLE `students` (
  `id`            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id`       INT UNSIGNED NOT NULL,
  `student_no`    VARCHAR(20)  NOT NULL,
  `programme`     VARCHAR(100) DEFAULT NULL,
  `classroom_id`  INT UNSIGNED DEFAULT NULL,
  `created`       DATETIME     NOT NULL,
  `modified`      DATETIME     NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_students_user` (`user_id`),
  UNIQUE KEY `uq_students_student_no` (`student_no`),
  KEY `idx_students_classroom` (`classroom_id`),
  CONSTRAINT `fk_students_user` FOREIGN KEY (`user_id`)
    REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_students_classroom` FOREIGN KEY (`classroom_id`)
    REFERENCES `classrooms` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- organisations : companies that register themselves to evaluate
--                 student videos (role = 'organisation').
--                 New registrations are 'pending' until admin approves.
-- ---------------------------------------------------------------------
CREATE TABLE `organisations` (
  `id`              INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id`         INT UNSIGNED NOT NULL,
  `company_name`    VARCHAR(150) NOT NULL,
  `registration_no` VARCHAR(30)  NOT NULL,              -- SSM number
  `industry`        VARCHAR(100) DEFAULT NULL,
  `address`         TEXT         DEFAULT NULL,
  `website`         VARCHAR(150) DEFAULT NULL,
  `approved_at`     DATETIME     DEFAULT NULL,
  `created`         DATETIME     NOT NULL,
  `modified`        DATETIME     NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_organisations_user` (`user_id`),
  UNIQUE KEY `uq_organisations_regno` (`registration_no`),
  CONSTRAINT `fk_organisations_user` FOREIGN KEY (`user_id`)
    REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- activity_logs : audit trail (login, logout, create, update, delete...)
--                 `user_name` keeps a copy so logs stay readable even
--                 after the user is deleted.
-- ---------------------------------------------------------------------
CREATE TABLE `activity_logs` (
  `id`           INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id`      INT UNSIGNED DEFAULT NULL,
  `user_name`    VARCHAR(150) DEFAULT NULL,
  `action`       VARCHAR(30)  NOT NULL,                 -- login, logout, create...
  `module`       VARCHAR(50)  DEFAULT NULL,             -- Users, Classrooms...
  `description`  VARCHAR(255) NOT NULL,
  `ip_address`   VARCHAR(45)  DEFAULT NULL,
  `user_agent`   VARCHAR(255) DEFAULT NULL,
  `created`      DATETIME     NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_logs_user` (`user_id`),
  KEY `idx_logs_action` (`action`),
  KEY `idx_logs_created` (`created`),
  CONSTRAINT `fk_logs_user` FOREIGN KEY (`user_id`)
    REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================================
--  SAMPLE DATA
--  Demo accounts (change these passwords before real use):
--    admin@vses.test        / Admin@123      (admin)
--    aisyah@vses.test       / Lecturer@123   (lecturer)
--    farid@vses.test        / Lecturer@123   (lecturer)
--    amir@vses.test         / Student@123    (student)
--    nurul@vses.test        / Student@123    (student)
--    daniel@vses.test       / Student@123    (student)
--    hr@techmaju.test       / Org@12345      (organisation, approved)
--    contact@kreatif.test   / Org@12345      (organisation, pending)
-- =====================================================================
INSERT INTO `users` (`id`,`name`,`email`,`password`,`role`,`status`,`phone`,`created`,`modified`) VALUES
(1,'System Administrator','admin@vses.test','$2y$10$kLjAAvdFM2OW49mqbc1XK.iHEAgBpORADGFae1jXjpBv2azoovdTy','admin','active','0123456789',NOW(),NOW()),
(2,'Dr. Aisyah Rahman','aisyah@vses.test','$2y$10$KaS0xq1H3QGvSrawHaIXBuRXjhtmRlSFY.aX725lDaY2n7wfdpn2G','lecturer','active','0131112222',NOW(),NOW()),
(3,'Encik Farid Hakim','farid@vses.test','$2y$10$KaS0xq1H3QGvSrawHaIXBuRXjhtmRlSFY.aX725lDaY2n7wfdpn2G','lecturer','active','0133334444',NOW(),NOW()),
(4,'Amir Hafiz','amir@vses.test','$2y$10$scidoQgvjPH5swfYrAqLyujjqJBUVDTk04LXt8e1iCozbVrS71Wx6','student','active','0145556666',NOW(),NOW()),
(5,'Nurul Izzah','nurul@vses.test','$2y$10$scidoQgvjPH5swfYrAqLyujjqJBUVDTk04LXt8e1iCozbVrS71Wx6','student','active','0147778888',NOW(),NOW()),
(6,'Daniel Wong','daniel@vses.test','$2y$10$scidoQgvjPH5swfYrAqLyujjqJBUVDTk04LXt8e1iCozbVrS71Wx6','student','active',NULL,NOW(),NOW()),
(7,'Siti Mariam (HR)','hr@techmaju.test','$2y$10$RyQfO7vAumC8CqxNldq5cOQiQd67qR2aBLinWYcHOeVPhe4SYlcLO','organisation','active','0388889999',NOW(),NOW()),
(8,'Hafiz Kamal','contact@kreatif.test','$2y$10$RyQfO7vAumC8CqxNldq5cOQiQd67qR2aBLinWYcHOeVPhe4SYlcLO','organisation','pending','0377776666',NOW(),NOW());

INSERT INTO `lecturers` (`id`,`user_id`,`staff_no`,`department`,`position`,`created`,`modified`) VALUES
(1,2,'STF1001','Faculty of Information Science','Senior Lecturer',NOW(),NOW()),
(2,3,'STF1002','Faculty of Information Science','Lecturer',NOW(),NOW());

INSERT INTO `classrooms` (`id`,`code`,`course_code`,`course_name`,`semester`,`lecturer_id`,`description`,`created`,`modified`) VALUES
(1,'CDIM2625A','IMS566','Advanced Web Design Development and Content Management','20264',1,'Group A - Tuesday & Thursday',NOW(),NOW()),
(2,'CDIM2625B','IMS566','Advanced Web Design Development and Content Management','20264',2,'Group B - Monday & Wednesday',NOW(),NOW());

INSERT INTO `students` (`id`,`user_id`,`student_no`,`programme`,`classroom_id`,`created`,`modified`) VALUES
(1,4,'2024123456','CDIM262 - Information Content Management',1,NOW(),NOW()),
(2,5,'2024123457','CDIM262 - Information Content Management',1,NOW(),NOW()),
(3,6,'2024123458','CDIM262 - Information Content Management',2,NOW(),NOW());

INSERT INTO `organisations` (`id`,`user_id`,`company_name`,`registration_no`,`industry`,`address`,`website`,`approved_at`,`created`,`modified`) VALUES
(1,7,'TechMaju Sdn. Bhd.','202301012345','Software Development','Level 5, Menara Maju, Kuching, Sarawak','https://techmaju.example.com',NOW(),NOW(),NOW()),
(2,8,'Kreatif Media Enterprise','202401054321','Digital Media','No. 12, Jalan Kreatif, Shah Alam, Selangor',NULL,NULL,NOW(),NOW());

INSERT INTO `activity_logs` (`user_id`,`user_name`,`action`,`module`,`description`,`ip_address`,`created`) VALUES
(1,'System Administrator','create','Users','Database seeded with sample data','127.0.0.1',NOW());
