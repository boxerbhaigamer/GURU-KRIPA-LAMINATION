-- Add icon column to categories table
ALTER TABLE categories ADD COLUMN icon VARCHAR(50) DEFAULT 'fa-mobile-alt' AFTER description;

-- Update existing categories with appropriate icons
UPDATE categories SET icon = 'fa-mobile-alt' WHERE name LIKE '%Phone%' OR name LIKE '%Mobile%';
UPDATE categories SET icon = 'fa-battery-full' WHERE name LIKE '%Charger%' OR name LIKE '%Cable%' OR name LIKE '%Power%';
UPDATE categories SET icon = 'fa-shield-alt' WHERE name LIKE '%Case%' OR name LIKE '%Cover%' OR name LIKE '%Protection%';
UPDATE categories SET icon = 'fa-headphones' WHERE name LIKE '%Headphone%' OR name LIKE '%Earphone%' OR name LIKE '%Audio%';
UPDATE categories SET icon = 'fa-film' WHERE name LIKE '%Screen%' OR name LIKE '%Protector%' OR name LIKE '%Guard%';
UPDATE categories SET icon = 'fa-memory' WHERE name LIKE '%Memory%' OR name LIKE '%Storage%' OR name LIKE '%Card%';
UPDATE categories SET icon = 'fa-car-battery' WHERE name LIKE '%Battery%';
UPDATE categories SET icon = 'fa-plug' WHERE name LIKE '%Adapter%';
UPDATE categories SET icon = 'fa-microchip' WHERE name LIKE '%Accessory%' OR name LIKE '%Accessories%';
