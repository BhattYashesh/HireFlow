-- Employer Employee Portal database schema
-- Database: student | Configure your local MySQL username/password in config.php
CREATE DATABASE IF NOT EXISTS `student` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `student`;

SET FOREIGN_KEY_CHECKS = 0;







SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE IF NOT EXISTS employer_profiles (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  company_name VARCHAR(180) DEFAULT NULL,
  name VARCHAR(150) NOT NULL,
  email VARCHAR(190) DEFAULT NULL UNIQUE,
  phone VARCHAR(30) DEFAULT NULL,
  profile_image VARCHAR(255) DEFAULT NULL,
  age TINYINT UNSIGNED DEFAULT NULL,
  location VARCHAR(180) DEFAULT NULL,
  nationality VARCHAR(100) DEFAULT NULL,
  industry VARCHAR(120) DEFAULT NULL,
  designation VARCHAR(120) DEFAULT NULL,
  address TEXT DEFAULT NULL,
  onboarding_details JSON DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS employee_profiles (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(150) NOT NULL,
  email VARCHAR(190) DEFAULT NULL UNIQUE,
  phone VARCHAR(30) DEFAULT NULL,
  profile_image VARCHAR(255) DEFAULT NULL,
  age TINYINT UNSIGNED DEFAULT NULL,
  gender VARCHAR(40) DEFAULT NULL,
  location VARCHAR(180) DEFAULT NULL,
  nationality VARCHAR(100) DEFAULT NULL,
  industry VARCHAR(120) DEFAULT NULL,
  experience_years DECIMAL(4,1) NOT NULL DEFAULT 0.0,
  expected_salary_lpa DECIMAL(8,2) DEFAULT NULL,
  current_salary_lpa DECIMAL(8,2) DEFAULT NULL,
  job_title VARCHAR(150) DEFAULT NULL,
  employment_type_preference VARCHAR(80) DEFAULT NULL,
  job_type_preference VARCHAR(80) DEFAULT NULL,
  workplace_type_preference VARCHAR(80) DEFAULT NULL,
  skills TEXT DEFAULT NULL,
  education TEXT DEFAULT NULL,
  bio TEXT DEFAULT NULL,
  onboarding_details JSON DEFAULT NULL,
  profile_status ENUM('active','inactive') NOT NULL DEFAULT 'active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  KEY idx_employee_industry (industry), KEY idx_employee_location (location), KEY idx_employee_status (profile_status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS employee_decisions (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  employer_id INT UNSIGNED NOT NULL,
  employee_id INT UNSIGNED NOT NULL,
  decision ENUM('right','left') NOT NULL,
  decided_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_employer_employee_decision (employer_id,employee_id),
  CONSTRAINT fk_decision_employer FOREIGN KEY (employer_id) REFERENCES employer_profiles(id) ON DELETE CASCADE,
  CONSTRAINT fk_decision_employee FOREIGN KEY (employee_id) REFERENCES employee_profiles(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS jobs (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  employer_id INT UNSIGNED NOT NULL,
  job_title VARCHAR(180) NOT NULL,
  company_name VARCHAR(180) NOT NULL,
  employment_type ENUM('Full-time','Part-time','Contract','Internship','Temporary','Freelance','Other') NOT NULL DEFAULT 'Full-time',
  experience_required VARCHAR(100) NOT NULL,
  expected_salary_min_lpa DECIMAL(8,2) DEFAULT NULL,
  expected_salary_max_lpa DECIMAL(8,2) DEFAULT NULL,
  salary_currency CHAR(3) NOT NULL DEFAULT 'INR',
  job_location VARCHAR(255) NOT NULL,
  location_latitude DECIMAL(10,7) DEFAULT NULL,
  location_longitude DECIMAL(10,7) DEFAULT NULL,
  job_type ENUM('Permanent','Contract','Temporary','Internship','Freelance','Other') NOT NULL DEFAULT 'Permanent',
  workplace_type ENUM('On-site','Remote','Hybrid') NOT NULL DEFAULT 'On-site',
  job_description TEXT DEFAULT NULL,
  requirements TEXT DEFAULT NULL,
  status ENUM('draft','published','paused','closed') NOT NULL DEFAULT 'published',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  KEY idx_jobs_employer (employer_id), KEY idx_jobs_location (job_location), KEY idx_jobs_status_created (status,created_at),
  CONSTRAINT fk_jobs_employer FOREIGN KEY (employer_id) REFERENCES employer_profiles(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS job_applications (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  job_id INT UNSIGNED NOT NULL,
  employee_id INT UNSIGNED NOT NULL,
  status ENUM('received','reviewing','shortlisted','rejected','hired','withdrawn') NOT NULL DEFAULT 'received',
  applied_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_job_employee_application (job_id,employee_id),
  CONSTRAINT fk_applications_job FOREIGN KEY (job_id) REFERENCES jobs(id) ON DELETE CASCADE,
  CONSTRAINT fk_applications_employee FOREIGN KEY (employee_id) REFERENCES employee_profiles(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS interviews (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  employer_id INT UNSIGNED NOT NULL,
  employee_id INT UNSIGNED DEFAULT NULL,
  job_id INT UNSIGNED DEFAULT NULL,
  meeting_id VARCHAR(180) NOT NULL,
  meeting_link VARCHAR(500) NOT NULL,
  scheduled_at DATETIME NOT NULL,
  duration_minutes SMALLINT UNSIGNED NOT NULL DEFAULT 30,
  status ENUM('scheduled','completed','cancelled','rescheduled') NOT NULL DEFAULT 'scheduled',
  notes TEXT DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  KEY idx_interviews_employer_time (employer_id,scheduled_at),
  CONSTRAINT fk_interviews_employer FOREIGN KEY (employer_id) REFERENCES employer_profiles(id) ON DELETE CASCADE,
  CONSTRAINT fk_interviews_employee FOREIGN KEY (employee_id) REFERENCES employee_profiles(id) ON DELETE SET NULL,
  CONSTRAINT fk_interviews_job FOREIGN KEY (job_id) REFERENCES jobs(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS notifications (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  employer_id INT UNSIGNED NOT NULL,
  title VARCHAR(180) NOT NULL,
  message TEXT NOT NULL,
  notification_type VARCHAR(80) DEFAULT 'general',
  related_job_id INT UNSIGNED DEFAULT NULL,
  related_interview_id BIGINT UNSIGNED DEFAULT NULL,
  is_read TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  KEY idx_notifications_employer_read (employer_id,is_read,created_at),
  CONSTRAINT fk_notifications_employer FOREIGN KEY (employer_id) REFERENCES employer_profiles(id) ON DELETE CASCADE,
  CONSTRAINT fk_notifications_job FOREIGN KEY (related_job_id) REFERENCES jobs(id) ON DELETE SET NULL,
  CONSTRAINT fk_notifications_interview FOREIGN KEY (related_interview_id) REFERENCES interviews(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- Employee-side additions. Safe to run repeatedly; existing employer and employee records remain intact.
DELIMITER $$
DROP PROCEDURE IF EXISTS hf_add_employee_account_columns$$
CREATE PROCEDURE hf_add_employee_account_columns()
BEGIN
  IF NOT EXISTS (SELECT 1 FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='employee_profiles' AND COLUMN_NAME='username') THEN
    ALTER TABLE employee_profiles ADD COLUMN username VARCHAR(100) NULL UNIQUE AFTER full_name;
  END IF;
  IF NOT EXISTS (SELECT 1 FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='employee_profiles' AND COLUMN_NAME='password_hash') THEN
    ALTER TABLE employee_profiles ADD COLUMN password_hash VARCHAR(255) NULL AFTER username;
  END IF;
END$$
CALL hf_add_employee_account_columns()$$
DROP PROCEDURE hf_add_employee_account_columns$$
DELIMITER ;

CREATE TABLE IF NOT EXISTS company_decisions (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 employee_id INT UNSIGNED NOT NULL,
 employer_id INT UNSIGNED NOT NULL,
 decision ENUM('right','left') NOT NULL,
 decided_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 UNIQUE KEY uq_employee_company_decision(employee_id,employer_id),
 CONSTRAINT fk_company_decision_employee FOREIGN KEY(employee_id) REFERENCES employee_profiles(id) ON DELETE CASCADE,
 CONSTRAINT fk_company_decision_employer FOREIGN KEY(employer_id) REFERENCES employer_profiles(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS employee_notifications (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 employee_id INT UNSIGNED NOT NULL,
 title VARCHAR(180) NOT NULL,
 message TEXT NOT NULL,
 notification_type VARCHAR(80) DEFAULT 'general',
 related_job_id INT UNSIGNED DEFAULT NULL,
 is_read TINYINT(1) NOT NULL DEFAULT 0,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 KEY idx_employee_notifications(employee_id,is_read,created_at),
 CONSTRAINT fk_employee_notification_employee FOREIGN KEY(employee_id) REFERENCES employee_profiles(id) ON DELETE CASCADE,
 CONSTRAINT fk_employee_notification_job FOREIGN KEY(related_job_id) REFERENCES jobs(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
