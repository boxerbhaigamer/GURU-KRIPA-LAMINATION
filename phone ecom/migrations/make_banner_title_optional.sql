-- Migration: Make Banner Title Optional
-- Date: 2025-10-28
-- Description: Allows banners to be created without a title

-- Modify the banners table to make title optional
ALTER TABLE banners 
MODIFY COLUMN title VARCHAR(255) NULL;

-- Note: This will allow existing and new banners to have NULL titles
-- The banner will still display properly with just an image
