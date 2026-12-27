
-- ==========================================
-- BINARY BRIDGE ACADEMY
-- COMPLETE DATABASE
-- ==========================================

CREATE DATABASE IF NOT EXISTS binary_bridge_academy
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE binary_bridge_academy;


-- ==========================================
-- ADMINISTRATORS TABLE
-- ==========================================

CREATE TABLE IF NOT EXISTS admins (

    id INT AUTO_INCREMENT PRIMARY KEY,

    username VARCHAR(100) NOT NULL UNIQUE,

    email VARCHAR(150) NOT NULL UNIQUE,

    password VARCHAR(255) NOT NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP

) ENGINE=InnoDB;


-- ==========================================
-- GALLERY TABLE
-- ==========================================

CREATE TABLE IF NOT EXISTS gallery_items (

    id INT AUTO_INCREMENT PRIMARY KEY,

    student_school VARCHAR(150) NOT NULL,

    technology VARCHAR(100) NOT NULL,

    location VARCHAR(150) NOT NULL,

    description TEXT,

    original_name VARCHAR(255) NOT NULL,

    stored_name VARCHAR(255) NOT NULL UNIQUE,

    file_type VARCHAR(100) NOT NULL,

    file_size BIGINT NOT NULL,

    status TINYINT(1) NOT NULL DEFAULT 0,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_gallery_status (status),

    INDEX idx_gallery_date (created_at)

) ENGINE=InnoDB;


-- ==========================================
-- TESTIMONIALS TABLE
-- ==========================================

CREATE TABLE IF NOT EXISTS testimonials (

    id INT AUTO_INCREMENT PRIMARY KEY,

    client_name VARCHAR(150) NOT NULL,

    organization VARCHAR(150) DEFAULT NULL,

    technology VARCHAR(100) NOT NULL,

    location VARCHAR(150) DEFAULT NULL,

    rating TINYINT NOT NULL,

    feedback TEXT NOT NULL,

    status TINYINT(1) NOT NULL DEFAULT 0,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_testimonial_status (status),

    INDEX idx_testimonial_date (created_at)

) ENGINE=InnoDB;


-- ==========================================
-- END OF DATABASE
-- ==========================================
