-- Run this ONLY if you already have the old business_expense database.
-- Take a database backup first.
ALTER TABLE admins
  ADD COLUMN role ENUM('admin','accountant','viewer') NOT NULL DEFAULT 'viewer';

UPDATE admins SET role='admin' WHERE id = (SELECT first_admin.id FROM (SELECT MIN(id) AS id FROM admins) AS first_admin);

CREATE TABLE IF NOT EXISTS login_attempts (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(190) NOT NULL,
  ip_address VARCHAR(45) NOT NULL,
  attempted_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_login_attempts_lookup (email, ip_address, attempted_at)
) ENGINE=InnoDB;
