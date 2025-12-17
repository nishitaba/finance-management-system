-- db.sql
CREATE DATABASE vaultflow CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE vaultflow;

-- Users table
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Accounts table (one account per user for simplicity)
CREATE TABLE accounts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL UNIQUE,
  balance DECIMAL(15,2) NOT NULL DEFAULT 0.00,
  currency CHAR(3) NOT NULL DEFAULT 'USD',
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Transactions
CREATE TABLE transactions (
  id BIGINT AUTO_INCREMENT PRIMARY KEY,
  from_account INT NULL,
  to_account INT NULL,
  amount DECIMAL(15,2) NOT NULL,
  type ENUM('deposit','withdraw','transfer','admin_adjust') NOT NULL,
  description VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (from_account) REFERENCES accounts(id) ON DELETE SET NULL,
  FOREIGN KEY (to_account) REFERENCES accounts(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Admins
CREATE TABLE admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Seed an admin (password: ChangeMe123!)
INSERT INTO admins (username, password) VALUES (
  'nishita',
  -- use password_hash('ChangeMe123!', PASSWORD_DEFAULT) result — here we'll add a placeholder; replace after creating via PHP or change using an SQL client
  '$2y$10$EXAMPLEPLACEHOLDERwJpD3r6f0aAqk6Y'
);
