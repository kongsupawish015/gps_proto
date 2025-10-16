-- สร้าง DB (ถ้ายังไม่มี)
CREATE DATABASE IF NOT EXISTS mqtt_gps CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE mqtt_gps;

-- users: เก็บผู้ใช้
DROP TABLE IF EXISTS users;
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  fullname VARCHAR(100) NOT NULL,
  phone VARCHAR(20) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
