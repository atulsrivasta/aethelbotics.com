CREATE DATABASE IF NOT EXISTS aethelbotics CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE aethelbotics;

CREATE TABLE IF NOT EXISTS enquiries (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  phone VARCHAR(20) NOT NULL,
  email VARCHAR(160) NOT NULL,
  program VARCHAR(120) NOT NULL,
  message TEXT,
  status ENUM('new','contacted','closed') DEFAULT 'new',
  ip VARCHAR(45),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_status (status),
  INDEX idx_created (created_at)
);

CREATE TABLE IF NOT EXISTS admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(60) UNIQUE NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- DEFAULT ADMIN: username=admin, password=Admin@123
-- (ye hash aap khud generate karenge — neeche step 6 dekho)
INSERT INTO admins (username, password_hash) VALUES
('admin', '$2y$10$REPLACE_WITH_GENERATED_HASH');