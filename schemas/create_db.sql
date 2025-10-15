-- Run this as MySQL root or a privileged user
CREATE DATABASE IF NOT EXISTS kts_crackers CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER IF NOT EXISTS 'kts_user'@'localhost' IDENTIFIED BY 'kts_password';
GRANT ALL PRIVILEGES ON kts_crackers.* TO 'kts_user'@'localhost';
FLUSH PRIVILEGES;
