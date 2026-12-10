-- TrackSys main database
CREATE DATABASE IF NOT EXISTS tracksys CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE tracksys;

CREATE TABLE IF NOT EXISTS customers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  phone VARCHAR(30),
  password VARCHAR(255) NOT NULL,
  address TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS shipments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  tracking_number VARCHAR(20) NOT NULL UNIQUE,
  customer_id INT NULL,
  sender_name VARCHAR(100) NOT NULL,
  sender_phone VARCHAR(30),
  sender_address TEXT,
  receiver_name VARCHAR(100) NOT NULL,
  receiver_phone VARCHAR(30),
  receiver_address TEXT NOT NULL,
  origin_city VARCHAR(100) NOT NULL,
  destination_city VARCHAR(100) NOT NULL,
  weight_kg DECIMAL(8,2) DEFAULT 0.50,
  service_type VARCHAR(20) DEFAULT 'standard',
  shipping_cost DECIMAL(10,2) DEFAULT 0.00,
  status VARCHAR(30) DEFAULT 'pending',
  current_location VARCHAR(150),
  estimated_delivery DATE NULL,
  notes TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS tracking_events (
  id INT AUTO_INCREMENT PRIMARY KEY,
  shipment_id INT NOT NULL,
  status VARCHAR(30) NOT NULL,
  location VARCHAR(150),
  description VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (shipment_id) REFERENCES shipments(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Demo shipment so you can test tracking immediately
INSERT INTO shipments (tracking_number, sender_name, sender_phone, receiver_name, receiver_phone,
  receiver_address, origin_city, destination_city, weight_kg, service_type, shipping_cost,
  status, current_location, estimated_delivery)
VALUES ('TSDEMO1234', 'Ali Traders', '0300-1234567', 'John Smith', '0321-7654321',
  'House 12, Street 5, Karachi', 'Lahore', 'Karachi', 2.50, 'express', 18.75,
  'in_transit', 'Multan Sorting Hub', DATE_ADD(CURDATE(), INTERVAL 2 DAY));

INSERT INTO tracking_events (shipment_id, status, location, description, created_at) VALUES
(1, 'pending',    'Lahore',             'Shipment created and awaiting pickup', NOW() - INTERVAL 3 DAY),
(1, 'picked_up',  'Lahore',             'Parcel picked up by courier agent',    NOW() - INTERVAL 2 DAY),
(1, 'in_transit', 'Multan Sorting Hub', 'Arrived at sorting facility',          NOW() - INTERVAL 6 HOUR);