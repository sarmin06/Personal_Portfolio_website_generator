-- ==========================================
-- CV Maker Professional Database Schema
-- ==========================================

CREATE DATABASE IF NOT EXISTS ritu;
USE ritu;

-- 1. Users Table (Core account data)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(50) NOT NULL DEFAULT 'User', -- Admin, User
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 2. CV Index (Main track for individual resume documents)
CREATE TABLE IF NOT EXISTS user_cvs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    role VARCHAR(50) NOT NULL, -- Student, Teacher, Engineer
    cv_title VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. Personal Information (Linked per CV)
CREATE TABLE IF NOT EXISTS personal_info (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cv_id INT NOT NULL,
    name VARCHAR(255),
    phone VARCHAR(50),
    email VARCHAR(255),
    nationality VARCHAR(100),
    religion VARCHAR(100),
    present_address TEXT,
    permanent_address TEXT,
    image VARCHAR(255),
    FOREIGN KEY (cv_id) REFERENCES user_cvs(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 4. Education, Skills & Experience (Unified per CV)
CREATE TABLE IF NOT EXISTS education_skills (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cv_id INT NOT NULL,
    user_id INT NOT NULL,
    
    -- Education (Academic Records)
    ssc VARCHAR(100),
    ssc_session VARCHAR(100),
    ssc_college VARCHAR(255),
    hsc VARCHAR(100),
    hsc_session VARCHAR(100),
    hsc_college VARCHAR(255),
    honours VARCHAR(100),
    honours_session VARCHAR(100),
    honours_college VARCHAR(255),
    masters VARCHAR(100),
    masters_session VARCHAR(100),
    masters_college VARCHAR(255),
    
    -- Professional Traits
    skills TEXT, -- Comma separated
    computer_proficiencies TEXT,
    languages TEXT,
    work_experience TEXT,
    interests TEXT,
    
    -- Specific Professional Role Data
    coding_profile TEXT, -- For Engineers
    publications TEXT,   -- For Teachers
    
    -- Professional References
    reference1 TEXT,
    reference2 TEXT,
    reference3 TEXT,
    
    FOREIGN KEY (cv_id) REFERENCES user_cvs(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ==========================================
-- SEED DATA: Admin Account
-- Email: admin@cvmaker.com
-- Password: admin
-- ==========================================

INSERT INTO users (name, email, password, role) 
VALUES (
    'Main Administrator', 
    'admin@cvmaker.com', 
    '$2y$10$HtmYCZTBCq5X4T7B7oQvp./WNqlUMhAnrleUv4unVR98prLAueht.W', 
    'Admin'
) ON DUPLICATE KEY UPDATE email=email;
