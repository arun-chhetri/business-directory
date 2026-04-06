<?php
/**
 * Plugin Name: Plugin Directory
 * Plugin URI: https://example.com/plugin-directory
 * Description: A lightweight custom Yellow Pages Business Directory for WordPress.
 * Version: 1.0.0
 * Author: Your Name
 * Author URI: https://example.com
 * Text Domain: plugin-directory
 * License: GPL2
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

// Define plugin constants
define( 'PLUGIN_DIRECTORY_PATH', plugin_dir_path( __FILE__ ) );
define( 'PLUGIN_DIRECTORY_URL', plugin_dir_url( __FILE__ ) );

// Include necessary files
require_once PLUGIN_DIRECTORY_PATH . 'includes/post-type.php';
require_once PLUGIN_DIRECTORY_PATH . 'includes/meta-fields.php';
require_once PLUGIN_DIRECTORY_PATH . 'includes/enqueue.php';
require_once PLUGIN_DIRECTORY_PATH . 'includes/shortcode.php';

// Initialization hooks
function plugin_directory_init() {
	// Any initialization code can go here
}
add_action( 'plugins_loaded', 'plugin_directory_init' );
