<?php
/**
 * Register Custom Post Type: Business
 */

if ( ! defined( 'ABSPATH' ) ) {
	die;
}

function plugin_directory_register_post_type() {
	$labels = array(
		'name'               => _x( 'Businesses', 'post type general name', 'plugin-directory' ),
		'singular_name'      => _x( 'Business', 'post type singular name', 'plugin-directory' ),
		'menu_name'          => _x( 'Businesses', 'admin menu', 'plugin-directory' ),
		'name_admin_bar'     => _x( 'Business', 'add new on admin bar', 'plugin-directory' ),
		'add_new'            => _x( 'Add New Business', 'business', 'plugin-directory' ),
		'add_new_item'       => __( 'Add New Business', 'plugin-directory' ),
		'new_item'           => __( 'New Business', 'plugin-directory' ),
		'edit_item'          => __( 'Edit Business', 'plugin-directory' ),
		'view_item'          => __( 'View Business', 'plugin-directory' ),
		'all_items'          => __( 'All Businesses', 'plugin-directory' ),
		'search_items'       => __( 'Search Businesses', 'plugin-directory' ),
		'parent_item_colon'  => __( 'Parent Business:', 'plugin-directory' ),
		'not_found'          => __( 'No businesses found.', 'plugin-directory' ),
		'not_found_in_trash' => __( 'No businesses found in Trash.', 'plugin-directory' ),
	);

	$args = array(
		'labels'             => $labels,
		'public'             => true,
		'publicly_queryable' => true,
		'show_ui'            => true,
		'show_in_menu'       => true,
		'query_var'          => true,
		'rewrite'            => array( 'slug' => 'business' ),
		'capability_type'    => 'post',
		'has_archive'        => true,
		'hierarchical'       => false,
		'menu_position'      => 5,
		'menu_icon'          => 'dashicons-store',
		'supports'           => array( 'title', 'editor', 'thumbnail' ),
		'show_in_rest'       => true,
	);

	register_post_type( 'business', $args );
}
add_action( 'init', 'plugin_directory_register_post_type' );
