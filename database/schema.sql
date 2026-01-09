-- Personal Wallet Database Schema
-- Run this in phpMyAdmin or MySQL console

CREATE DATABASE IF NOT EXISTS wallet_db;
USE wallet_db;

-- Users table
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Wallets table
CREATE TABLE wallets (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    month VARCHAR(7) NOT NULL, -- Format: YYYY-MM
    balance DECIMAL(10,2) DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_month (user_id, month),
    INDEX idx_user_month (user_id, month)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Categories table
CREATE TABLE categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(50) NOT NULL,
    color VARCHAR(7),
    icon VARCHAR(20),
    INDEX idx_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Expenses table
CREATE TABLE expenses (
    id INT PRIMARY KEY AUTO_INCREMENT,
    wallet_id INT NOT NULL,
    category_id INT NOT NULL,
    title VARCHAR(100) NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    date DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (wallet_id) REFERENCES wallets(id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(id),
    INDEX idx_wallet_date (wallet_id, date),
    INDEX idx_date (date),
    INDEX idx_category (category_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Automatic expenses table
CREATE TABLE automatic_expenses (
    id INT PRIMARY KEY AUTO_INCREMENT,
    wallet_id INT NOT NULL,
    category_id INT NOT NULL,
    title VARCHAR(100) NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    is_active BOOLEAN DEFAULT true,
    day_of_month INT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (wallet_id) REFERENCES wallets(id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(id),
    INDEX idx_wallet_active (wallet_id, is_active),
    CHECK (day_of_month BETWEEN 1 AND 31)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert default categories
INSERT INTO categories (name, color, icon) VALUES
('Nourriture', '#FF6B6B', '🍕'),
('Transport', '#4ECDC4', '🚗'),
('Loyer', '#FFD166', '🏠'),
('Loisirs', '#06D6A0', '🎬'),
('Autre', '#118AB2', '📦');

-- Test user (password: test123)
INSERT INTO users (email, password, full_name) VALUES 
('test@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Test User');
-- The password hash is for "password"

-- Create test wallet
INSERT INTO wallets (user_id, month, balance) VALUES
(1, DATE_FORMAT(NOW(), '%Y-%m'), 5000.00);

-- Sample expenses
INSERT INTO expenses (wallet_id, category_id, title, amount, date) VALUES
(1, 1, 'Supermarché', 450.50, CURDATE()),
(1, 2, 'Carburant', 300.00, CURDATE()),
(1, 3, 'Loyer Mars', 2000.00, CURDATE()),
(1, 4, 'Cinéma', 80.00, CURDATE());

-- Sample automatic expense
INSERT INTO automatic_expenses (wallet_id, category_id, title, amount, day_of_month) VALUES
(1, 3, 'Loyer mensuel', 2000.00, 5),
(1, 5, 'Abonnement Internet', 199.99, 15);