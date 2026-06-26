USE fresh_ecom;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    phone VARCHAR(40) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('consumer', 'seller') NOT NULL DEFAULT 'consumer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

ALTER TABLE users
    ADD COLUMN IF NOT EXISTS role ENUM('consumer', 'seller') NOT NULL DEFAULT 'consumer' AFTER password;

ALTER TABLE products
    ADD COLUMN IF NOT EXISTS seller_id INT NULL AFTER id;
