-- MSANIT Student Portal Database Schema

CREATE DATABASE IF NOT EXISTS msanit_portal;
USE msanit_portal;

-- Users Table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(255) NOT NULL,
    registration_number VARCHAR(50) UNIQUE NOT NULL,
    course VARCHAR(100) NOT NULL,
    academic_year VARCHAR(20) NOT NULL,
    phone_number VARCHAR(20) NOT NULL,
    password VARCHAR(255) NOT NULL, -- Hashed password
    role ENUM('student', 'admin') DEFAULT 'student',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Announcements Table
CREATE TABLE announcements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    date_posted TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    posted_by INT NOT NULL,
    FOREIGN KEY (posted_by) REFERENCES users(id) ON DELETE CASCADE
);

-- Groups Table
CREATE TABLE groups (
    id INT AUTO_INCREMENT PRIMARY KEY,
    academic_year VARCHAR(20) UNIQUE NOT NULL,
    whatsapp_group_link VARCHAR(500) NOT NULL
);

-- Insert sample admin user (password: admin123 hashed)
INSERT INTO users (full_name, registration_number, course, academic_year, phone_number, password, role) VALUES
('Admin User', 'ADMIN001', 'Administration', 'N/A', '0000000000', '$2y$10$examplehashedpassword', 'admin');

-- Insert sample groups
INSERT INTO groups (academic_year, whatsapp_group_link) VALUES
('1st Year', 'https://chat.whatsapp.com/example1'),
('2nd Year', 'https://chat.whatsapp.com/example2'),
('3rd Year', 'https://chat.whatsapp.com/example3'),
('4th Year', 'https://chat.whatsapp.com/example4');
