-- =============================================================================
-- FIT24 — single database schema (deploy + local)
-- =============================================================================
-- Import this ONE file into an empty MySQL database.
--
-- Hostinger:
--   1. hPanel → Databases → MySQL → create database + user, note credentials
--   2. phpMyAdmin → select that database (do not run CREATE DATABASE here)
--   3. Import → choose this file → Go
--
-- Local (XAMPP / WAMP / etc.):
--   1. Create a database (e.g. fit24jpnagar) in phpMyAdmin or MySQL CLI
--   2. Select it, then Import this file
--
-- Default admin (change after first login):
--   Username: fit24admin
--   Password: TrainHard@Fit24
-- =============================================================================

CREATE TABLE IF NOT EXISTS users (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255),
    address VARCHAR(500),
    primary_no VARCHAR(50),
    secondary_no VARCHAR(50),
    email VARCHAR(255),
    dob VARCHAR(50),
    form_filled_date DATE NULL,
    signature MEDIUMTEXT,
    regulations_accepted TINYINT(1) NOT NULL DEFAULT 0,
    registration_date DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS leads (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255),
    email VARCHAR(255),
    phone VARCHAR(50),
    registration_date DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS page_visits (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    ip_address VARCHAR(45),
    user_agent TEXT,
    page_url VARCHAR(500),
    visit_time DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS admins (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(64) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO admins (username, password_hash) VALUES (
    'fit24admin',
    '$2y$10$oitKgObuEb6t4b90jBYIAenbYzo474kJcD4sePhInKqvwyIXHxzVy'
) ON DUPLICATE KEY UPDATE password_hash = VALUES(password_hash);
