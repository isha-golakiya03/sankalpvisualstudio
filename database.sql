-- ========================================================
-- SANKALP VISUAL STUDIO - COMPLETE MYSQL DATABASE DUMP (V2)
-- Full Stack PHP Website Schema for XAMPP & phpMyAdmin
-- Database Name: sankalp_visual_studio
-- ========================================================

CREATE DATABASE IF NOT EXISTS `sankalp_visual_studio` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `sankalp_visual_studio`;

-- --------------------------------------------------------
-- 1. Table structure for table `admin_users`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `admin_users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL UNIQUE,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Default Admin Account:
-- Username: admin
-- Password: admin123
INSERT INTO `admin_users` (`id`, `username`, `password`, `full_name`, `email`) VALUES
(1, 'admin', '$2y$12$0AUdOCc696jsNj70JGf3OueZwDrX6klrGfQ1CDE/ajQaD.ULQvFHq', 'Sankalp Admin', 'admin@sankalpvisuals.com')
ON DUPLICATE KEY UPDATE `full_name`=VALUES(`full_name`);

-- --------------------------------------------------------
-- 2. Table structure for table `employees`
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
-- 3. Table structure for table `projects`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `projects` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `project_code` varchar(30) NOT NULL UNIQUE,
  `title` varchar(150) NOT NULL,
  `client_name` varchar(100) NOT NULL,
  `client_email` varchar(100) DEFAULT NULL,
  `client_phone` varchar(30) DEFAULT NULL,
  `service_type` varchar(100) NOT NULL DEFAULT 'Reel Editing Services in Surat',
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

INSERT INTO `projects` (`id`, `project_code`, `title`, `client_name`, `client_email`, `client_phone`, `service_type`, `description`, `budget`, `assigned_employee_id`, `status`, `progress_percent`, `start_date`, `deadline`, `drive_link`) VALUES
(1, 'PRJ-2026-001', 'Surat Diamond Craft 15 Reels Campaign', 'Surat Diamond Craft', 'contact@suratdiamond.com', '09274253388', 'Reel Editing Services in Surat', '15 Luxury Solitaire jewelry reels with cinematic macro color grade and kinetic typography.', '₹24,999', 1, 'In Progress', 65, CURDATE() - INTERVAL 5 DAY, CURDATE() + INTERVAL 5 DAY, 'https://drive.google.com/drive/folders/sample-footage-01'),
(2, 'PRJ-2026-002', 'Mota Varachha Cafe 3 High-ROAS AI Ads', 'Varachha Cafe & Roastery', 'hello@varachhacafe.in', '09876543210', 'AI Ads & Direct Response Creatives', 'Direct response short video ads targeting local Surat weekend visitors with AI voiceover and animated hooks.', '₹12,499', 2, 'In Review', 90, CURDATE() - INTERVAL 3 DAY, CURDATE() + INTERVAL 2 DAY, 'https://drive.google.com/drive/folders/sample-footage-02'),
(3, 'PRJ-2026-003', 'Gujarat Tech Talks Ep.12 Podcast Post-Production', 'Gujarat Tech Talks', 'rahul@techtalks.gujarat', '09123456789', 'Professional Video Editing (4K)', 'Multi-cam 4K podcast switching, spectral audio clean, sound design, and YouTube retention chapter cuts.', '₹19,999', 3, 'In Progress', 40, CURDATE() - INTERVAL 2 DAY, CURDATE() + INTERVAL 7 DAY, 'https://drive.google.com/drive/folders/sample-footage-03')
ON DUPLICATE KEY UPDATE `title`=VALUES(`title`);

-- --------------------------------------------------------
-- 4. Table structure for table `tasks`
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

INSERT INTO `tasks` (`id`, `project_id`, `employee_id`, `title`, `description`, `priority`, `status`, `deadline`) VALUES
(1, 1, 1, 'Cut & Sync First 5 Diamond Solitaire Reels', 'Assemble raw cinema clips, apply speed ramps, kinetic subtitle styles and audio sync to trending audio.', 'High', 'Completed', NOW() - INTERVAL 1 DAY),
(2, 1, 1, 'Hook Pacing & SFX for Diamond Reels 6-10', 'Refine first 3-second hook variations, add sparkle whooshes and bass drops.', 'Urgent', 'In Progress', NOW() + INTERVAL 2 DAY),
(3, 2, 2, 'DaVinci Resolve Grade for Varachha Cafe Ad 1', 'Color grade food and ambient café shots with warm cinematic saturation.', 'High', 'In Review', NOW() + INTERVAL 1 DAY),
(4, 2, 2, 'Render 3 Split-Test Variations for Meta Ads', 'Produce 9:16 vertical exports with different caption text hooks.', 'Medium', 'Pending', NOW() + INTERVAL 3 DAY),
(5, 3, 3, 'Multi-Camera Alignment & Audio Noise Reduction', 'Sync Sony FX3 and FX30 angles with Rode wireless audio; apply iZotope RX voice de-reverb.', 'Medium', 'In Progress', NOW() + INTERVAL 4 DAY)
ON DUPLICATE KEY UPDATE `title`=VALUES(`title`);

-- --------------------------------------------------------
-- 5. Table structure for table `task_updates`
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

INSERT INTO `task_updates` (`id`, `task_id`, `employee_id`, `update_type`, `notes`, `submission_link`, `status_to`, `created_at`) VALUES
(1, 1, 1, 'Work Submission', 'Exported first 5 Diamond reels in 4K 60fps with kinetic typography and audio mastering.', 'https://drive.google.com/drive/folders/sample-submission-01', 'Completed', NOW() - INTERVAL 1 DAY),
(2, 3, 2, 'Work Submission', 'Initial DaVinci Resolve color pass complete. Ready for client review.', 'https://frame.io/preview/sample-preview-02', 'In Review', NOW() - INTERVAL 4 HOUR)
ON DUPLICATE KEY UPDATE `id`=`id`;

-- --------------------------------------------------------
-- 6. Table structure for table `messages` (Enquiries & Leads)
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `messages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `subject` varchar(150) NOT NULL DEFAULT 'Video Editing Enquiry',
  `service` varchar(100) NOT NULL DEFAULT 'Reel Editing Services in Surat',
  `message` text NOT NULL,
  `status` enum('Unread','Read','Contacted') DEFAULT 'Unread',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `messages` (`id`, `name`, `email`, `phone`, `subject`, `service`, `message`, `status`) VALUES
