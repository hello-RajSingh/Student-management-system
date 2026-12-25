CREATE DATABASE IF NOT EXISTS student_management
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE student_management;

CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    enrollment_no VARCHAR(20) NOT NULL UNIQUE,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    department VARCHAR(50) NOT NULL,
    semester INT NOT NULL
);

-- Optional sample record. Remove the comments to insert it.
-- INSERT INTO students (enrollment_no, name, email, department, semester)
-- VALUES ('DEMO001', 'Aarav Patel', 'aarav@example.com', 'CSE', 3);
