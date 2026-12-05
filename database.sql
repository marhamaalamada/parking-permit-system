CREATE DATABASE IF NOT EXISTS parking_permit_db;
USE parking_permit_db;

CREATE TABLE IF NOT EXISTS permits (
    id INT AUTO_INCREMENT PRIMARY KEY,
    permit_number VARCHAR(50) NOT NULL,
    owner_name VARCHAR(100) NOT NULL,
    vehicle_plate VARCHAR(30) NOT NULL,
    vehicle_type VARCHAR(50) NOT NULL,
    parking_area VARCHAR(100) NOT NULL,
    status ENUM('Active', 'Expired') DEFAULT 'Active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO permits
(permit_number, owner_name, vehicle_plate, vehicle_type, parking_area, status)
VALUES
('P001', 'Juan Dela Cruz', 'ABC-1234', 'Car', 'Parking Area A', 'Active'),
('P002', 'Maria Santos', 'XYZ-5678', 'Motorcycle', 'Parking Area B', 'Active'),
('P003', 'Pedro Reyes', 'DEF-9012', 'Car', 'Parking Area C', 'Expired');