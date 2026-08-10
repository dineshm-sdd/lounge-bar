<?php
/**
 * Plugin Name:       DNes Flexible Repeater Fields
 * Description:       A powerful, lightweight, and modular alternative to ACF Pro for creating repeater fields and custom field groups.
 * Version:           1.0.1
 * Author:            Dinesh Mamgain
 * Text Domain:       dfr-fields
 * Domain Path:       /languages
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

// Plugin constants.
define( 'DFR_VERSION', '1.0.1' );
define( 'DFR_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'DFR_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'DFR_PLUGIN_BASENAME', plugin_basename( __FILE__ ) );

/**
 * Custom PSR-4 Autoloader.
 * Maps Dfr\ namespace to the /includes directory.
 */
spl_autoload_register( function ( $class ) {
	$prefix   = 'Dfr\\';
	$base_dir = DFR_PLUGIN_DIR . 'includes/';
	$len      = strlen( $prefix );

	if ( strncmp( $prefix, $class, $len ) !== 0 ) {
		return;
	}

	$relative_class = substr( $class, $len );
	$file           = $base_dir . str_replace( '\\', '/', $relative_class ) . '.php';

	if ( file_exists( $file ) ) {
		require $file;
	}
} );

/**
 * Include global API helper functions available to theme developers.
 */
require_once DFR_PLUGIN_DIR . 'api/api-helpers.php';

/**
 * Initialise and run the plugin on the 'plugins_loaded' hook.
 * This ensures WordPress is fully set up before we start.
 */
add_action( 'plugins_loaded', function () {
	$plugin = new Dfr\Core\Plugin();
	$plugin->run();
} );
