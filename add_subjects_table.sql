-- Add subjects table to the database

CREATE TABLE IF NOT EXISTS `subjects` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `subject_name` varchar(100) NOT NULL,
  `subject_code` varchar(20) NOT NULL,
  `description` text DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `subject_code` (`subject_code`),
  KEY `idx_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Insert default subjects
INSERT INTO `subjects` (`subject_name`, `subject_code`, `description`, `is_active`) VALUES
('Mathematics', 'MATH101', 'Core Mathematics', 1),
('English Literature', 'ENG101', 'English Language and Literature', 1),
('Physics', 'PHY101', 'General Physics', 1),
('Chemistry', 'CHE101', 'General Chemistry', 1),
('Biology', 'BIO101', 'General Biology', 1),
('Computer Science', 'CS101', 'Introduction to Computer Science', 1);
