# Database Setup Script
# Run this SQL to create the required tables

CREATE DATABASE IF NOT EXISTS sms_db;
USE sms_db;

-- Users table for login
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Students table for storing student records
CREATE TABLE IF NOT EXISTS students (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    course VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert default admin user (username: admin, password: admin)
INSERT INTO users (username, password) VALUES ('admin', 'admin');

-- Insert sample students for testing
INSERT INTO students (name, email, course) VALUES 
('John Doe', 'john@example.com', 'Computer Science'),
('Jane Smith', 'jane@example.com', 'Information Technology'),
('Michael Johnson', 'michael@example.com', 'Software Engineering'),
('Emily Williams', 'emily@example.com', 'Data Science'),
('David Brown', 'david@example.com', 'Web Development');
