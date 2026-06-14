-- Library Management System Database
-- Run this file in phpMyAdmin or MySQL terminal

CREATE DATABASE IF NOT EXISTS library_db CHARACTER SET utf8 COLLATE utf8_general_ci;
USE library_db;

-- Admins table
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    Name VARCHAR(100) NOT NULL,
    Username VARCHAR(100) UNIQUE NOT NULL,
    Email VARCHAR(100) UNIQUE NOT NULL,
    Password VARCHAR(255) NOT NULL
);

-- Students table
CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    Student_ID VARCHAR(50) UNIQUE NOT NULL,
    Name VARCHAR(100) NOT NULL,
    Session VARCHAR(50) NOT NULL,
    Contact_no VARCHAR(20) NOT NULL,
    Email VARCHAR(100) UNIQUE NOT NULL,
    Image VARCHAR(255) NOT NULL,
    Username VARCHAR(100) UNIQUE NOT NULL,
    Password VARCHAR(255) NOT NULL,
    Verify VARCHAR(20) DEFAULT 'No',
    Confirmation_Code VARCHAR(10),
    Read_Status VARCHAR(5) DEFAULT 'No'
);

-- Shelves table
CREATE TABLE IF NOT EXISTS shelfs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    Shelf_ID VARCHAR(50) UNIQUE NOT NULL,
    Shelf_Location VARCHAR(100) NOT NULL
);

-- Books table
CREATE TABLE IF NOT EXISTS books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    Book_ID VARCHAR(50) UNIQUE NOT NULL,
    Book_Name VARCHAR(200) NOT NULL,
    Writer_Name VARCHAR(100) NOT NULL,
    Catagory VARCHAR(100) NOT NULL,
    Amounts INT DEFAULT 0,
    Shelf_ID VARCHAR(50) NOT NULL
);

-- Records (borrow/return) table
CREATE TABLE IF NOT EXISTS records (
    id INT AUTO_INCREMENT PRIMARY KEY,
    Book_ID VARCHAR(50) NOT NULL,
    Student_ID VARCHAR(50) NOT NULL,
    Collection_Date VARCHAR(20) NOT NULL,
    Expired_Date VARCHAR(20) NOT NULL,
    Submission_Status VARCHAR(20) DEFAULT 'No',
    Submission_Date VARCHAR(20) DEFAULT 'N/A',
    Fine INT DEFAULT 0,
    Read_Status VARCHAR(5) DEFAULT 'No'
);

-- Default admin account (password: admin123)
INSERT IGNORE INTO admins (Name, Username, Email, Password)
VALUES ('Admin', 'admin', 'admin@library.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');
