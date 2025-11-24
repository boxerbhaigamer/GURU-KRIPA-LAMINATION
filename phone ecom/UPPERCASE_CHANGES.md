# Uppercase Conversion Changes

## Overview
All product-related text inputs are now automatically converted to uppercase for consistency and case-insensitive searching.

## Changes Made

### 1. Product Management
- **Product Names**: Automatically converted to uppercase when adding or editing products
- **Files Modified**:
  - `admin/add-product.php` - Product name converted to uppercase on creation
  - `admin/edit-product.php` - Product name converted to uppercase on update

### 2. Phone Models
- **Brand Names**: Automatically converted to uppercase
- **Model Names**: Automatically converted to uppercase
- **New Feature**: Admin can now add phone models on-the-fly when adding products
- **Files Modified**:
  - `admin/add-product.php` - Added modal and AJAX handler for quick model addition
  - All new models are stored in uppercase

### 3. Categories
- **Category Names**: Automatically converted to uppercase
- **Files Modified**:
  - `admin/categories.php` - Category names converted to uppercase
  - `database.sql` - Default categories now in uppercase

### 4. Search Functionality
- **Search Queries**: Converted to uppercase for case-insensitive matching
- **Files Modified**:
  - `search.php` - Search queries converted to uppercase
  - `ajax/search-suggestions.php` - Suggestion queries converted to uppercase

### 5. Repair Requests
- **Phone Brand**: Automatically converted to uppercase
- **Phone Model**: Automatically converted to uppercase
- **Files Modified**:
  - `book-repair.php` - Repair request phone info converted to uppercase

### 6. Database Changes
- **Initial State**: Phone models list is now empty by default
- **Migration File**: Created `migrations/convert_to_uppercase.sql` to convert existing data
- **Files Modified**:
  - `database.sql` - Commented out sample phone models, updated category names to uppercase

## How to Use

### For Fresh Installation
1. Run `database.sql` - Categories will be in uppercase, phone models will be empty
2. Admin can add phone models as needed through the product addition interface

### For Existing Installation
1. Run `migrations/convert_to_uppercase.sql` to convert existing data to uppercase
2. All future entries will automatically be uppercase

### Adding Phone Models
When adding or editing a product:
1. Use the search box to find existing models by typing brand or model name
2. Click "ADD MODEL" button below the search box to add a new model
3. A popup will appear - enter brand and model name (auto-converted to uppercase)
4. The new model is immediately available and auto-selected in the search box

## Benefits
- **Case-Insensitive Search**: Users can search with any case combination
- **Data Consistency**: All product-related data stored in consistent format
- **Better UX**: No duplicate entries due to case differences
- **Easy Management**: Admin can add models on-the-fly without leaving the product page
