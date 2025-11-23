# Suntsu Assessment Theme – Submission by Vikram Ramesh

This repository contains my completed take-home assessment.

The goal was to create a simple, clean, and responsive homepage layout and implement a small PHP data-filtering task within a custom WordPress theme.


## How to Install & Activate the Theme

1. Install WordPress locally (I used **LocalWP**, but any WP 5.8+ install works).

2. Download or clone this repository.

3. Copy the folder **suntsu-assessment-theme** from the repository into: `wp-content/themes/`

4. In the WordPress admin panel:
- Go to **Appearance → Themes**
- Activate **“Suntsu Assessment Theme”**

5. (Optional but recommended)  
Set a static homepage under:  
**Settings → Reading → “Your homepage displays” → A static page**  
The theme’s `front-page.php` will automatically render the custom layout.

You should now see a fully designed and functional homepage with all sections implemented, including the hero area, feature highlights, product grid, and dynamic product table.


## Files Modified

Below are the key theme files that were modified:

### **1. `front-page.php`**
- Built hero section
- Added an inline `<style>` block to dynamically load the hero background image using `get_template_directory_uri()`, ensuring the image path remains valid even when the theme folder name changes (e.g., GitHub ZIP downloads adding `-main`).  
- Added anchor link (Browse Products Button) to Product Highlights  
- Implemented Feature Cards
    - Feature cards intentionally show either 3 cards in a row or 1 card in a row, avoiding auto-fit/auto-fill for consistent UX
- Implemented Product Highlights grid
    - Product Highlights grid uses fixed breakpoints to show 3, 2, or 1 items per row for a consistent layout.
- Added dynamic table section  
- “In Stock” column now displays Yes/No using conditional logic rather than hardcoding
    - If a category has zero in-stock products, the section shows a clear “No in-stock products found for this category” message
- Added category dropdown + GET-based filtering 
- Category dropdown options are generated dynamically from the full product list 
- Dynamic table header updates based on the selected category   
- Ensured mobile responsive layout including stacked table cards

### **2. `functions.php`**
- Added static product data array `$suntsu_products`
- Added helper functions:  
- `suntsu_get_all_products()`  
- `suntsu_get_in_stock_products_by_category()`  
- `suntsu_get_all_categories()`
- Supplied dynamic categories to the dropdown via PHP

### **3. `assets/css/main.css`**
- Complete theme styling  
- Hero section with background image  
- Responsive feature grid
    - 3-column → 1-column layout enforced for UX consistency
- Responsive product highlights section
    - 3-column → 2-column → 1-column enforced, not auto-generated
- Improved table layout  
- Frozen header styling  
- Footer styling
- Added CSS Variables and cleaned up theme-wide consistency

### **4. `header.php`**
- Added Google Fonts link to load Montserrat

### **5. `assets/images/hero-bg.jpeg`**
- Created a new images folder inside assets/
- Added hero-bg.jpeg to use as the hero section background

No other WordPress theme files were modified.


## Time Spent

Total time spent: **~2.7 hours**

Breakdown:
- ~1.5 hours on layout (Task 1)
- ~40 minutes on PHP filtering logic (Task 2)
- ~10 minutes on responsiveness tweaks
- ~20 minutes writing README


## Assumptions & Tradeoffs

- **No AJAX** was used intentionally to keep the assessment clean and straightforward. The category dropdown triggers a full page reload using a simple **GET request** for reliability and clarity.

- The **product list** is stored **statically** in PHP for deterministic behavior, since no real database or API was expected for this take-home assignment.

- If a **selected category** has **zero in-stock** items, the table clearly displays a **fallback message**, ensuring predictable UX.

- **Category dropdown** is **automatically generated** from the full product list using a helper function, avoiding manual upkeep.

- CSS was intentionally kept simple, readable, and framework-free to keep the assessment lightweight and easy to evaluate.

- Used WordPress security best practice: `esc_html()` when rendering product data.


## Summary

This theme fulfills all requirements from the assessment:

- Clean, structured homepage
- Fully responsive layout
- Dynamic data filtering
- Table generated from filtered PHP data
- Clear code organization and commenting