(1, 'Surat Diamond Craft', 'contact@suratdiamond.com', '09274253388', 'Luxury Solitaire Reel Series', 'Reel Editing Services in Surat', 'We want 15 viral reels showcasing our upcoming luxury diamond jewelry collection with cinematic macro cuts.', 'Unread'),
(2, 'Mota Varachha Cafe & Roastery', 'hello@varachhacafe.in', '09876543210', 'Weekend Footfall Campaign', 'AI Ads & Short Video Creation', 'Looking for 3 high ROAS paid ad variations to boost café visits this weekend.', 'Read'),
(3, 'Gujarat Tech Talks', 'rahul@techtalks.gujarat', '09123456789', 'Weekly Podcast Editing', 'Professional Video Editing', 'Need weekly YouTube podcast post-production with multi-cam switching and clean audio mastering.', 'Contacted')
ON DUPLICATE KEY UPDATE `id`=`id`;

-- --------------------------------------------------------
-- 7. Table structure for table `services`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `services` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(150) NOT NULL,
  `category` varchar(50) NOT NULL,
  `description` text NOT NULL,
  `icon_class` varchar(50) NOT NULL DEFAULT 'bi-film',
  `badge_text` varchar(50) DEFAULT NULL,
  `features` text DEFAULT NULL,
  `starting_price` varchar(50) DEFAULT NULL,
  `display_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `services` (`id`, `title`, `category`, `description`, `icon_class`, `badge_text`, `features`, `starting_price`, `display_order`) VALUES
(1, 'AI Film Making & Concept Videos', 'ai', 'Transform creative ideas into stunning cinematic visuals with AI-powered filmmaking. We blend generative AI storytelling with precise Premiere and DaVinci post-production for high-concept ads and films.', 'bi-robot', 'AI Powered', 'AI-generated scene ideation & concept storyboards||Photorealistic character consistency & environment styling||Cinematic motion synth with orchestral sound mixing||Rapid turnarounds for futuristic marketing campaigns', '₹14,999', 1),
(2, 'Professional Video Editing (4K)', 'editing', 'Hollywood-grade editing for long-form YouTube videos, documentaries, podcasts, and corporate brand films in Adobe Premiere Pro and DaVinci Resolve.', 'bi-film', '4K Ultra HD', 'Multi-camera synchronizing and seamless switching||Documentary-style narrative assembly and pacing||Hollywood ACES color grading and tone mapping||Chapter markers, subtitles, and YouTube retention optimization', '₹19,999', 2),
(3, 'AI Ads & Direct Response Creatives', 'ads', 'High-converting paid advertising creatives designed for Meta Ads, YouTube Ads, and Google video campaigns with UGC aesthetics and psychological hooks.', 'bi-lightning-charge', 'High Conversion', 'Direct response ad hooks (Hook ➔ Pain Point ➔ Solution ➔ CTA)||Multi-variation split testing assets for rapid media buying||AI voiceover integration and multi-lingual caption translations||Engineered specifically to maximize ROAS (Return on Ad Spend)', '₹12,499', 3),
(4, 'Reel Editing Services in Surat', 'reels', 'Short-form content is the single most powerful organic growth engine today. We produce viral Instagram Reels, YouTube Shorts, and TikToks engineered for maximum retention.', 'bi-phone', '#1 Trending in Surat', 'High-energy fast-paced jump cuts and seamless wipes||Kinetic animated subtitles with emoji & keyword highlights||Trending audio syncing & custom sound effect (SFX) layering||First 3-second hook optimization to minimize algorithm bounce', '₹9,999', 4),
(5, 'Video Shooting & On-Site Production', 'production', 'Need camera crew on location? We provide professional on-site shooting across Surat—from corporate offices in Mota Varachha to factories, retail showrooms, and outdoor sets.', 'bi-camera-reels', 'On-Site in Surat', 'Cinema cameras (Sony FX Series) with prime G-Master lenses||Multi-point studio lighting and wireless lavalier audio||4K drone cinematography for real estate and manufacturing||Director on-site to guide posture, voice, and facial delivery', '₹15,000 / day', 5),
(6, 'Creative Scriptwriting & Storyboarding', 'scripting', 'A great video begins with a magnetic script. Our writers craft compelling narratives, hook sentences, and call-to-actions tailored for your niche and target audience.', 'bi-pencil-square', 'Story Architecture', 'Attention-grabbing hook ideation and storyboard outlines||Educational & informative content scripting for founders||Humorous, relatable viral reel concepts for local businesses||Teleprompter-ready scripts with visual direction cues', '₹4,999', 6)
ON DUPLICATE KEY UPDATE `id`=`id`;

-- --------------------------------------------------------
-- 8. Table structure for table `portfolio` (Projects Gallery)
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `portfolio` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(150) NOT NULL,
  `category` varchar(50) NOT NULL,
  `client_name` varchar(100) DEFAULT NULL,
  `views_count` varchar(50) DEFAULT '+1.5M Views',
  `video_url` varchar(255) DEFAULT '#',
  `image` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `portfolio` (`id`, `title`, `category`, `client_name`, `views_count`, `video_url`, `image`, `description`) VALUES
(1, 'AI Ads & High-Converting Viral Reel', 'ai_ads_reels', 'Fashion & Tech D2C Brands', '+2.8M Views', 'https://drive.google.com/file/d/PASTE_AI_ADS_REELS_DRIVE_LINK_HERE/view', 'assets/images/uploads/reels-thumb.jpg', 'Fast-paced hook pacing, dynamic zoom cuts, kinetic subtitle animations, and trending sound design.'),
(2, 'UGC Creator Style Commercial Showcase', 'ugc', 'D2C Skincare & Consumer Goods', '+1.4M Views', 'https://drive.google.com/file/d/PASTE_UGC_CONTENT_DRIVE_LINK_HERE/view', 'assets/images/uploads/reels-thumb.jpg', 'Authentic UGC hook, split-screen comparison, testimonial pacing, and high-converting CTA structure.'),
(3, 'Short Film & Cinematic Narrative Story', 'short_films', 'Independent Film Studio', '950K Views', 'https://drive.google.com/file/d/PASTE_SHORT_FILMS_DRIVE_LINK_HERE/view', 'assets/images/uploads/commercial-thumb.jpg', 'Hollywood DaVinci color grading, widescreen anamorphic aspect, ambient Foley sound, and emotional score.'),
(4, 'Personal Branding & Founder Reel', 'personal_branding', 'Surat Tech & Diamond Founders', '+3.2M Views', 'https://drive.google.com/file/d/PASTE_PERSONAL_BRANDING_DRIVE_LINK_HERE/view', 'assets/images/uploads/podcast-thumb.jpg', 'Authority-building talking head framing, retention graphs, sound effects, and punch-in emphasis.'),
(5, 'Grand Event & Celebration Aftermovie', 'event_videos', 'Surat Cultural & Corporate Expo', '+1.9M Views', 'https://drive.google.com/file/d/PASTE_EVENT_VIDEOS_DRIVE_LINK_HERE/view', 'assets/images/uploads/commercial-thumb.jpg', 'High-energy beat-synced rhythm, 4K drone sweeps, crowd reaction match cuts, and party lighting tone.'),
(6, 'Diamond Solitaire Brand Commercial', 'commercial', 'Varachha Jewels Surat', '+1.1M Views', 'https://drive.google.com/file/d/PASTE_COMMERCIAL_DRIVE_LINK_HERE/view', 'assets/images/uploads/commercial-thumb.jpg', 'Hollywood DaVinci color grading, macro jewelry lens stabilization, and acoustic sound score.'),
(7, 'FinTech Founder Podcast Masterclass', 'youtube', 'Gujarat Startup Hub', '850K Views', 'https://drive.google.com/file/d/PASTE_YOUTUBE_DRIVE_LINK_HERE/view', 'assets/images/uploads/youtube-thumb.jpg', 'Multi-camera podcast switching, spectral audio cleaning, and retaining animated B-roll layers.')
ON DUPLICATE KEY UPDATE `id`=`id`;

-- --------------------------------------------------------
-- 9. Table structure for table `pricing_plans`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `pricing_plans` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `price` varchar(50) NOT NULL,
  `billing_period` varchar(30) NOT NULL DEFAULT '/ month',
  `description` varchar(255) DEFAULT NULL,
  `features` text NOT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `badge_text` varchar(50) DEFAULT NULL,
  `display_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `pricing_plans` (`id`, `name`, `price`, `billing_period`, `description`, `features`, `is_featured`, `badge_text`, `display_order`) VALUES
