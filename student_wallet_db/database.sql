CREATE DATABASE IF NOT EXISTS student_wallet_db;
USE student_wallet_db;

CREATE TABLE IF NOT EXISTS students (
  student_id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS wallets (
  wallet_id INT AUTO_INCREMENT PRIMARY KEY,
  student_id INT NOT NULL,
  balance DECIMAL(19,4) DEFAULT 0.0000,
  status ENUM('active','suspended') DEFAULT 'active',
  CONSTRAINT fk_wallets_students FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS vendors (
  vendor_id INT AUTO_INCREMENT PRIMARY KEY,
  vendor_name VARCHAR(100) NOT NULL,
  category VARCHAR(50) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS transactions (
  transaction_id INT AUTO_INCREMENT PRIMARY KEY,
  wallet_id INT NOT NULL,
  amount DECIMAL(19,4) NOT NULL,
  type ENUM('Credit','Debit') NOT NULL,
  description VARCHAR(255) NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_transactions_wallets FOREIGN KEY (wallet_id) REFERENCES wallets(wallet_id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS savings_goals (
  goal_id INT AUTO_INCREMENT PRIMARY KEY,
  student_id INT NOT NULL,
  goal_name VARCHAR(100) NOT NULL,
  target_amount DECIMAL(19,4) NOT NULL,
  current_amount DECIMAL(19,4) DEFAULT 0.0000,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_savings_students FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO vendors (vendor_name, category)
SELECT 'Cafeteria', 'Food'
WHERE NOT EXISTS (SELECT 1 FROM vendors WHERE vendor_name = 'Cafeteria');

INSERT INTO vendors (vendor_name, category)
SELECT 'Bookstore', 'Books'
WHERE NOT EXISTS (SELECT 1 FROM vendors WHERE vendor_name = 'Bookstore');

INSERT INTO vendors (vendor_name, category)
SELECT 'Laundry', 'Services'
WHERE NOT EXISTS (SELECT 1 FROM vendors WHERE vendor_name = 'Laundry');

INSERT INTO vendors (vendor_name, category)
SELECT 'Printing Shop', 'Services'
WHERE NOT EXISTS (SELECT 1 FROM vendors WHERE vendor_name = 'Printing Shop');

INSERT INTO vendors (vendor_name, category)
SELECT 'Campus Store', 'Retail'
WHERE NOT EXISTS (SELECT 1 FROM vendors WHERE vendor_name = 'Campus Store');
