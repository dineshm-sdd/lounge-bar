# Garage Custom WordPress Theme

A 100% custom, from-scratch WordPress theme designed specifically for auto repair shops, garages, and mechanics.
Built following WordPress Coding Standards without the use of any page builders (No Elementor, Divi, WPBakery, etc).

## Features

- **100% Custom Built**: No starter themes, no heavy page builders.
- **Dynamic Content**: Uses Custom Post Types for Services, Cocktails, Team, Testimonials, and Gallery.
- **Theme Customizer Integration**: Change colors, typography, hero content, contact info, and social links natively through Appearance > Customize.
- **Custom Meta Boxes**: Native WP meta boxes for custom fields (no ACF dependency).
- **Fully Responsive**: Mobile-first grid and clean CSS.
- **Optimized**: Semantic HTML5, FontAwesome icons, minimal JS dependencies.

## Installation Guide

1. Download or copy the `garage-theme` folder.
2. Place it into your WordPress installation under `wp-content/themes/`.
3. Log in to your WordPress Admin Dashboard.
4. Go to **Appearance > Themes**.
5. Locate **Garage Custom Theme** and click **Activate**.

## Setup Instructions

### 1. Configure Permalinks
Go to **Settings > Permalinks** and ensure "Post name" is selected. Click Save Changes. This ensures all custom post types route correctly.

### 2. Set the Homepage
1. Go to **Pages > Add New**.
2. Title it "Home" and publish.
3. Go to **Settings > Reading**.
4. Under "Your homepage displays", choose "A static page".
5. Select the "Home" page you just created as the Homepage.
6. The `front-page.php` template will automatically take over and display all dynamic sections.

### 3. Add Content to Custom Post Types
Navigate through the new sidebar menus in WP Admin:
- **Services**: Add your garage services. Set a featured image, an icon class (e.g., `fas fa-wrench`), and a short description.
- **Cocktails**: Add cocktails for sale. Fill in the custom meta boxes for Brand, Model, Year, Price, Engine, etc.
- **Gallery**: Upload project images. Assign them to Gallery Categories.
- **Team**: Add mechanics. Fill in their position and social links.
- **Testimonials**: Add customer reviews and a rating out of 5.

### 4. Theme Customization
Go to **Appearance > Customize**:
- **Theme Colors**: Adjust the Primary (Red) and Secondary (Dark Blue) colors.
- **Hero Section**: Update the Homepage background image, headings, and button links.
- **Contact Information**: Set your address, phone, email, and business hours. These appear in the Topbar, Footer, and Contact Page.
- **Social Links**: Add URLs to your social media profiles.

### 5. Setup Menus & Widgets
- **Menus**: Create a Primary Menu and assign it to the "Primary Menu" location. Create a Footer Menu for bottom links.
- **Widgets**: Go to Appearance > Widgets. Populate Footer Column 1, 2, 3, and 4. If left blank, they fall back to theme defaults (Contact info, about text, etc).

## Development Notes
- **CSS Structure**: `assets/css/main.css` uses CSS variables and a minimal grid approach to stay lightweight.
- **JS Structure**: `assets/js/main.js` handles mobile menu, sticky header, smooth scrolling, and simple gallery filtering using jQuery (included in WP core).
- **Extensibility**: All sections in the homepage are modularized in `template-parts/sections/`. 

Enjoy your lightweight, blazing fast, 100% custom theme!
