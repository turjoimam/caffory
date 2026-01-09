-- Add payment details columns to orders table
-- Run this script in your database to fix the payment columns

ALTER TABLE orders 
ADD COLUMN payment_number VARCHAR(20) NULL AFTER payment_method,
ADD COLUMN transaction_id VARCHAR(50) NULL AFTER payment_number;

-- Add indexes for better performance
CREATE INDEX idx_orders_payment_number ON orders(payment_number);
CREATE INDEX idx_orders_transaction_id ON orders(transaction_id);
