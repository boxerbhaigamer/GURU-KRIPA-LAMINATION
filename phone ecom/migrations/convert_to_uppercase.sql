-- Migration to convert existing product names, categories, and phone models to uppercase
-- Run this after the initial database setup to convert existing data

USE phone_ecommerce;

-- Update existing product names to uppercase
UPDATE products SET name = UPPER(name);

-- Update existing category names to uppercase
UPDATE categories SET name = UPPER(name);

-- Update existing phone model brands and names to uppercase
UPDATE phone_models SET brand = UPPER(brand), model_name = UPPER(model_name);

-- Update existing repair request phone brands and models to uppercase
UPDATE repair_requests SET phone_brand = UPPER(phone_brand), phone_model = UPPER(phone_model);
