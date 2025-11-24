-- Migration: Add Razorpay Payment Columns
-- Date: 2025-10-28
-- Description: Add columns to store Razorpay payment details

-- Add Razorpay columns to orders table
ALTER TABLE orders 
ADD COLUMN razorpay_order_id VARCHAR(100) AFTER id,
ADD COLUMN razorpay_payment_id VARCHAR(100) AFTER razorpay_order_id,
ADD COLUMN razorpay_signature VARCHAR(255) AFTER razorpay_payment_id,
ADD COLUMN payment_method VARCHAR(50) DEFAULT 'razorpay' AFTER payment_status;

-- Add index for faster lookups
CREATE INDEX idx_razorpay_order_id ON orders(razorpay_order_id);
CREATE INDEX idx_razorpay_payment_id ON orders(razorpay_payment_id);

-- Note: Run this migration after setting up Razorpay
