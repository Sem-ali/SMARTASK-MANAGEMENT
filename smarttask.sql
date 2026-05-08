-- ============================================================
-- SmartTask Database - smarttask_db
-- Import this file via phpMyAdmin or MySQL CLI
-- ============================================================

CREATE DATABASE IF NOT EXISTS `smarttask_db`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `smarttask_db`;

-- -----------------------------------------------
-- Table: users
-- -----------------------------------------------
CREATE TABLE IF NOT EXISTS `users` (
  `id`         INT(11)      NOT NULL AUTO_INCREMENT,
  `username`   VARCHAR(100) NOT NULL UNIQUE,
  `email`      VARCHAR(150) NOT NULL DEFAULT '',
  `password`   VARCHAR(64)  NOT NULL COMMENT 'SHA2-256 hex',
  `created_at` DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -----------------------------------------------
-- Table: tasks
-- -----------------------------------------------
CREATE TABLE IF NOT EXISTS `tasks` (
  `id`          INT(11)      NOT NULL AUTO_INCREMENT,
  `user_id`     INT(11)      NOT NULL,
  `title`       VARCHAR(255) NOT NULL,
  `description` TEXT,
  `priority`    ENUM('Low','Medium','High') NOT NULL DEFAULT 'Medium',
  `status`      ENUM('Pending','In Progress','Completed') NOT NULL DEFAULT 'Pending',
  `deadline`    DATE         DEFAULT NULL,
  `created_at`  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_tasks_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -----------------------------------------------
-- Seed: default admin user
-- Password: 123456  (SHA2-256)
-- -----------------------------------------------
INSERT IGNORE INTO `users` (`username`, `email`, `password`) VALUES
('admin', 'admin@smarttask.local', SHA2('123456', 256));

-- -----------------------------------------------
-- Seed: sample tasks for admin (user_id = 1)
-- -----------------------------------------------
INSERT IGNORE INTO `tasks` (`user_id`, `title`, `description`, `priority`, `status`, `deadline`) VALUES
(1, 'Set up project environment', 'Install XAMPP, configure database, and initialize project files.', 'High', 'Completed', '2026-05-01'),
(1, 'Design login & dashboard UI', 'Create modern glassmorphism-style login and dashboard pages.', 'High', 'Completed', '2026-05-05'),
(1, 'Implement CRUD operations', 'Build add, edit, delete, and status-update functionality for tasks.', 'High', 'In Progress', '2026-05-10'),
(1, 'Add AJAX live search', 'Implement real-time task search without page reload.', 'Medium', 'In Progress', '2026-05-12'),
(1, 'Write project documentation', 'Document all features, database schema, and usage instructions.', 'Low', 'Pending', '2026-05-20'),
(1, 'Test on mobile devices', 'Ensure the responsive design works on phones and tablets.', 'Medium', 'Pending', '2026-05-18');
