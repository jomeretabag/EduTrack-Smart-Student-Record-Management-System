CREATE DATABASE IF NOT EXISTS edutrack_db
CHARACTER SET utf8mb4
COLLATE utf8mb4_general_ci;

USE edutrack_db;

CREATE TABLE IF NOT EXISTS students (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  first_name VARCHAR(100) NOT NULL,
  middle_name VARCHAR(100) DEFAULT NULL,
  last_name VARCHAR(100) NOT NULL,
  suffix VARCHAR(20) DEFAULT NULL,
  sex ENUM('Male','Female') NOT NULL,
  birth_day DATE NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO students (first_name, middle_name, last_name, suffix, sex, birth_day) VALUES
('Maria', 'Santos', 'Reyes', NULL, 'Female', '2004-03-15'),
('Juan', 'Carlos', 'Dela Cruz', NULL, 'Male', '2003-08-22'),
('Andrea', 'Mae', 'Garcia', NULL, 'Female', '2005-01-09'),
('Mark', 'Anthony', 'Villanueva', 'Jr.', 'Male', '2004-06-18'),
('Sofia', NULL, 'Mendoza', NULL, 'Female', '2003-11-27'),
('Gabriel', 'Luis', 'Torres', NULL, 'Male', '2005-02-14'),
('Angelica', 'Rose', 'Bautista', NULL, 'Female', '2004-09-05'),
('Christian', NULL, 'Flores', NULL, 'Male', '2003-12-12');
