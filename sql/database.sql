CREATE DATABASE expense_system;
USE expense_system;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50),
    password VARCHAR(255),
    role ENUM('admin','finance')
);

INSERT INTO users (username, password, role)
VALUES ('admin', MD5('admin123'), 'admin');

CREATE TABLE expense_claims (
    id INT AUTO_INCREMENT PRIMARY KEY,
    employee_name VARCHAR(100),
    employee_email VARCHAR(150),
    amount DECIMAL(10,2),
    category VARCHAR(50),
    status ENUM('Pending','Approved','Rejected'),
    submitted_date DATETIME,
    approved_date DATETIME,
    source VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