(1, 'Starter Reel Pack', '₹9,999', '/ month', 'Ideal for personal brands & solo creators starting out in Surat.', '8 Viral-Paced Instagram Reels / Shorts||Kinetic dynamic subtitles & animated emojis||Engaging sound effects & trending audio sync||Full HD 1080p Social Web Export||48-Hour delivery per reel||2 Revision rounds per video', 0, NULL, 1),
(2, 'Business Growth Engine', '₹24,999', '/ month', 'For active creators and Surat businesses looking for measurable ROI and viral growth.', '20 Viral Reels / Shorts||2 Long-Form YouTube Videos (up to 20 mins)||Hollywood DaVinci Resolve color grading||Creative scriptwriting & hook ideation||Custom 2D/3D motion graphics & logo stings||Fast 24-Hour turnaround priority||Dedicated video editor on WhatsApp/Slack||Unlimited minor revisions', 1, 'RECOMMENDED', 2),
(3, 'Full Production Retainer', 'Custom', '/ tailored', 'Complete outsourced video department for enterprises, retail brands & agencies.', 'In-person video shooting on-location in Surat||Unlimited short-form and paid ad variations||Commercial scriptwriting & storyboard direction||AI Ads creation & media buying support||4K ProRes Master exports + raw project archiving||Same-day emergency turnaround option||Dedicated creative director & 2 edit staff', 0, 'ENTERPRISE', 3)
ON DUPLICATE KEY UPDATE `id`=`id`;

