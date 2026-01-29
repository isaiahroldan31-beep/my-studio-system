-- Fix users table - Run this in your infinityfree database

-- Step 1: Drop and recreate the users table to ensure AUTO_INCREMENT works
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    user_id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    role ENUM('admin', 'staff') DEFAULT 'staff',
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Step 2: Insert correct admin and staff accounts
INSERT INTO users (username, password_hash, email, full_name, role, status) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@gmail.com', 'System Administrator', 'admin', 'active'),
('staff', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'staff@gmail.com', 'Studio Staff', 'staff', 'active');

-- Step 3: Verify the data and AUTO_INCREMENT
SELECT user_id, username, email, full_name, role, status FROM users WHERE email IN ('admin@gmail.com', 'staff@gmail.com');

-- Check AUTO_INCREMENT value
SELECT AUTO_INCREMENT FROM information_schema.TABLES WHERE TABLE_SCHEMA = 'if0_40996663_my_studio_db' AND TABLE_NAME = 'users';
