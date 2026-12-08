# Assam Explorer — WordPress Theme

Custom WordPress theme for **Assam Explorer** — showcasing Assam destinations, top attractions, curated itineraries, and travel inquiries.

## Stack & Requirements
- **WordPress:** 6.0+ (Tested up to 6.7)
- **PHP:** 7.4+
- **License:** GPL-2.0+

## Key Structure
- **CPTs & Taxonomies (`functions.php`):**
  - `destination` (`destination_category`) → `single-destination.php` / `page-destination-single.php`
  - `top_attraction` (`attraction_category`) → `single-top_attraction.php`
- **Archive Pages:** `page-destinations.php`, `page-top-attractions.php`, `page-about-us.php`, `front-page.php`
- **Assets (`assets/`):** Conditional CSS (`homepage.css`, `destinations.css`, `single-destination.css`, `single-attraction.css`, `about-us.css`, `header-footer.css`) & `assets/js/main.js`
- **Inquiry Form:** Contact Form 7 (`[contact-form-7]`) integrated in `#ae-sdest-inquiry` (`page-destination-single.php`)

## Quick Setup
1. Clone into `wp-content/themes/assam-explorer` and activate **assamexplorer** in **WP Admin → Appearance → Themes**.
2. Go to **WP Admin → Settings → Permalinks** and click **Save Changes** to flush CPT rewrite rules.
3. For Destination inquiries, create a form in **Contact Form 7** and save — it auto-renders on Single Destination pages.
