<?php
/**
 * Enqueue Scripts and Styles
 */

if ( ! defined( 'ABSPATH' ) ) {
	die;
}

/**
 * Enqueue Admin Assets
 */
function plugin_directory_admin_enqueue_assets( $hook ) {
	global $post;

	// Only load on business post type screens
	if ( $hook == 'post-new.php' || $hook == 'post.php' ) {
		if ( 'business' === $post->post_type ) {
			wp_enqueue_style( 'plugin-directory-admin-css', PLUGIN_DIRECTORY_URL . 'assets/css/admin.css', array(), '1.0.0' );
		}
	}
}
add_action( 'admin_enqueue_scripts', 'plugin_directory_admin_enqueue_assets' );

/**
 * Enqueue Frontend Assets
 */
function plugin_directory_frontend_enqueue_assets() {
	wp_enqueue_style( 'plugin-directory-style', PLUGIN_DIRECTORY_URL . 'assets/css/style.css', array(), '1.0.0' );
	wp_enqueue_script( 'plugin-directory-filter', PLUGIN_DIRECTORY_URL . 'assets/js/filter.js', array( 'jquery' ), '1.0.0', true );

	// Pass AJAX URL to script
	wp_localize_script( 'plugin-directory-filter', 'plugin_directory_ajax', array(
		'ajax_url' => admin_url( 'admin-ajax.php' ),
		'nonce'    => wp_create_nonce( 'plugin_directory_filter_nonce' )
	));
}
add_action( 'wp_enqueue_scripts', 'plugin_directory_frontend_enqueue_assets' );
