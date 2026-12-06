-- database.sql - one shared SQL file for the whole project (Project Part 2).
-- Import it once in phpMyAdmin (or: mysql -u root < database.sql) to set up the database.
-- Each member adds their own table below, using CREATE TABLE IF NOT EXISTS so the file can be re-run safely.

-- The about table has Vietnamese names, so read this file as UTF-8 whatever client imports it.
SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS secondvolt CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE secondvolt;

-- ---------------------------------------------------------------
-- jobs   (job listings shown on jobs.php)
-- eoi    (Expression of Interest, filled by process_eoi.php)
-- users  (manager logins for manage.php, hashed passwords)
-- about  (member contributions shown on about.php)
-- ---------------------------------------------------------------

-- ---------------------------------------------------------------
-- jobs: one row per position on jobs.php (Ngo Manh Cuong, 105710919).
-- Each job field has its own column. The three list columns hold one item
-- per line; jobs.php turns each line into an <li>.
-- ---------------------------------------------------------------
CREATE TABLE IF NOT EXISTS jobs (
  job_id           INT          NOT NULL AUTO_INCREMENT PRIMARY KEY,
  job_ref          CHAR(5)      NOT NULL UNIQUE,   -- five-character reference, matches the apply form
  title            VARCHAR(80)  NOT NULL,
  summary          VARCHAR(255) NOT NULL,
  salary           VARCHAR(100) NOT NULL,
  reports_to       VARCHAR(80)  NOT NULL,
  location         VARCHAR(80)  NOT NULL,
  work_type        VARCHAR(60)  NOT NULL,
  responsibilities TEXT         NOT NULL,          -- one item per line
  essential        TEXT         NOT NULL,          -- one item per line
  preferable       TEXT         NOT NULL           -- one item per line
);

-- Re-running the file keeps existing rows (job_ref is UNIQUE) instead of failing.
INSERT INTO jobs (job_ref, title, summary, salary, reports_to, location, work_type, responsibilities, essential, preferable) VALUES
(
  'SV101',
  'Front-end Developer',
  'Build fast, accessible product and trade-in pages for our online store.',
  'AUD $90,000 - $105,000 a year, plus super',
  'Head of Digital Retail',
  'Melbourne CBD, hybrid',
  'Full-time, permanent',
  'Build product listing, product detail and checkout pages with semantic HTML and responsive CSS.
Keep every page accessible to WCAG 2.1 AA.
Improve page speed on phones, where most of our customers shop.
Review code with the team through GitHub pull requests.',
  '3+ years building websites with HTML and CSS.
Comfortable using Git in a team.
Experience testing pages with a keyboard and a screen reader.',
  'Experience on an e-commerce website.
Interest in reuse and reducing e-waste.'
),
(
  'SV205',
  'UX Designer',
  'Make shopping, checkout and trade-ins easy for every customer.',
  'AUD $95,000 - $110,000 a year, plus super',
  'Director of Customer Experience',
  'Melbourne CBD, hybrid',
  'Full-time, permanent',
  'Run user tests and accessibility checks with real customers.
Design wireframes and prototypes for new features, such as the trade-in quote.
Write clear product grading labels so buyers know a device''s condition.
Share findings with developers and the product team.',
  '2+ years of UX design experience.
A portfolio that shows your design process.
Working knowledge of WCAG 2.1.',
  'Experience designing for screen reader users.
Experience with an online store or marketplace.'
)
ON DUPLICATE KEY UPDATE job_ref = jobs.job_ref;

CREATE TABLE IF NOT EXISTS eoi (
  EOInumber INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  job_reference VARCHAR(5) NOT NULL,
  first_name VARCHAR(20) NOT NULL,
  last_name VARCHAR(20) NOT NULL,
  date_of_birth DATE NOT NULL,
  gender VARCHAR(20) NOT NULL,
  street_address VARCHAR(40) NOT NULL,
  suburb VARCHAR(40) NOT NULL,
  state VARCHAR(3) NOT NULL,
  postcode CHAR(4) NOT NULL,
  email VARCHAR(254) NOT NULL,
  phone VARCHAR(12) NOT NULL,
  skill_experience TINYINT(1) NOT NULL DEFAULT 0,
  skill_tools_portfolio TINYINT(1) NOT NULL DEFAULT 0,
  skill_accessibility TINYINT(1) NOT NULL DEFAULT 0,
  other_skills TEXT,
  status ENUM('New', 'Current', 'Final') NOT NULL DEFAULT 'New'
);

