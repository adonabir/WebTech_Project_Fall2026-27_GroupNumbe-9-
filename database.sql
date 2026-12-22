CREATE DATABASE IF NOT EXISTS academichub CHARACTER SET utf8mb4;
USE academichub;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    role ENUM('student','faculty','admin') NOT NULL,
    login_id VARCHAR(20) NOT NULL UNIQUE,
    email VARCHAR(100) UNIQUE,
    username VARCHAR(15) UNIQUE,
    full_name VARCHAR(100) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    profile TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Demo accounts: Abcdef12 / Faculty@123 / Admin@123
INSERT IGNORE INTO users (role, login_id, email, full_name, password_hash) VALUES
('student', '22-12345-1', 'tanim@aiub.edu', 'Tanim', '$2y$10$AAJD0jRFm5t8AsASMyRUf.QffEinUxOo6olcXY9AxZrOKMknYeqCO'),
('faculty', 'FAC-1234', NULL, 'Demo Faculty', '$2y$10$4ugx3v7.b9owvZlWzs7qm.jcnWQSkr2vLmMsctJVL/mtUKfcsdAzG'),
('admin', 'ADM-1001', NULL, 'Administrator', '$2y$10$XEQLW0VRE/lbqIXXiXfe7OTyBBd.uzJb2ViQ/1C8CIB8mbp5/hfB.');
