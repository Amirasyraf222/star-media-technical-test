CREATE DATABASE IF NOT EXISTS star_media_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE star_media_test;

CREATE TABLE IF NOT EXISTS consent_acceptances (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    guid CHAR(36) NOT NULL UNIQUE,
    consented_at TIMESTAMP NOT NULL,
    version TINYINT UNSIGNED NOT NULL DEFAULT 1,
    ip_address VARCHAR(45) NULL,
    user_agent TEXT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

CREATE TABLE IF NOT EXISTS admins (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    username VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

-- Default admin password is seeded through Laravel seeder as: admin123
