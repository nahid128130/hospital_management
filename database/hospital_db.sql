CREATE DATABASE IF NOT EXISTS hospital_db;

USE hospital_db;

-- Doctors table
CREATE TABLE doctors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    specialization VARCHAR(100) NOT NULL,
    phone VARCHAR(20)
);

-- Admin users table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL
);

-- Patients table
CREATE TABLE patients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    age INT NOT NULL,
    gender VARCHAR(20) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    disease VARCHAR(100),
    doctor_id INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (doctor_id)
    REFERENCES doctors(id)
    ON DELETE SET NULL
);

-- Appointments table
CREATE TABLE appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id INT NOT NULL,
    doctor_id INT NOT NULL,
    appointment_date DATE NOT NULL,
    appointment_time TIME NOT NULL,
    status VARCHAR(30) DEFAULT 'Pending',

    FOREIGN KEY (patient_id)
    REFERENCES patients(id)
    ON DELETE CASCADE,

    FOREIGN KEY (doctor_id)
    REFERENCES doctors(id)
);

-- Sample doctors
INSERT INTO doctors (name, specialization, phone)
VALUES
('Dr. Rahman', 'Medicine', '01711111111'),
('Dr. Karim', 'Cardiology', '01822222222'),
('Dr. Hasan', 'Neurology', '01933333333'),
('Dr. Ahmed', 'Dental', '01644444444'),
('Dr. Fatima', 'Child Specialist', '01555555555');
