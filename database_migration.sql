-- ========================================================
-- SANKALP VISUAL STUDIO - DATABASE MIGRATION SCRIPT (V2)
-- Upgrades sankalp_visual_studio database with Full Stack Modules
-- Adds: Employees, Projects, Tasks, Task Updates, Review Approvals
-- Preserves all existing tables and data!
-- ========================================================

USE `sankalp_visual_studio`;

-- --------------------------------------------------------
-- 1. Upgrade `testimonials` table with status column
-- --------------------------------------------------------
SET @dbname = DATABASE();
SET @tablename = "testimonials";
SET @columnname = "status";
SET @preparedStatement = (SELECT IF(
  (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
    WHERE
      (table_name = @tablename)
      AND (table_schema = @dbname)
      AND (column_name = @columnname)
  ) > 0,
  "SELECT 1",
  "ALTER TABLE `testimonials` ADD COLUMN `status` ENUM('Pending','Approved','Rejected') NOT NULL DEFAULT 'Approved' AFTER `review`;"
));
PREPARE alterIfNotExists FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;

-- Ensure all existing testimonials are marked Approved
UPDATE `testimonials` SET `status` = 'Approved' WHERE `status` IS NULL OR `status` = '';

-- Add admin_notes column if missing
SET @columnname2 = "admin_notes";
SET @preparedStatement2 = (SELECT IF(
  (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
    WHERE
      (table_name = @tablename)
      AND (table_schema = @dbname)
      AND (column_name = @columnname2)
  ) > 0,
  "SELECT 1",
  "ALTER TABLE `testimonials` ADD COLUMN `admin_notes` TEXT NULL AFTER `status`;"
));
PREPARE alterIfNotExists2 FROM @preparedStatement2;
EXECUTE alterIfNotExists2;
DEALLOCATE PREPARE alterIfNotExists2;

-- --------------------------------------------------------
-- 2. Create `employees` Table
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `employees` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `employee_code` varchar(20) NOT NULL UNIQUE,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL UNIQUE,
  `password` varchar(255) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `designation` varchar(100) NOT NULL DEFAULT 'Video Editor',
  `skills` varchar(255) DEFAULT 'Adobe Premiere Pro, DaVinci Resolve, After Effects',
  `status` enum('Active','Inactive') NOT NULL DEFAULT 'Active',
  `avatar` varchar(255) DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed Default Employees (passwords: editor123, motion123, sound123)
INSERT INTO `employees` (`id`, `employee_code`, `name`, `email`, `password`, `phone`, `designation`, `skills`, `status`, `bio`) VALUES
(1, 'SVS-EMP-01', 'Rahul Verma', 'rahul@sankalpvisuals.com', '$2y$12$lurqyytSERJypsPyxmeym.jCx9oLu9BjGwXCeNFrCLJpuGOv3w5S6', '09825123456', 'Senior Reel & Shorts Editor', 'Premiere Pro, DaVinci Resolve, Viral Hook Pacing, Kinetic Captions', 'Active', 'Lead video editor with 5+ years experience editing viral content for Surat diamond, textile and tech brands.'),
(2, 'SVS-EMP-02', 'Neha Sharma', 'neha@sankalpvisuals.com', '$2y$12$ePIqtUqRomKldrIdAuawuezA./HeOKvDLZHC3cdYkDUgu7RYVoEhO', '09825234567', 'DaVinci Colorist & Motion Designer', 'DaVinci ACES Color Grading, After Effects 3D, Blender VFX', 'Active', 'Specialist in cinematic Hollywood color grading and 3D product stings for commercials and brand films.'),
(3, 'SVS-EMP-03', 'Vikram Patel', 'vikram@sankalpvisuals.com', '$2y$12$QrvywdlKJqf6I2FLP0DfMu4knQijCCr6g5Mbi3.lnpiaDx/oOVh4C', '09825345678', 'Podcast & YouTube Video Editor', 'Adobe Audition, Multi-cam Switching, Spectral Audio Repair, Premiere Pro', 'Active', 'Long-form video post-production expert dedicated to podcasts, interviews, and retention-engineered YouTube masterclasses.')
ON DUPLICATE KEY UPDATE `name`=VALUES(`name`), `designation`=VALUES(`designation`);

