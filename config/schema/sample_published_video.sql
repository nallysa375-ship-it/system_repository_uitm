-- TEST DATA ONLY - so you can see the Browse Projects page before the
-- Student upload module is finished. Run this ONCE, after modul3.sql.
-- Delete these rows again with:  DELETE FROM videos WHERE title LIKE '[DEMO]%';
USE `vses_db`;

INSERT INTO `videos`
  (`classroom_id`,`student_id`,`title`,`description`,`video_path`,`thumbnail_path`,`status`,`is_published`,`submitted_at`,`locked_at`,`locked_by`,`created`,`modified`)
VALUES
(1,1,'[DEMO] Smart Campus Navigation App','Interactive campus map with room search and indoor directions for new students.','https://www.youtube.com/watch?v=YE7VzlLtp-4',NULL,'approved',1,'2026-12-10 10:00:00','2026-12-12 09:00:00',2,NOW(),NOW()),
(1,2,'[DEMO] Local Food Ordering Website','A simple website where small food stalls list their menu and take orders.','https://example.com/demo/food-ordering',NULL,'approved',1,'2026-12-08 14:30:00','2026-12-11 09:00:00',2,NOW(),NOW()),
(2,3,'[DEMO] Library Seat Booking System','Students book study seats and see live availability on a floor plan.','https://example.com/demo/library-booking',NULL,'approved',1,'2026-11-28 16:45:00','2026-12-01 09:00:00',3,NOW(),NOW()),
(2,3,'[DEMO] Online Charity Portal','Donation portal with campaign pages and a progress tracker.','https://example.com/demo/charity-portal',NULL,'approved',1,'2025-11-20 11:15:00','2025-11-25 09:00:00',3,NOW(),NOW()),
(1,1,'[DEMO] Event Registration Platform','Create events, register participants and export attendance lists.','https://example.com/demo/event-registration',NULL,'approved',1,'2025-10-05 09:20:00','2025-10-10 09:00:00',2,NOW(),NOW()),
(1,2,'[DEMO] Hidden - approved but NOT published','Organisations must NOT see this one (is_published = 0).','https://example.com/demo/hidden-1',NULL,'approved',0,'2026-12-09 09:00:00','2026-12-12 09:00:00',2,NOW(),NOW()),
(1,2,'[DEMO] Hidden - still under review','Organisations must NOT see this one (not approved yet).','https://example.com/demo/hidden-2',NULL,'under_review',0,'2026-12-15 09:00:00',NULL,NULL,NOW(),NOW());