-- ---------------------------------------------------------------
-- users: manager accounts for login.php / manage.php.
-- Passwords are stored as bcrypt hashes made with PHP password_hash(),
-- never as plain text. login.php checks them with password_verify().
-- ---------------------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
  user_id       INT          NOT NULL AUTO_INCREMENT PRIMARY KEY,
  username      VARCHAR(50)  NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL
);

-- Account for the marker: username admin, password admin.
-- INSERT IGNORE skips it if the username already exists, so the file can be re-run safely.
INSERT IGNORE INTO users (username, password_hash) VALUES
('admin', '$2y$10$.jCJYQxRGJxNTKF267hC/ew/xbOmG8FSdi07X53ZB5QgfJzxxXW1G');

-- ---------------------------------------------------------------
-- about: one row per group member, shown on about.php.
-- part1_work and part2_work hold what the member completed in
-- Project Part 1 and Part 2, one item per line; about.php turns each
-- line into an <li>. The fun facts table on about.php also comes from here.
-- ---------------------------------------------------------------
CREATE TABLE IF NOT EXISTS about (
  member_id     INT          NOT NULL AUTO_INCREMENT PRIMARY KEY,
  student_id    CHAR(9)      NOT NULL UNIQUE,
  full_name     VARCHAR(60)  NOT NULL,
  display_order TINYINT      NOT NULL DEFAULT 0,
  part1_work    TEXT         NOT NULL,          -- one item per line
  part2_work    TEXT         NOT NULL,          -- one item per line
  quote_vi      VARCHAR(255) NOT NULL,          -- favourite saying in Vietnamese
  quote_en      VARCHAR(255) NOT NULL,          -- its English translation
  dream_job     VARCHAR(60)  NOT NULL,
  coding_snack  VARCHAR(60)  NOT NULL,
  hometown      VARCHAR(60)  NOT NULL
);

-- Re-running the file refreshes each member's row (student_id is UNIQUE),
-- so updated contributions replace the old text instead of adding duplicates.
INSERT INTO about (student_id, full_name, display_order, part1_work, part2_work, quote_vi, quote_en, dream_job, coding_snack, hometown) VALUES
('106392431', 'Trinh Thanh Chuong', 1,
'Home page (index.html): hero, product lists, laptop section and grade table
Shared styles.css base and responsive layout
Main navigation, skip link and footer on every page
GitHub repository and team README',
'Converted every page to PHP with header.inc, nav.inc and footer.inc
settings.php and the shared database.sql file
run.bat to start MySQL and PHP locally
README with setup steps and coding rules; merged branches into main',
'Có công mài sắt, có ngày nên kim.',
'With enough perseverance, an iron bar can be ground into a needle.',
'Sports Analyst', 'Soft Drinks', 'Hanoi'),
('106393324', 'Nguyen Tuan Minh', 2,
'About page (about.html) with group photo and fun facts table
About section of styles.css
Fixed the links between pages',
'users table with hashed passwords and the admin account
login.php and logout.php with session handling
manage.php: list, filter, sort, change status and delete applications',
'Không có gì quý hơn độc lập, tự do.',
'Nothing is more precious than independence and freedom.',
'Game Developer', 'Chips', 'Bac Ninh'),
('105710919', 'Ngô Mạnh Cường', 3,
'Jobs page (jobs.html) with two position descriptions
Jobs section of styles.css
Project manager: Jira board, epics and sprints',
'jobs table and its data
jobs.php loaded from the database, with a search bar
Project manager: Part 2 Jira sprints and Week 12 presentation slides',
'Thất bại là mẹ thành công.',
'Failure is the mother of success.',
'Web Developer', 'Pizza', 'Quang Ninh'),
('106394068', 'Chu Lê Gia Khánh', 4,
'Apply page (apply.html) with the application form
Apply section of styles.css',
'eoi table matching the application form
process_eoi.php: server-side validation and saving applications
Application form posting to process_eoi.php
Integration and security tests (tests folder)',
'Đi một ngày đàng, học một sàng khôn.',
'Travel a day’s journey, and gain a basketful of wisdom.',
'Data Scientist', 'Coffee', 'Thanh Hoa')
ON DUPLICATE KEY UPDATE
  full_name     = VALUES(full_name),
  display_order = VALUES(display_order),
  part1_work    = VALUES(part1_work),
  part2_work    = VALUES(part2_work),
  quote_vi      = VALUES(quote_vi),
  quote_en      = VALUES(quote_en),
  dream_job     = VALUES(dream_job),
  coding_snack  = VALUES(coding_snack),
  hometown      = VALUES(hometown);