-- --------------------------------------------------------
-- 10. Table structure for table `testimonials` (Client Reviews)
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `testimonials` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `client_name` varchar(100) NOT NULL,
  `designation` varchar(100) DEFAULT 'Business Owner, Surat',
  `rating` int(1) NOT NULL DEFAULT 5,
  `review` text NOT NULL,
  `status` enum('Pending','Approved','Rejected') NOT NULL DEFAULT 'Approved',
  `admin_notes` text DEFAULT NULL,
  `client_image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `testimonials` (`id`, `client_name`, `designation`, `rating`, `review`, `status`, `client_image`) VALUES
(1, 'Rahul Patel', 'Textile Brand Founder, Surat', 5, 'Sankalp Visual Studio transformed our Instagram presence! Their hook pacing and subtitles doubled our engagement within 30 days. Truly the best video editor in Surat!', 'Approved', NULL),
(2, 'Priya Shah', 'Fashion Influencer, Gujarat', 5, 'The color grading in DaVinci Resolve is Hollywood level. Turnaround is always within 24 to 48 hours, and they understand social media algorithms deeply.', 'Approved', NULL),
(3, 'Aniket Mehta', 'Real Estate Marketing Director', 5, 'Their reels generated over 400 direct buyer inquiries for our new luxury apartment project in Mota Varachha. Super professional team!', 'Approved', NULL),
(4, 'Dr. Hardik Doshi', 'Aesthetic Clinic Founder, Surat', 5, 'Before Sankalp Visual Studio, our medical reels were boring. They added clean animations, clear captions, and retention pacing that got us 150K+ organic views.', 'Approved', NULL),
(5, 'Karan Vaghani', 'E-Commerce Brand Owner', 5, 'Our Meta paid ad creatives generated a 3.8x ROAS thanks to their dynamic hook variations. Very responsive team located right in Pragati IT Park.', 'Approved', NULL),
(6, 'Meera Jariwala', 'Food & Hospitality Creator', 5, 'Sound design and color transitions are top tier. I hand over raw footage and receive ready-to-post viral reels. 10/10 service!', 'Approved', NULL)
ON DUPLICATE KEY UPDATE `status`=VALUES(`status`);

-- --------------------------------------------------------
-- 11. Table structure for table `review_approvals`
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

INSERT INTO `review_approvals` (`id`, `testimonial_id`, `action`, `admin_id`, `notes`) VALUES
(1, 1, 'Approved', 1, 'Verified Google Business review from Surat Diamond Craft.')
ON DUPLICATE KEY UPDATE `id`=`id`;
