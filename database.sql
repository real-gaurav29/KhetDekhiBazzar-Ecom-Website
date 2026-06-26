CREATE DATABASE IF NOT EXISTS fresh_ecom;
USE fresh_ecom;

CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    phone VARCHAR(40) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('consumer', 'seller') NOT NULL DEFAULT 'consumer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    seller_id INT NULL,
    category_id INT,
    name VARCHAR(150) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL DEFAULT 0,
    stock_quantity INT NOT NULL DEFAULT 0,
    unit_type ENUM('kg', 'piece', 'dozen', 'bundle') NOT NULL DEFAULT 'kg',
    status ENUM('Available', 'Out of Stock') NOT NULL DEFAULT 'Available',
    image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (seller_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

CREATE TABLE customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    email VARCHAR(150),
    phone VARCHAR(40),
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT,
    total_amount DECIMAL(10,2) NOT NULL DEFAULT 0,
    status ENUM('Pending Payment', 'Pending', 'Confirmed', 'Out for Delivery', 'Delivered', 'Cancelled') NOT NULL DEFAULT 'Pending',
    payment_method VARCHAR(30) NOT NULL DEFAULT 'COD',
    payment_status VARCHAR(40) NOT NULL DEFAULT 'Unpaid',
    transaction_uuid VARCHAR(80) DEFAULT NULL UNIQUE,
    esewa_ref_id VARCHAR(80) DEFAULT NULL,
    khalti_pidx VARCHAR(100) DEFAULT NULL UNIQUE,
    khalti_ref_id VARCHAR(100) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE SET NULL
);

CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT,
    quantity INT NOT NULL DEFAULT 1,
    price DECIMAL(10,2) NOT NULL DEFAULT 0,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
);

INSERT INTO admins (username, password) VALUES
('admin', '240be518fabd2724ddb6f04eeb1da5967448d7e831c08c8fa822809f74c720a9');

INSERT INTO categories (name) VALUES
('Fruits'),
('Vegetables'),
('Leafy Greens');

INSERT INTO products (category_id, name, description, price, stock_quantity, unit_type, status, image) VALUES
(1, 'Apple', 'Fresh organic apples', 150.00, 20, 'kg', 'Available', 'images/apple.jpg'),
(1, 'Banana', 'Healthy ripe bananas', 80.00, 4, 'dozen', 'Available', 'images/banana.jpg'),
(2, 'Tomato', 'Farm picked tomatoes', 60.00, 0, 'kg', 'Out of Stock', 'images/tomato.jpg'),
(2, 'Potato', 'Fresh local potatoes', 50.00, 18, 'kg', 'Available', 'images/potato.jpg');

INSERT INTO customers (name, email, phone, address) VALUES
('Gaurav Thapa', 'gaurav@example.com', '9800000001', 'Kathmandu'),
('Sita Sharma', 'sita@example.com', '9800000002', 'Lalitpur');

-- User passwords must be created by the registration form because it uses password_hash().
-- Register a new customer from auth/register.php instead of inserting plain passwords here.

INSERT INTO orders (customer_id, total_amount, status) VALUES
(1, 380.00, 'Pending'),
(2, 250.00, 'Confirmed'),
(1, 150.00, 'Delivered');

INSERT INTO order_items (order_id, product_id, quantity, price) VALUES
(1, 1, 2, 150.00),
(1, 3, 1, 60.00),
(2, 4, 5, 50.00),
(3, 1, 1, 150.00);
