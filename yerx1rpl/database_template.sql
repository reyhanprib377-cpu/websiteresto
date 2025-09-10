-- MySQL Database Template for Restaurant Ordering System
-- Database Name: resto_order

-- Create Database
CREATE DATABASE IF NOT EXISTS resto_order;
USE resto_order;

-- Table: menus
-- Stores menu items with name, category, price, and description
CREATE TABLE IF NOT EXISTS menus (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    category ENUM('Makanan', 'Minuman') NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    description TEXT
);

-- Table: orders
-- Stores order information including customer details and total
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(255) NOT NULL,
    table_number INT NOT NULL,
    total_price DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table: order_items
-- Stores individual items in each order with foreign keys to orders and menus
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    menu_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (menu_id) REFERENCES menus(id) ON DELETE CASCADE
);

-- Optional: Insert sample data for testing
-- Uncomment the following lines to add sample menu items

/*
INSERT INTO menus (name, category, price, description) VALUES
('Nasi Goreng', 'Makanan', 15000.00, 'Nasi goreng spesial dengan telur dan ayam'),
('Ayam Bakar', 'Makanan', 20000.00, 'Ayam bakar dengan bumbu rempah'),
('Es Teh', 'Minuman', 5000.00, 'Es teh manis segar'),
('Jus Jeruk', 'Minuman', 8000.00, 'Jus jeruk peras murni');
*/
