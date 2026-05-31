-- ============================================================
-- Blockchain Voting System - MySQL Database Schema
-- Run this file once in phpMyAdmin or MySQL CLI
-- ============================================================

CREATE DATABASE IF NOT EXISTS blockchain_voting
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE blockchain_voting;

-- -------------------------------------------------------
-- 1. Settings Table
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS settings (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    status        VARCHAR(10)  NOT NULL DEFAULT 'active',
    end_time      DATETIME     NOT NULL DEFAULT '2026-12-31 23:59:59',
    min_votes     INT          NOT NULL DEFAULT 50,
    admin_username VARCHAR(50) NOT NULL DEFAULT 'admin',
    admin_password VARCHAR(255) NOT NULL DEFAULT 'password'
);

-- Insert default row (only once)
INSERT INTO settings (status, end_time, min_votes, admin_username, admin_password)
SELECT 'active', '2026-12-31 23:59:59', 50, 'admin', 'password'
WHERE NOT EXISTS (SELECT 1 FROM settings LIMIT 1);

-- -------------------------------------------------------
-- 2. Students Table
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS students (
    id    INT AUTO_INCREMENT PRIMARY KEY,
    name  VARCHAR(150) NOT NULL,
    usn   VARCHAR(50)  NOT NULL UNIQUE,
    voted TINYINT(1)   NOT NULL DEFAULT 0
);

-- -------------------------------------------------------
-- 3. Candidates Table
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS candidates (
    id     INT AUTO_INCREMENT PRIMARY KEY,
    name   VARCHAR(150) NOT NULL,
    symbol VARCHAR(10)  NOT NULL DEFAULT '⭐',
    gender CHAR(1)      NOT NULL DEFAULT 'M',
    photo  VARCHAR(255) NOT NULL DEFAULT 'assets/default.png'
);

-- -------------------------------------------------------
-- 4. Blockchain Table
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS blockchain (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    block_index   INT          NOT NULL,
    timestamp     VARCHAR(50)  NOT NULL,
    student_usn   VARCHAR(50)  NOT NULL,
    candidate     VARCHAR(150) NOT NULL,
    previous_hash VARCHAR(64)  NOT NULL,
    hash          VARCHAR(64)  NOT NULL
);

-- Insert genesis block (only once)
INSERT INTO blockchain (block_index, timestamp, student_usn, candidate, previous_hash, hash)
SELECT 0, NOW(), 'SYSTEM', 'Genesis Block', '0',
       SHA2(CONCAT('0', NOW(), 'SYSTEM', 'Genesis Block', '0'), 256)
WHERE NOT EXISTS (SELECT 1 FROM blockchain WHERE block_index = 0);
