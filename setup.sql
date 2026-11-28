-- setup.sql
-- Run this in phpMyAdmin (SQL tab, or Import tab).
-- It creates the database and the 3 tables used in the project.
-- You can run it again at any time to RESET everything
-- (for example after a lockout or after the CSRF demo changed a password).

CREATE DATABASE IF NOT EXISTS secure_login_lab;
USE secure_login_lab;

-- Table 1: used ONLY by the vulnerable login page.
-- Passwords are stored as plain text on purpose (the "bad" way).
DROP TABLE IF EXISTS users_insecure;
CREATE TABLE users_insecure (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(50) NOT NULL
);

INSERT INTO users_insecure (username, password) VALUES
('admin', 'admin123'),
('student', 'student123');

-- Table 2: used by the secure login page.
-- Passwords are stored as HASHES (created with PHP's password_hash).
-- failed_attempts and locked_until are used for the brute-force lockout.
DROP TABLE IF EXISTS users;
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    failed_attempts INT NOT NULL DEFAULT 0,
    locked_until DATETIME NULL
);

-- These two hashes are for the passwords admin123 and student123.
INSERT INTO users (username, password_hash) VALUES
('admin', '$2y$10$KrxdzNXI2hOdl/PIiXYtbeCaCMXuFDrVbdnaY0xSZpcwf6XxAk5L6'),
('student', '$2y$10$Leizqx1FlIZAJyzUZo2o7u8PC0lBV4CPBK.vztbu.WPFmy.XnbHoa');

-- Table 3: used by the two XSS demo pages (a simple comments list).
DROP TABLE IF EXISTS comments;
CREATE TABLE comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    comment_text TEXT NOT NULL
);
