-- ============================================================
--  Beyond Kind - Database Schema
--  Run this file once to set up the database from scratch.
--
--  Usage (in your terminal / phpMyAdmin SQL tab):
--    mysql -u root -p < schema.sql
-- ============================================================

CREATE DATABASE IF NOT EXISTS beyondkind
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE beyondkind;

-- ----------------------------------------------------------
--  Users
-- ----------------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
    user_id    INT          NOT NULL AUTO_INCREMENT,
    full_name  VARCHAR(100) NOT NULL,
    username   VARCHAR(50)  NOT NULL UNIQUE,
    email      VARCHAR(100) NOT NULL UNIQUE,
    password   VARCHAR(255) NOT NULL,          -- bcrypt hash (password_hash)
    created_at DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ----------------------------------------------------------
--  Login / Activity Logs
-- ----------------------------------------------------------
CREATE TABLE IF NOT EXISTS logs (
    log_id  INT          NOT NULL AUTO_INCREMENT,
    user_id INT          NOT NULL,
    action  VARCHAR(255) NOT NULL,
    date    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (log_id),
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ----------------------------------------------------------
--  Donations
-- ----------------------------------------------------------
CREATE TABLE IF NOT EXISTS donations (
    donation_id    INT            NOT NULL AUTO_INCREMENT,
    user_id        INT            DEFAULT NULL,     -- NULL if guest donation
    donor_name     VARCHAR(100)   NOT NULL,
    email          VARCHAR(100)   NOT NULL,
    mobile         VARCHAR(15)    DEFAULT NULL,
    address        TEXT           DEFAULT NULL,
    amount         DECIMAL(10, 2) NOT NULL,
    order_id       VARCHAR(60)    DEFAULT NULL,     -- Razorpay order ID
    payment_status VARCHAR(20)    NOT NULL DEFAULT 'pending',  -- pending | paid | failed
    created_at     DATETIME       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (donation_id),
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ----------------------------------------------------------
--  NGOs  (optional – populate manually or via admin panel)
-- ----------------------------------------------------------
CREATE TABLE IF NOT EXISTS ngos (
    ngo_id      INT          NOT NULL AUTO_INCREMENT,
    name        VARCHAR(150) NOT NULL,
    category    VARCHAR(100) DEFAULT NULL,
    location    VARCHAR(100) DEFAULT NULL,
    contact     VARCHAR(100) DEFAULT NULL,
    website     VARCHAR(200) DEFAULT NULL,
    description TEXT         DEFAULT NULL,
    PRIMARY KEY (ngo_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ----------------------------------------------------------
--  Sample test user
--  Username : testuser
--  Password : test123
--  (bcrypt hash of "test123" – change this before going live!)
-- ----------------------------------------------------------
INSERT IGNORE INTO users (full_name, username, email, password)
VALUES (
    'Test User',
    'testuser',
    'test@beyondkind.com',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'
);
