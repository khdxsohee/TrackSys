-- TrackSys admin table
-- NOTE: A default admin (admin / admin123) is auto-created securely
-- on the first visit to admin/login.php if this table is empty.
USE tracksys;

CREATE TABLE IF NOT EXISTS admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  full_name VARCHAR(100),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;