-- --------------------------------------------------------
-- 3. Create `projects` Table
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `projects` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `project_code` varchar(30) NOT NULL UNIQUE,
  `title` varchar(150) NOT NULL,
  `client_name` varchar(100) NOT NULL,
  `client_email` varchar(100) DEFAULT NULL,
  `client_phone` varchar(30) DEFAULT NULL,
  `service_type` varchar(100) NOT NULL DEFAULT 'Reel Editing',
  `description` text DEFAULT NULL,
  `budget` varchar(50) DEFAULT NULL,
  `assigned_employee_id` int(11) DEFAULT NULL,
  `status` enum('Pending','In Progress','In Review','Completed','On Hold') NOT NULL DEFAULT 'In Progress',
  `progress_percent` int(3) NOT NULL DEFAULT 0,
  `start_date` date DEFAULT NULL,
  `deadline` date DEFAULT NULL,
  `drive_link` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_assigned_employee` (`assigned_employee_id`),
  CONSTRAINT `fk_projects_employee` FOREIGN KEY (`assigned_employee_id`) REFERENCES `employees` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed Sample Client Projects
INSERT INTO `projects` (`id`, `project_code`, `title`, `client_name`, `client_email`, `client_phone`, `service_type`, `description`, `budget`, `assigned_employee_id`, `status`, `progress_percent`, `start_date`, `deadline`, `drive_link`) VALUES
(1, 'PRJ-2026-001', 'Surat Diamond Craft 15 Reels Campaign', 'Surat Diamond Craft', 'contact@suratdiamond.com', '09274253388', 'Reel Editing Services in Surat', '15 Luxury Solitaire jewelry reels with cinematic macro color grade and kinetic typography.', '₹24,999', 1, 'In Progress', 65, CURDATE() - INTERVAL 5 DAY, CURDATE() + INTERVAL 5 DAY, 'https://drive.google.com/drive/folders/sample-footage-01'),
(2, 'PRJ-2026-002', 'Mota Varachha Cafe 3 High-ROAS AI Ads', 'Varachha Cafe & Roastery', 'hello@varachhacafe.in', '09876543210', 'AI Ads & Direct Response Creatives', 'Direct response short video ads targeting local Surat weekend visitors with AI voiceover and animated hooks.', '₹12,499', 2, 'In Review', 90, CURDATE() - INTERVAL 3 DAY, CURDATE() + INTERVAL 2 DAY, 'https://drive.google.com/drive/folders/sample-footage-02'),
(3, 'PRJ-2026-003', 'Gujarat Tech Talks Ep.12 Podcast Post-Production', 'Gujarat Tech Talks', 'rahul@techtalks.gujarat', '09123456789', 'Professional Video Editing (4K)', 'Multi-cam 4K podcast switching, spectral audio clean, sound design, and YouTube retention chapter cuts.', '₹19,999', 3, 'In Progress', 40, CURDATE() - INTERVAL 2 DAY, CURDATE() + INTERVAL 7 DAY, 'https://drive.google.com/drive/folders/sample-footage-03')
ON DUPLICATE KEY UPDATE `title`=VALUES(`title`);

-- --------------------------------------------------------
-- 4. Create `tasks` Table
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `tasks` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `project_id` int(11) NOT NULL,
  `employee_id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `priority` enum('Low','Medium','High','Urgent') NOT NULL DEFAULT 'Medium',
  `status` enum('Pending','In Progress','In Review','Completed') NOT NULL DEFAULT 'Pending',
  `deadline` datetime DEFAULT NULL,
  `completed_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_task_project` (`project_id`),
  KEY `idx_task_employee` (`employee_id`),
  CONSTRAINT `fk_tasks_project` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_tasks_employee` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed Sample Tasks
INSERT INTO `tasks` (`id`, `project_id`, `employee_id`, `title`, `description`, `priority`, `status`, `deadline`) VALUES
(1, 1, 1, 'Cut & Sync First 5 Diamond Solitaire Reels', 'Assemble raw cinema clips, apply speed ramps, kinetic subtitle styles and audio sync to trending audio.', 'High', 'Completed', NOW() - INTERVAL 1 DAY),
(2, 1, 1, 'Hook Pacing & SFX for Diamond Reels 6-10', 'Refine first 3-second hook variations, add sparkle whooshes and bass drops.', 'Urgent', 'In Progress', NOW() + INTERVAL 2 DAY),
(3, 2, 2, 'DaVinci Resolve Grade for Varachha Cafe Ad 1', 'Color grade food and ambient café shots with warm cinematic saturation.', 'High', 'In Review', NOW() + INTERVAL 1 DAY),
(4, 2, 2, 'Render 3 Split-Test Variations for Meta Ads', 'Produce 9:16 vertical exports with different caption text hooks.', 'Medium', 'Pending', NOW() + INTERVAL 3 DAY),
(5, 3, 3, 'Multi-Camera Alignment & Audio Noise Reduction', 'Sync Sony FX3 and FX30 angles with Rode wireless audio; apply iZotope RX voice de-reverb.', 'Medium', 'In Progress', NOW() + INTERVAL 4 DAY)
ON DUPLICATE KEY UPDATE `title`=VALUES(`title`);

-- --------------------------------------------------------
-- 5. Create `task_updates` Table (Employee Work Submissions)
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `task_updates` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `task_id` int(11) NOT NULL,
  `employee_id` int(11) NOT NULL,
  `update_type` enum('Status Change','Work Submission','Progress Note') NOT NULL DEFAULT 'Work Submission',
  `notes` text NOT NULL,
  `submission_link` varchar(255) DEFAULT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `status_to` enum('Pending','In Progress','In Review','Completed') DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_update_task` (`task_id`),
  KEY `idx_update_employee` (`employee_id`),
  CONSTRAINT `fk_updates_task` FOREIGN KEY (`task_id`) REFERENCES `tasks` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_updates_employee` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed Sample Task Submissions
INSERT INTO `task_updates` (`id`, `task_id`, `employee_id`, `update_type`, `notes`, `submission_link`, `status_to`, `created_at`) VALUES
(1, 1, 1, 'Work Submission', 'Exported first 5 Diamond reels in 4K 60fps with kinetic typography and audio mastering.', 'https://drive.google.com/drive/folders/sample-submission-01', 'Completed', NOW() - INTERVAL 1 DAY),
(2, 3, 2, 'Work Submission', 'Initial DaVinci Resolve color pass complete. Ready for client review.', 'https://frame.io/preview/sample-preview-02', 'In Review', NOW() - INTERVAL 4 HOUR)
ON DUPLICATE KEY UPDATE `id`=`id`;

-- --------------------------------------------------------
-- 6. Create `review_approvals` Table
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `review_approvals` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `testimonial_id` int(11) NOT NULL,
  `action` enum('Approved','Rejected') NOT NULL,
  `admin_id` int(11) NOT NULL DEFAULT 1,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_review_testimonial` (`testimonial_id`),
  CONSTRAINT `fk_approvals_testimonial` FOREIGN KEY (`testimonial_id`) REFERENCES `testimonials` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Sample Approval Entry
INSERT INTO `review_approvals` (`id`, `testimonial_id`, `action`, `admin_id`, `notes`) VALUES
(1, 1, 'Approved', 1, 'Verified Google Business review from Surat Diamond Craft.')
ON DUPLICATE KEY UPDATE `id`=`id`;
