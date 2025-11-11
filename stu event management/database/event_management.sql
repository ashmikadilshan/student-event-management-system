-- Student Event Management System Database
-- Create this database in phpMyAdmin or run with: mysql -u root -p < event_management.sql

-- Create Database
CREATE DATABASE IF NOT EXISTS event_management;
USE event_management;

-- Users Table
CREATE TABLE IF NOT EXISTS users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('student', 'admin') DEFAULT 'student',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Events Table
CREATE TABLE IF NOT EXISTS events (
    event_id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    description LONGTEXT NOT NULL,
    date DATE NOT NULL,
    time TIME NOT NULL,
    venue VARCHAR(200) NOT NULL,
    capacity INT NOT NULL,
    created_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(user_id) ON DELETE CASCADE
);

-- Registrations Table
CREATE TABLE IF NOT EXISTS registrations (
    reg_id INT AUTO_INCREMENT PRIMARY KEY,
    event_id INT NOT NULL,
    user_id INT NOT NULL,
    registered_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_registration (event_id, user_id),
    FOREIGN KEY (event_id) REFERENCES events(event_id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

-- Insert Default Admin Account
INSERT IGNORE INTO users (name, email, password, role) VALUES 
('System Administrator', 'admin@uni.lk', '$2y$10$YourHashedPasswordHere', 'admin');

-- Insert Sample Student Account
INSERT IGNORE INTO users (name, email, password, role) VALUES 
('John Student', 'john@student.lk', '$2y$10$YourHashedPasswordHere', 'student');

-- Insert Sample Events
INSERT IGNORE INTO events (title, description, date, time, venue, capacity, created_by) VALUES 
('Tech Bootcamp 2025', 'Learn latest web development technologies', '2025-12-15', '10:00:00', 'Main Auditorium', 100, 1),
('Sports Day', 'Annual university sports competition', '2025-12-20', '08:00:00', 'Sports Complex', 200, 1),
('Cultural Night', 'Experience diverse cultural performances', '2025-12-25', '18:00:00', 'Convention Center', 150, 1);
