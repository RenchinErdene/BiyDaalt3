-- database.sql
-- Run this SQL to create the database structure

CREATE DATABASE IF NOT EXISTS legendary_autos;
USE legendary_autos;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS cars (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    car_name VARCHAR(100) NOT NULL,
    car_brand VARCHAR(50) NOT NULL,
    car_year INT NOT NULL,
    category ENUM('tuner', 'muscle', 'luxury') NOT NULL,
    description TEXT,
    image_path VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Insert some sample cars (you'll need to have the image files)
-- These match the cars from your original site