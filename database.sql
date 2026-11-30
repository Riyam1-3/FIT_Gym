CREATE DATABASE IF NOT EXISTS fit_gym
CHARACTER SET utf8mb4
COLLATE utf8mb4_general_ci;

USE fit_gym;

-- Users table
CREATE TABLE users (
user_id INT AUTO_INCREMENT PRIMARY KEY,
full_name VARCHAR(100) NOT NULL,
email VARCHAR(100) NOT NULL UNIQUE,
password VARCHAR(255) NOT NULL,
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Plans table
CREATE TABLE plans (
plan_id INT AUTO_INCREMENT PRIMARY KEY,
plan_name VARCHAR(50) NOT NULL UNIQUE,
price DECIMAL(8,2) NOT NULL,
duration VARCHAR(30) NOT NULL
) ENGINE=InnoDB;

-- Memberships table
CREATE TABLE memberships (
membership_id INT AUTO_INCREMENT PRIMARY KEY,
user_id INT NOT NULL,
plan_id INT NOT NULL,
phone VARCHAR(15) NOT NULL,
start_date DATE NOT NULL,
payment_method VARCHAR(50) NOT NULL,
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

FOREIGN KEY (user_id)
REFERENCES users(user_id)
ON DELETE CASCADE,

FOREIGN KEY (plan_id)
REFERENCES plans(plan_id)
) ENGINE=InnoDB;

-- Bookings table
CREATE TABLE bookings (
booking_id INT AUTO_INCREMENT PRIMARY KEY,
user_id INT NOT NULL,
booking_type VARCHAR(20) NOT NULL,
booking_name VARCHAR(50) NOT NULL,
booking_date DATE NOT NULL,
booking_time VARCHAR(10) NOT NULL,
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

FOREIGN KEY (user_id)
REFERENCES users(user_id)
ON DELETE CASCADE
) ENGINE=InnoDB;

-- Insert membership plans
INSERT INTO plans (plan_name, price, duration)
VALUES
('Basic', 199.00, '1 month'),
('Premium', 499.00, '3 months'),
('VIP', 899.00, '6 months');
