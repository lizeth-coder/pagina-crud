-- Create Database
CREATE DATABASE IF NOT EXISTS service_db;
USE service_db;

-- Create Services Table
CREATE TABLE IF NOT EXISTS services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    image_url VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create Orders Table
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    service_id INT NOT NULL,
    customer_name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE CASCADE
);

-- Stored Procedure: Get All Services
DELIMITER //
CREATE PROCEDURE sp_get_all_services()
BEGIN
    SELECT * FROM services ORDER BY created_at DESC;
END //
DELIMITER ;

-- Stored Procedure: Get Service by ID
DELIMITER //
CREATE PROCEDURE sp_get_service_by_id(IN p_id INT)
BEGIN
    SELECT * FROM services WHERE id = p_id;
END //
DELIMITER ;

-- Stored Procedure: Create Service
DELIMITER //
CREATE PROCEDURE sp_create_service(
    IN p_title VARCHAR(255),
    IN p_description TEXT,
    IN p_price DECIMAL(10, 2),
    IN p_image_url VARCHAR(255)
)
BEGIN
    INSERT INTO services (title, description, price, image_url)
    VALUES (p_title, p_description, p_price, p_image_url);
END //
DELIMITER ;

-- Stored Procedure: Update Service
DELIMITER //
CREATE PROCEDURE sp_update_service(
    IN p_id INT,
    IN p_title VARCHAR(255),
    IN p_description TEXT,
    IN p_price DECIMAL(10, 2),
    IN p_image_url VARCHAR(255)
)
BEGIN
    UPDATE services
    SET title = p_title,
        description = p_description,
        price = p_price,
        image_url = p_image_url
    WHERE id = p_id;
END //
DELIMITER ;

-- Stored Procedure: Delete Service
DELIMITER //
CREATE PROCEDURE sp_delete_service(IN p_id INT)
BEGIN
    DELETE FROM services WHERE id = p_id;
END //
DELIMITER ;

-- Stored Procedure: Create Order
DELIMITER //
CREATE PROCEDURE sp_create_order(
    IN p_service_id INT,
    IN p_customer_name VARCHAR(255),
    IN p_email VARCHAR(255)
)
BEGIN
    INSERT INTO orders (service_id, customer_name, email)
    VALUES (p_service_id, p_customer_name, p_email);
END //
DELIMITER ;

-- Insert Dummy Data
INSERT INTO services (title, description, price, image_url) VALUES 
('Web Development', 'Professional website development using modern technologies.', 499.99, 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=800&q=80'),
('SEO Optimization', 'Boost your rankings with our expert SEO services.', 299.50, 'https://images.unsplash.com/photo-1571721795195-a2d80c41d431?auto=format&fit=crop&w=800&q=80'),
('Graphic Design', 'Creative and unique graphic design for your brand.', 150.00, 'https://images.unsplash.com/photo-1626785774573-4b799312afc2?auto=format&fit=crop&w=800&q=80');
