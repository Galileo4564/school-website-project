CREATE DATABASE IF NOT EXISTS pharmacie_db;
USE pharmacie_db;

CREATE TABLE IF NOT EXISTS vendor (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    firstname VARCHAR(100) NOT NULL,
    email VARCHAR(150),
    phone VARCHAR(20)
);

CREATE TABLE IF NOT EXISTS medicine (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    category VARCHAR(100),
    price DECIMAL(10,2),
    stock INT,
    description TEXT
);

CREATE TABLE IF NOT EXISTS patient (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    firstname VARCHAR(100) NOT NULL,
    birthdate DATE,
    phone VARCHAR(20),
    address VARCHAR(200),
    notes TEXT
);

CREATE TABLE IF NOT EXISTS sale (
    id INT AUTO_INCREMENT PRIMARY KEY,
    medicine_id INT,
    patient_id INT,
    vendor_id INT,
    quantity INT,
    total DECIMAL(10,2),
    sale_date DATE,
    FOREIGN KEY (medicine_id) REFERENCES medicine(id),
    FOREIGN KEY (patient_id) REFERENCES patient(id),
    FOREIGN KEY (vendor_id) REFERENCES vendor(id)
);

INSERT INTO vendor (name, firstname, email, phone) VALUES
('Smith', 'John', 'j.smith@pharma.com', '555-0101'),
('Doe', 'Sarah', 's.doe@pharma.com', '555-0102');

INSERT INTO medicine (name, category, price, stock, description) VALUES
('Paracetamol 500mg', 'Painkiller', 2.50, 240, 'For pain and fever relief'),
('Amoxicillin 1g', 'Antibiotic', 8.00, 85, 'Broad-spectrum antibiotic'),
('Vitamin C 500mg', 'Vitamins', 4.00, 320, 'Vitamin supplement');

INSERT INTO patient (name, firstname, birthdate, phone, address, notes) VALUES
('Johnson', 'Mark', '1985-03-12', '555-1234', '12 Main St', 'Penicillin allergy'),
('Williams', 'Anna', '1992-07-25', '555-5678', '45 Oak Ave', '');
