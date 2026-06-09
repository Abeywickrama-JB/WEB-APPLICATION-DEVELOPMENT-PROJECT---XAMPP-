

CREATE DATABASE IF NOT EXISTS student_management;
USE student_management;

-- Users table for authentication
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Students table
CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nic VARCHAR(20) NOT NULL UNIQUE,
    name VARCHAR(100) NOT NULL,
    address TEXT NOT NULL,
    phone VARCHAR(15) NOT NULL,
    course VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert a default user for testing
-- Password: admin123 (hashed with password_hash())
INSERT INTO users (username, password) VALUES 
('admin', 'admin123');

-- For plain text password (not recommended for production), use:
-- INSERT INTO users (username, password) VALUES ('admin', 'admin123');

-- Insert sample students for testing
INSERT INTO students (nic, name, address, phone, course) VALUES
('199512345678', 'John Doe', '123 Main Street, Colombo', '0771234567', 'Computer Science'),
('199623456789', 'Jane Smith', '456 Park Avenue, Kandy', '0772345678', 'Business Management'),
('199734567890', 'Michael Johnson', '789 Lake Road, Galle', '0773456789', 'Engineering');

