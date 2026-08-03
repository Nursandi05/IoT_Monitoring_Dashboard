-- MTI RSSM Database Schema
-- Database: db_monitor_server
-- Terakhir diperbarui: Optimasi Indexing & Security Hardening

CREATE DATABASE IF NOT EXISTS db_monitor_server;
USE db_monitor_server;

-- 1. Table for Aggregated Sensor Logs (Snapshot)
CREATE TABLE IF NOT EXISTS sensor_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    room_temp FLOAT DEFAULT 0,
    room_humi FLOAT DEFAULT 0,
    room_smoke FLOAT DEFAULT 0,
    rack_temp FLOAT DEFAULT 0,
    rack_humi FLOAT DEFAULT 0,
    rack_smoke FLOAT DEFAULT 0,
    current1 FLOAT DEFAULT 0,
    current2 FLOAT DEFAULT 0,
    INDEX (created_at) -- Optimasi pencarian grafik
);

-- 2. Table for Door Access History
CREATE TABLE IF NOT EXISTS door_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    username VARCHAR(50) NOT NULL,
    token_id VARCHAR(255) NOT NULL,
    device_id VARCHAR(100),
    subject VARCHAR(255),
    purpose VARCHAR(255),
    detailed TEXT,
    status ENUM('SUCCESS', 'DENIED'),
    session_end TIMESTAMP NULL,
    duration INT DEFAULT 0,
    INDEX (created_at) -- Optimasi filter riwayat
);

-- 2.1 Table for Door Control Commands
CREATE TABLE IF NOT EXISTS door_commands (
    id INT PRIMARY KEY DEFAULT 1,
    command INT DEFAULT 1,
    physical_status INT DEFAULT 1
);

INSERT IGNORE INTO door_commands (id, command, physical_status) VALUES (1, 1, 1);

-- 2.2 Security Cache Tables
CREATE TABLE IF NOT EXISTS door_jti_cache (
    jti VARCHAR(64) PRIMARY KEY,
    expires_at TIMESTAMP
);

CREATE TABLE IF NOT EXISTS door_brute_force (
    device_id VARCHAR(100) PRIMARY KEY,
    attempts INT DEFAULT 0,
    last_attempt TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    blocked_until TIMESTAMP NULL
);

-- 3. Table for System Alerts
CREATE TABLE IF NOT EXISTS system_alerts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    category VARCHAR(50) NOT NULL,
    node_id VARCHAR(50) NOT NULL,
    message VARCHAR(255) NOT NULL,
    status VARCHAR(50) NOT NULL,
    INDEX (created_at) -- Optimasi pembersihan data alert
);

-- 4. Table for User Authentication
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    username VARCHAR(50) NOT NULL UNIQUE,
    token_id VARCHAR(255) NOT NULL,
    device_id VARCHAR(100),
    UNIQUE KEY unique_user_device (token_id, device_id)
);