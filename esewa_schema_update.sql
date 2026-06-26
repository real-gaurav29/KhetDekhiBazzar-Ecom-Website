ALTER TABLE orders
    MODIFY status ENUM('Pending Payment', 'Pending', 'Confirmed', 'Out for Delivery', 'Delivered', 'Cancelled') NOT NULL DEFAULT 'Pending',
    ADD COLUMN payment_method VARCHAR(30) NOT NULL DEFAULT 'COD' AFTER status,
    ADD COLUMN payment_status VARCHAR(40) NOT NULL DEFAULT 'Unpaid' AFTER payment_method,
    ADD COLUMN transaction_uuid VARCHAR(80) DEFAULT NULL AFTER payment_status,
    ADD COLUMN esewa_ref_id VARCHAR(80) DEFAULT NULL AFTER transaction_uuid,
    ADD UNIQUE KEY unique_transaction_uuid (transaction_uuid);
