CREATE DATABASE IF NOT EXISTS devtrack CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE devtrack;
CREATE TABLE IF NOT EXISTS users (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, singleton_lock TINYINT(1) NOT NULL DEFAULT 1,
 full_name VARCHAR(120) NOT NULL, username VARCHAR(60) NOT NULL UNIQUE, password_hash VARCHAR(255) NOT NULL,
 intern_id VARCHAR(50) NULL, department VARCHAR(100) NULL, supervisor_name VARCHAR(120) NULL,
 internship_start_date DATE NULL, internship_end_date DATE NULL, timezone VARCHAR(64) NOT NULL DEFAULT 'Asia/Colombo',
 created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP, updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 UNIQUE KEY uq_users_singleton(singleton_lock)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS projects (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,name VARCHAR(120) NOT NULL,description TEXT NULL,color CHAR(7) NOT NULL DEFAULT '#4F46E5',start_date DATE NULL,
 status ENUM('Active','Archived') NOT NULL DEFAULT 'Active',is_default TINYINT(1) NOT NULL DEFAULT 0,
 created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 UNIQUE KEY uq_project_name(name),KEY idx_project_status(status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT IGNORE INTO projects(name,description,color,is_default) VALUES('General','Default project for unassigned work','#4F46E5',1);
CREATE TABLE IF NOT EXISTS tasks (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,task_code VARCHAR(20) NOT NULL UNIQUE,project_id INT UNSIGNED NOT NULL,title VARCHAR(200) NOT NULL,description TEXT NOT NULL,
 task_type ENUM('Development','Bug Fix','Testing','Research','Learning','Documentation','Other') NOT NULL,
 priority ENUM('Urgent','High','Medium','Low') NOT NULL DEFAULT 'Medium',status ENUM('To Do','In Progress','Blocked','Review','Done') NOT NULL DEFAULT 'To Do',
 assigned_by VARCHAR(120) NULL,assigned_date DATE NOT NULL,planned_start_date DATE NULL,due_date DATE NULL,estimated_minutes INT UNSIGNED NULL,
 reference_url VARCHAR(500) NULL,notes TEXT NULL,blocked_reason TEXT NULL,is_archived TINYINT(1) NOT NULL DEFAULT 0,archived_at DATETIME NULL,completed_at DATETIME NULL,
 created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 CONSTRAINT fk_tasks_project FOREIGN KEY(project_id) REFERENCES projects(id) ON UPDATE CASCADE ON DELETE RESTRICT,
 KEY idx_tasks_project(project_id),KEY idx_tasks_status(status),KEY idx_tasks_priority(priority),KEY idx_tasks_type(task_type),KEY idx_tasks_due(due_date),KEY idx_tasks_assigned(assigned_date),KEY idx_tasks_archived(is_archived),KEY idx_tasks_completed(completed_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS task_history (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,task_id INT UNSIGNED NOT NULL,from_status ENUM('To Do','In Progress','Blocked','Review','Done') NULL,
 to_status ENUM('To Do','In Progress','Blocked','Review','Done') NOT NULL,note VARCHAR(500) NULL,changed_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_history_task FOREIGN KEY(task_id) REFERENCES tasks(id) ON UPDATE CASCADE ON DELETE CASCADE,KEY idx_history_task_changed(task_id,changed_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
