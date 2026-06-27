-- Run this in phpMyAdmin or MySQL CLI

CREATE DATABASE IF NOT EXISTS student_portal;
USE student_portal;

CREATE TABLE IF NOT EXISTS students (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    firstname   VARCHAR(100) NOT NULL,
    middlename  VARCHAR(100),
    lastname    VARCHAR(100) NOT NULL,
    email       VARCHAR(150) NOT NULL,
    dob         DATE,
    gender      VARCHAR(10),
    phone       VARCHAR(20),
    address     TEXT,
    state       VARCHAR(100),
    lga         VARCHAR(100),
    nextofkin   VARCHAR(150),
    jambscore   INT,
    status      VARCHAR(50) DEFAULT 'undecided',
    image       VARCHAR(255) DEFAULT 'default.png',
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
