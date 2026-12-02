-- =============================================================================
-- Hands-On Lab: Authentication System menggunakan CodeIgniter 4
-- Database: db_shopease
-- =============================================================================

CREATE DATABASE IF NOT EXISTS db_shopease
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_general_ci;

USE db_shopease;

CREATE TABLE IF NOT EXISTS users (
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('customer', 'admin', 'operator')
        NOT NULL DEFAULT 'customer',
    phone VARCHAR(20) NULL,
    address TEXT NULL,
    created_at DATETIME NULL,
    updated_at DATETIME NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- =============================================================================
-- Contoh Penetapan Role Administrator & Operator (Bagian 13 Hands-On Lab)
-- Jalankan setelah akun didaftarkan melalui halaman /register atau CLI:
-- =============================================================================
-- UPDATE users SET role = 'admin' WHERE email = 'admin@shopease.com';
-- UPDATE users SET role = 'operator' WHERE email = 'operator@shopease.com';
