-- Create database if it doesn't exist
CREATE DATABASE IF NOT EXISTS task_app_db;

-- Use the database
USE task_app_db;

-- Create users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert sample data
INSERT IGNORE INTO users (name, email) VALUES 
('Samuel', 'samuel@example.com'),
('Alfred Kilonzo', 'alfredkilonzo10@gmail.com'),
('Jane Smith', 'jane.smith@example.com'),
('John Doe', 'john.doe@example.com'),
('Alice Johnson', 'alice.johnson@example.com');

-- Select all users to verify
SELECT * FROM users ORDER BY name ASC;