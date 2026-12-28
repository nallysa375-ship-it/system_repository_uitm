-- OPTIONAL, for testing only: sample submissions (there is no student upload page on main yet).
USE `vses_db`;
INSERT INTO `videos` (`classroom_id`,`student_id`,`title`,`description`,`video_path`,`status`,`submitted_at`,`created`,`modified`) VALUES
(1,1,'Online Lab Booking System','Sample submission','https://example.com/demo-video-1','submitted',NOW(),NOW(),NOW()),
(1,2,'College e-Complaint System','Sample submission','https://example.com/demo-video-2','submitted',NOW(),NOW(),NOW());
