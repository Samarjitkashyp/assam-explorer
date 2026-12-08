# Assam Explorer — WordPress Theme

Custom-built, high-performance WordPress theme for **Assam Explorer**, a regional travel and tourism platform focused on destinations, landmarks, cultural heritage, and curated itineraries across Assam and Northeast India.

[![WordPress](https://img.shields.io/badge/WordPress-6.0%2B-21759B?logo=wordpress&logoColor=white)](https://wordpress.org/)
[![PHP](https://img.shields.io/badge/PHP-7.4%2B-777BB4?logo=php&logoColor=white)](https://www.php.net/)
[![License](https://img.shields.io/badge/License-GPL--2.0%2B-blue.svg)](https://www.gnu.org/licenses/gpl-2.0.html)

---

## Table of Contents

- [Overview](#overview)
- [Key Features](#key-features)
- [Architecture & Directory Structure](#architecture--directory-structure)
- [Custom Post Types & Taxonomies](#custom-post-types--taxonomies)
- [Custom Admin Meta Boxes](#custom-admin-meta-boxes)
- [Design System](#design-system)
- [Contact Form 7 Integration](#contact-form-7-integration)
- [Local Development & Installation](#local-development--installation)
- [Coding Standards & Security](#coding-standards--security)
- [License](#license)

---

## Overview

`assamexplorer` is engineered with zero page-builder bloat, modular template-scoped CSS/JS loading, structured schema markup (`FAQPage` JSON-LD), and custom WP Admin repeaters/rich-text editors so content editors can manage rich destination guides and attraction pages natively inside WordPress.

---

## Key Features

- **Modular Asset Enqueueing** — Page- and CPT-specific stylesheets (`homepage.css`, `destinations.css`, `single-destination.css`, `single-attraction.css`, `about-us.css`) are conditionally enqueued only where needed.
- **Custom Post Types & Taxonomies** — Dedicated `destination` and `top_attraction` CPTs with `destination_category` and `attraction_category` taxonomies.
- **Custom Admin Experience** — Styled WP Admin meta boxes featuring:
  - Media Library multi-image gallery picker
  - Dynamic repeater rows with TinyMCE (`wp_editor`) rich text support (bold, lists, links)
  - Destination-to-Attraction relationship selector (`Related Top Attractions`)
- **Interactive Frontend Components** — Photo gallery lightbox modal, FAQ accordion with `FAQPage` JSON-LD structured data, and responsive attraction/destination carousels.
- **Contact Form 7 Ready** — Seamless `[contact-form-7]` rendering in the full-width Single Destination inquiry section with grid styling parity and automatic fallback.

---

## Architecture & Directory Structure

```text
assam-explorer/
├── assets/
│   ├── css/
│   │   ├── about-us.css             # About Us page styles
│   │   ├── destinations.css         # All Destinations & All Top Attractions archive grids
│   │   ├── header-footer.css        # Global header, navigation & footer styles
│   │   ├── homepage.css             # Front page & shared CTA/FAQ section styles
│   │   ├── single-attraction.css    # Single Top Attraction CPT layout & lightbox
│   │   └── single-destination.css   # Single Destination layout, itinerary & CF7 form grid
│   ├── images/                      # Theme imagery and icons
│   └── js/
│       └── main.js                  # Navigation, lightbox, FAQ accordion & carousel scripts
├── footer.php                       # Global footer template
├── front-page.php                   # Homepage template
├── functions.php                    # CPTs, taxonomies, meta boxes, enqueues & save handlers
├── header.php                       # Global header template
├── index.php                        # Fallback template
├── page-about-us.php                # About Us page template
├── page-destination-single.php      # Destination guide layout (used by single-destination.php)
├── page-destinations.php            # All Destinations listing template
├── page-top-attractions.php         # All Top Attractions listing template
├── single-destination.php           # Single Destination CPT entry point
├── single-top_attraction.php        # Single Top Attraction CPT template
└── style.css                        # Theme header, CSS custom properties & base resets
```

---

## Custom Post Types & Taxonomies

| Post Type | Slug | Taxonomy | Template |
| :--- | :--- | :--- | :--- |
| **Destinations** | `destination` | `destination_category` | `single-destination.php` → `page-destination-single.php` |
| **Top Attractions** | `top_attraction` | `attraction_category` | `single-top_attraction.php` |

Archive / Directory Page Templates:
- **All Destinations:** `page-destinations.php`
- **All Top Attractions:** `page-top-attractions.php`

---

## Custom Admin Meta Boxes

Registered in `functions.php` with nonce verification (`ae_save_destination_meta`) and proper sanitization (`sanitize_text_field`, `sanitize_textarea_field`, `wp_kses_post`, `absint`):

| Meta Box | Post Types | Stored Meta Keys |
| :--- | :--- | :--- |
| **Attraction Visitor Info** | `top_attraction` | `_ae_attr_timings`, `_ae_attr_best_time_day`, `_ae_attr_location` |
| **Related Top Attractions** | `destination` | `_ae_related_attraction_ids` |
| **Key Highlights (Repeater)** | `destination`, `top_attraction` | `_ae_highlights_list` |
| **Photo Gallery (Multiple Images)** | `destination`, `top_attraction` | `_ae_gallery_ids` |
| **Curated Itinerary — Day-by-Day** | `destination` | `_ae_itinerary_list` |
| **Weather & Seasons Guide** | `destination` | `_ae_seasons_list` |
| **Connectivity — How to Reach** | `destination`, `top_attraction` | `_ae_reach_air`, `_ae_reach_train`, `_ae_reach_road` |
| **Travel Help — FAQs** | `destination`, `top_attraction` | `_ae_faqs_list` |

---

## Design System

Core tokens defined in `style.css`:

| Token | Value | Usage |
| :--- | :--- | :--- |
| `--ae-primary` | `#046bd2` | Primary links & interactive brand accents |
| `--ae-primary-hover` | `#045cb4` | Hover state for primary actions |
| `--ae-dark` | `#1e293b` | Headings & dark UI surfaces |
| `--ae-text` | `#334155` | Body copy |
| `--ae-bg-light` | `#F0F5FA` | Section & input light surfaces |
| `--ae-font-sans` | `'Roboto', sans-serif` | Body & UI typography |
| `--ae-font-slab` | `'Roboto Slab', serif` | Display & section headings |

---

## Contact Form 7 Integration

The Single Destination inquiry section (`#ae-sdest-inquiry` in `page-destination-single.php`) automatically detects published **Contact Form 7** (`wpcf7_contact_form`) forms—prioritizing forms titled with `Destination`, `Trip`, or `Quote`—and renders `[contact-form-7]` inside `.ae-sdest-quote-card--full`.

Supported grid helper classes for CF7 form markup:
- `.ae-sdest-field-row.ae-sdest-field-row--4` (4-column desktop, 2-column tablet, 1-column mobile)
- `.ae-sdest-field-row.ae-sdest-field-row--3-wide` (3-column desktop, 2-column tablet, 1-column mobile)
- `.ae-sdest-field` (label + input/select/textarea stack)
- `class:ae-btn class:ae-btn-primary class:ae-sdest-quote-submit` (full-width primary submit button)

---

## Local Development & Installation

1. **Clone into WordPress themes directory:**
   ```bash
   cd wp-content/themes
   git clone https://github.com/Samarjitkashyp/assam-explorer.git assam-explorer
   ```
2. **Activate the theme:**
   - Go to **WP Admin → Appearance → Themes** and activate **assamexplorer**.
3. **Flush permalinks:**
   - Go to **WP Admin → Settings → Permalinks** and click **Save Changes** so CPT rewrite rules (`/destination/...`, `/top-attraction/...`) take effect.
4. **Syntax verification (PHP CLI):**
   ```bash
   php -l functions.php
   php -l page-destination-single.php
   php -l single-top_attraction.php
   ```

---

## Coding Standards & Security

- Direct file access protection (`if ( ! defined( 'ABSPATH' ) ) { exit; }`) across templates.
- Nonce verification and `current_user_can( 'edit_post', $post_id )` checks on all meta save handlers.
- Strict output escaping (`esc_html`, `esc_attr`, `esc_url`, `wp_kses_post`) throughout templates.

---

## License

This project is licensed under the **GNU General Public License v2 or later** — see [https://www.gnu.org/licenses/gpl-2.0.html](https://www.gnu.org/licenses/gpl-2.0.html).
