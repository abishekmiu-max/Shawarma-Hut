CREATE DATABASE IF NOT EXISTS shawarma_hut;
USE shawarma_hut;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL,
    user_type ENUM('user', 'admin') DEFAULT 'user',
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS menu (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    image VARCHAR(255),
    category VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Default admin user (password is md5('admin123') = 0192023a7bbd73250516f069df18b500)
INSERT INTO users (username, email, user_type, password) 
VALUES ('admin', 'admin@example.com', 'admin', MD5('admin123'))
ON DUPLICATE KEY UPDATE username=username;

-- Insert sample menu data
INSERT INTO menu (name, description, price, image, category) VALUES 
('Chicken Classic', 'Chicken shawarma with garlic sauce', 120.00, 'images/default_chicken.jpg', 'Chicken'),
('Beef Supreme', 'Spicy beef wrap', 150.00, 'images/default_beef.jpg', 'Beef'),
('Veggie Delight', 'Falafel shawarma', 100.00, 'images/default_vegan.jpg', 'Vegan'),
('Lamb Luxury', 'Premium lamb', 180.00, 'images/default_lamb.jpg', 'Beef'),
('Chicken Plate Shawarma', 'Succulent sliced roasted chicken, fries, veggies, pita, and garlic sauce on a dark matte plate.', 220.00, 'images/chicken_plate.png', 'Chicken');
