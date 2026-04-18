-- Create database
CREATE DATABASE IF NOT EXISTS contact_system;
USE contact_system;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    is_admin BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Contacts table
CREATE TABLE IF NOT EXISTS contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    phone VARCHAR(20),
    address TEXT,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Insert sample admin (password: admin123)
INSERT INTO users (username, email, password, is_admin) VALUES 
('admin', 'admin@example.com', 'admin123', TRUE);

-- Insert sample user (password: user123)
INSERT INTO users (username, email, password, is_admin) VALUES 
('john_doe', 'aqib@example.com', 'aqib24', FALSE);

-- Insert sample contacts
INSERT INTO contacts (user_id, name, email, phone, address, notes) VALUES 
(2, 'Alice Johnson', 'alice@example.com', '+1234567890', '123 Main St, New York', 'Friend from college'),
(2, 'Bob Smith', 'bob@example.com', '+0987654321', '456 Oak Ave, Los Angeles', 'Work colleague');