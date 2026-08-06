<?php
/**
 * Garage Custom Theme functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Garage_Custom_Theme
 */

if (!defined('GARAGE_THEME_VERSION')) {
    define('GARAGE_THEME_VERSION', '1.0.0');
}

if (!defined('GARAGE_THEME_DIR')) {
    define('GARAGE_THEME_DIR', get_template_directory());
}

if (!defined('GARAGE_THEME_URI')) {
    define('GARAGE_THEME_URI', get_template_directory_uri());
}

/**
 * 1. Enqueue scripts and styles.
 */
function garage_theme_scripts()
{
    // Bootstrap CSS
    wp_enqueue_style('bootstrap-css', 'https://cdn.jsdelivr.net/npm/bootstrap@5/dist/css/bootstrap.min.css', array(), null);
    // Main CSS
    wp_enqueue_style('garage-theme-style', GARAGE_THEME_URI . '/assets/css/main.css', array('bootstrap-css'), GARAGE_THEME_VERSION);

    // Bootstrap JS Bundle (includes Popper)
    wp_enqueue_script('bootstrap-js', 'https://cdn.jsdelivr.net/npm/bootstrap@5/dist/js/bootstrap.bundle.min.js', array(), null, true);
    
    // GLightbox CSS & JS (stable npm CDN)
    wp_enqueue_style('glightbox-css', 'https://cdn.jsdelivr.net/npm/glightbox@3.3.0/dist/css/glightbox.min.css', array(), '3.3.0');
    wp_enqueue_script('glightbox-js', 'https://cdn.jsdelivr.net/npm/glightbox@3.3.0/dist/js/glightbox.min.js', array(), '3.3.0', true);

    // Google Fonts: Playfair Display
    wp_enqueue_style('google-fonts', 'https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&display=swap', array(), null);

    // Main JS
    wp_enqueue_script('garage-theme-scripts', GARAGE_THEME_URI . '/assets/js/main.js', array('jquery', 'bootstrap-js', 'glightbox-js'), GARAGE_THEME_VERSION, true);

    if (is_singular() && comments_open() && get_option('thread_comments')) {
        wp_enqueue_script('comment-reply');
    }
}
add_action('wp_enqueue_scripts', 'garage_theme_scripts');

/**
 * 2. Require core setup files
 */
require_once GARAGE_THEME_DIR . '/inc/setup.php';
require_once GARAGE_THEME_DIR . '/inc/customizer.php';
require_once GARAGE_THEME_DIR . '/inc/meta-boxes.php';

/**
 * 3. Require Custom Post Types
 */
require_once GARAGE_THEME_DIR . '/inc/cpt-services.php';
require_once GARAGE_THEME_DIR . '/inc/cpt-gallery.php';
require_once GARAGE_THEME_DIR . '/inc/cpt-cocktails.php';
require_once GARAGE_THEME_DIR . '/inc/cpt-team.php';
require_once GARAGE_THEME_DIR . '/inc/cpt-testimonials.php';

/**
 * 4. Require ACF Fields (if plugin is active)
 */
require_once GARAGE_THEME_DIR . '/inc/acf-fields.php';

/**
 * Security: Remove WP Version for security
 */
remove_action('wp_head', 'wp_generator');
add_filter('the_generator', '__return_empty_string');
