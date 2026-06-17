-- Database: biometricattendance
-- Sistem Absensi Biometrik Sidik Jari

CREATE DATABASE IF NOT EXISTS biometricattendance;
USE biometricattendance;

-- Table: users (Menyimpan data pengguna)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    finger_id INT NOT NULL UNIQUE,
    email VARCHAR(100),
    phone VARCHAR(20),
    add_fingerid TINYINT(1) DEFAULT 0,
    del_fingerid TINYINT(1) DEFAULT 0,
    status TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table: attendance (Menyimpan data absensi)
CREATE TABLE IF NOT EXISTS attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    checkin_time DATETIME NOT NULL,
    checkout_time DATETIME DEFAULT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Table: system_logs (Audit trail untuk semua aktivitas)
CREATE TABLE IF NOT EXISTS system_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT DEFAULT NULL,
    action VARCHAR(50) NOT NULL,
    description TEXT,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Table: device_logs (Log aktivitas dari device Arduino)
CREATE TABLE IF NOT EXISTS device_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    device_id VARCHAR(50) DEFAULT 'DEVICE_001',
    action VARCHAR(50) NOT NULL,
    finger_id INT,
    status VARCHAR(20),
    message TEXT,
    ip_address VARCHAR(45),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table: api_logs (Log API calls untuk debugging)
CREATE TABLE IF NOT EXISTS api_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    endpoint VARCHAR(100) NOT NULL,
    method VARCHAR(10) NOT NULL,
    request_data TEXT,
    response_data TEXT,
    ip_address VARCHAR(45),
    response_time_ms INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Sample data (optional)
-- INSERT INTO users (name, finger_id, email, phone, status)
-- VALUES ('Admin Test', 1, 'admin@test.com', '08123456789', 1);

-- Indexes untuk optimasi query
CREATE INDEX idx_attendance_date ON attendance(checkin_time);
CREATE INDEX idx_attendance_user ON attendance(user_id);
CREATE INDEX idx_logs_date ON system_logs(created_at);
CREATE INDEX idx_device_logs_date ON device_logs(created_at);
