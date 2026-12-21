-- Import selepas vses_db.sql
CREATE TABLE projects (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_id INT NOT NULL,
  classroom_id INT NOT NULL,
  title VARCHAR(150) NOT NULL,
  description TEXT,
  video_url VARCHAR(255),
  github_url VARCHAR(255),
  publish_consent TINYINT(1) NOT NULL DEFAULT 0,
  status ENUM('draft','submitted','under_review','needs_changes','resubmitted','approved') NOT NULL DEFAULT 'draft',
  created DATETIME, modified DATETIME
);
CREATE TABLE project_members (
  id INT AUTO_INCREMENT PRIMARY KEY, project_id INT NOT NULL, student_id INT NOT NULL,
  UNIQUE (project_id, student_id)
);
CREATE TABLE project_files (
  id INT AUTO_INCREMENT PRIMARY KEY, project_id INT NOT NULL,
  kind ENUM('file','screenshot') NOT NULL,
  original_name VARCHAR(255) NOT NULL, stored_name VARCHAR(100) NOT NULL, created DATETIME
);
CREATE TABLE status_history (
  id INT AUTO_INCREMENT PRIMARY KEY, project_id INT NOT NULL, user_id INT NOT NULL,
  status VARCHAR(20) NOT NULL, comment TEXT, created DATETIME
);
CREATE TABLE change_requests (
  id INT AUTO_INCREMENT PRIMARY KEY, project_id INT NOT NULL, reason TEXT NOT NULL,
  status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  created DATETIME, modified DATETIME
);
