CREATE DATABASE IF Genc_demo;

USE Genc_demo;

CREATE TABLE IF  user_details (
    id INT AUTO_INCREMENT PRIMARY KEY,
    First_name VARCHAR(50),
    Last_name VARCHAR(50),
    email VARCHAR(100),
    phone_number VARCHAR(10),
    Gender VARCHAR(10),
    Course VARCHAR(50),
);
