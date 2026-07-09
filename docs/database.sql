CREATE DATABASE dukabora; 
USE dukabora;

CREATE TABLE categories (
category_id INT PRIMARY KEY AUTO_INCREMENT,
category_name VARCHAR(100) NOT NULL UNIQUE);

CREATE TABLE suppliers (
supplier_id INT PRIMARY KEY AUTO_INCREMENT,
supplier_name VARCHAR(100),
phone VARCHAR(100),
location VARCHAR(100));

CREATE TABLE products(
product_id INT PRIMARY KEY AUTO_INCREMENT,
name VARCHAR(150) NOT NULL,
category_id INT,
supplier_id INT,
price DECIMAL(10,2) NOT NULL DEFAULT 0.00 CHECK (price >= 0),
stock_qty INT NOT NULL DEFAULT 0 CHECK (stock_qty >= 0),
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
FOREIGN KEY(category_id) REFERENCES categories(category_id),
FOREIGN KEY(supplier_id) REFERENCES suppliers(supplier_id));


CREATE TABLE sales (
sale_id INT PRIMARY KEY AUTO_INCREMENT,
product_id INT,
qty_sold INT NOT NULL CHECK (qty_sold > 0),
sale_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
total_price DECIMAL(10,2) NOT NULL DEFAULT 0.00 CHECK (total_price >= 0),
FOREIGN KEY (product_id) REFERENCES products(product_id));

INSERT INTO categories (category_name) VALUES
('Electronics'),
('Home Appliances'),
('Office Supplies');

INSERT INTO suppliers (supplier_name, phone, location) VALUES
('TechHub Distributors', '0712345678', 'Dar es Salaam'),
('HomeLine Supplies Ltd', '0754321098', 'Arusha'),
('OfficePro Wholesalers', '0688123456', 'Dodoma');

INSERT INTO products (name, category_id, supplier_id, price, stock_qty) VALUES
('Wireless Mouse', 1, 1, 15000.00, 50),
('Bluetooth Headphones', 1, 1, 45000.00, 30),
('USB-C Charging Cable', 1, 1, 8000.00, 100),
('Smartphone Stand', 1, 3, 6000.00, 75),
('Electric Kettle', 2, 2, 32000.00, 20),
('Blender', 2, 2, 55000.00, 15),
('Standing Fan', 2, 2, 68000.00, 10),
('A4 Printing Paper (Ream)', 3, 3, 12000.00, 200),
('Ballpoint Pens (Box of 50)', 3, 3, 9000.00, 60),
('Office Stapler', 3, 3, 5000.00, 40),
('Desk Organizer', 3, 3, 18000.00, 25),
('LED Desk Lamp', 1, 1, 27000.00, 35);

INSERT INTO sales (product_id, qty_sold, total_price) VALUES
(1, 2, 30000.00),
(3, 5, 40000.00),
(5, 1, 32000.00),
(8, 3, 36000.00),
(11, 1, 18000.00),
(12, 2, 54000.00);