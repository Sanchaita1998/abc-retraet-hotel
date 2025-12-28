CREATE DATABASE castor_retreat;
USE castor_retreat;

-- Hotels
CREATE TABLE hotels (
  id INT AUTO_INCREMENT PRIMARY KEY,
  hotel_name VARCHAR(100)
);

INSERT INTO hotels (hotel_name) VALUES
('Hotel Surya Grand Siliguri'),
('Surya Eco Retreat Bagdogra'),
('Surya Dzongkar Residency Gangtok');

-- Rooms
CREATE TABLE rooms (
  id INT AUTO_INCREMENT PRIMARY KEY,
  hotel_id INT,
  room_name VARCHAR(100)
);

INSERT INTO rooms (hotel_id, room_name) VALUES
(1,'Deluxe Room'),
(1,'Premium Room'),
(2,'Cottage Room'),
(3,'Executive Room');

-- Bookings
CREATE TABLE bookings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  checkin DATE,
  checkout DATE,
  hotel_id INT,
  room_id INT,
  rooms INT,
  adults INT,
  children INT,
  full_name VARCHAR(100),
  phone VARCHAR(20),
  email VARCHAR(100),
  address TEXT,
  message TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Admin
CREATE TABLE admin (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50),
  password VARCHAR(255)
);

INSERT INTO admin(username,password)
VALUES ('admin', MD5('admin123'));
