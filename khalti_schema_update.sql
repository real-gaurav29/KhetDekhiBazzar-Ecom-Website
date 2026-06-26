ALTER TABLE orders
    ADD COLUMN khalti_pidx VARCHAR(100) DEFAULT NULL AFTER esewa_ref_id,
    ADD COLUMN khalti_ref_id VARCHAR(100) DEFAULT NULL AFTER khalti_pidx,
    ADD UNIQUE KEY unique_khalti_pidx (khalti_pidx);
