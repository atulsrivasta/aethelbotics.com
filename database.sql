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

-- Admin login: admin / Admin@123
-- Ye hash password_hash('Admin@123', PASSWORD_DEFAULT) se generate kiya gaya hai
INSERT INTO admins (username, password_hash) VALUES
('admin', '$2y$10$8K1p/a0dL1LXMIgoEDFrwOfgqwSvNKtXqQxT6x6j6yJ1qYvXH9x6G');
-- ⚠️ Ye dummy hash hai — neeche Step 5 dekho apna hash kaise banayein
