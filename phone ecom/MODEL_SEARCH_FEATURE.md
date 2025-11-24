# Phone Model Search Feature

## Overview
Added a search box above the phone model dropdown for quick filtering.

## How It Works

### User Experience

1. **Type to Search**
   - Type any part of brand or model name
   - Results filter in real-time
   - Case-insensitive search

2. **Select Model**
   - Click on filtered model
   - Page refreshes with filtered products
   - Search box clears automatically

3. **Clear Search**
   - Delete text to see all models again
   - Or select a model to clear

## Examples

### Search: "apple"
```
Phone Model
┌─────────────────────────────┐
│ apple                       │
├─────────────────────────────┤
│ All Models                  │
│ APPLE - IPHONE 15           │
│ APPLE - IPHONE 15 PRO       │
│ APPLE - IPHONE 14           │
└─────────────────────────────┘
```

### Search: "galaxy"
```
Phone Model
┌─────────────────────────────┐
│ galaxy                      │
├─────────────────────────────┤
│ All Models                  │
│ SAMSUNG - GALAXY S24        │
│ SAMSUNG - GALAXY S23        │
└─────────────────────────────┘
```

### Search: "15"
```
Phone Model
┌─────────────────────────────┐
│ 15                          │
├─────────────────────────────┤
│ All Models                  │
│ APPLE - IPHONE 15           │
│ APPLE - IPHONE 15 PRO       │
└─────────────────────────────┘
```

## Features

✅ **Real-time Filtering**: Results update as you type
✅ **Case-Insensitive**: Works with any case
✅ **Partial Match**: Finds models with any part of the search term
✅ **Auto-Clear**: Search clears when model is selected
✅ **Always Shows "All Models"**: Option always visible
✅ **Visible List**: Shows 8 models at once (scrollable)

## Technical Details

### HTML Structure
```html
<!-- Search Input -->
<input type="text" id="modelSearchBox" 
       class="form-control mb-2" 
       placeholder="Search models..." 
       autocomplete="off">

<!-- Select Dropdown -->
<select name="model" id="modelSelect" 
        class="form-select" 
        onchange="this.form.submit()" 
        size="8">
    <option value="">All Models</option>
    <option value="slug" data-search="apple iphone 15">
        APPLE - IPHONE 15
    </option>
</select>
```

### JavaScript Logic
```javascript
searchBox.addEventListener('input', function() {
    const searchTerm = this.value.toLowerCase().trim();
    
    allOptions.forEach(option => {
        const searchData = option.getAttribute('data-search') || '';
        if (searchData.includes(searchTerm) || option.value === '') {
            option.style.display = ''; // Show
        } else {
            option.style.display = 'none'; // Hide
        }
    });
});
```

### Data Attribute
Each option has `data-search` with lowercase brand + model:
```html
data-search="apple iphone 15"
data-search="samsung galaxy s24"
data-search="google pixel 8"
```

## Benefits

### For Users
- **Faster**: Find models quickly without scrolling
- **Easier**: Just type instead of browsing
- **Intuitive**: Works like search everywhere else

### For Developers
- **Simple**: Minimal JavaScript code
- **Performant**: Client-side filtering (no server calls)
- **Maintainable**: Easy to understand and modify

## Browser Compatibility

✅ Works on all modern browsers:
- Chrome/Edge
- Firefox
- Safari
- Mobile browsers

## File Modified

**`products.php`**
- Added search input box
- Added `data-search` attribute to options
- Added JavaScript for filtering
- Changed select to `size="8"` for visibility

---

**Result:** Users can now quickly search through phone models instead of scrolling through a long list!
