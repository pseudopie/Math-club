-- Database initialisation script for Math Mentor Hub

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS password_reset;
DROP TABLE IF EXISTS student_task;
DROP TABLE IF EXISTS tasks;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS tutor;
DROP TABLE IF EXISTS groups;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE groups (
  group_id INT AUTO_INCREMENT PRIMARY KEY,
  group_name VARCHAR(100) NOT NULL,
  group_desc VARCHAR(255)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  first_name VARCHAR(50) NOT NULL,
  last_name VARCHAR(50) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  group_id INT,
  avatar VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (group_id) REFERENCES groups(group_id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE tutor (
  tutor_id INT AUTO_INCREMENT PRIMARY KEY,
  first_name VARCHAR(50) NOT NULL,
  last_name VARCHAR(50) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE tasks (
  task_id INT AUTO_INCREMENT PRIMARY KEY,
  group_id INT NOT NULL,
  topic VARCHAR(100) NOT NULL,
  difficulty_level ENUM('Easy','Medium','Hard') NOT NULL,
  task_name VARCHAR(120) NOT NULL,
  task_desc TEXT,
  date_set DATE NOT NULL,
  date_due DATE NOT NULL,
  active TINYINT(1) DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (group_id) REFERENCES groups(group_id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE student_task (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_id INT NOT NULL,
  task_id INT NOT NULL,
  status TINYINT NOT NULL DEFAULT 0,
  last_updated TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE ON UPDATE CASCADE,
  FOREIGN KEY (task_id) REFERENCES tasks(task_id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Status codes: 0 Not Done, 1 Pending Review, 2 Approved, 3 Needs Revision, 4 Overdue

CREATE TABLE password_reset (
  request_id INT AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(100) NOT NULL,
  token VARCHAR(255) NOT NULL UNIQUE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO groups (group_name, group_desc) VALUES
('Algebra Foundations', 'Introductory algebra including linear equations and polynomials'),
('Contest Prep', 'Problem solving practice for maths competitions'),
('Geometry Intensive', 'Euclidean and coordinate geometry focus');

INSERT INTO tutor (first_name, last_name, email, password_hash) VALUES
('Mr', 'Sharma', 'tutor@example.com', '$2y$12$G1kKX7dUv7LwYhbgQg7v8eMPVY7HxVh9Yx8RJWb1x1oGf4bm/F96a');
-- The password hash corresponds to "tutorpass"
