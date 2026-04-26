CREATE DATABASE IF NOT EXISTS invitation_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE invitation_db;

CREATE TABLE IF NOT EXISTS invitations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(255) NOT NULL,
    family_members TEXT,
    transport VARCHAR(50) NOT NULL,
    alcohol_preferences TEXT,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
