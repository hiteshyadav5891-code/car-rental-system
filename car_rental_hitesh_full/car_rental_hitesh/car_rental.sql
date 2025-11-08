-- Database and sample data for car_rental_hitesh
CREATE DATABASE IF NOT EXISTS car_rental_hitesh;
USE car_rental_hitesh;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100),
  email VARCHAR(100) UNIQUE,
  password VARCHAR(255),
  role ENUM('admin','customer') DEFAULT 'customer'
);

CREATE TABLE IF NOT EXISTS cars (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100),
  model VARCHAR(100),
  price DECIMAL(10,2),
  status ENUM('Available','Booked') DEFAULT 'Available'
);

CREATE TABLE IF NOT EXISTS bookings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  car_id INT,
  user_id INT,
  start_date DATE,
  end_date DATE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (car_id) REFERENCES cars(id),
  FOREIGN KEY (user_id) REFERENCES users(id)
);

-- sample cars
INSERT INTO cars (name,model,price,status) VALUES
('Toyota Fortuner','2022',3500,'Available'),
('Honda City','2021',2500,'Available'),
('Hyundai Creta','2023',3000,'Available'),
('Mahindra XUV700','2023',4000,'Available'),
('Tata Nexon','2022',2000,'Available'),
('Maruti Swift','2020',1200,'Available'),
('Kia Seltos','2022',3200,'Available'),
('Skoda Octavia','2019',2800,'Available'),
('Mercedes C-Class','2021',6000,'Available'),
('BMW 3 Series','2020',6200,'Available');
