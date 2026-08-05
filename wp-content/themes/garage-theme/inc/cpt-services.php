<?php
/**
 * Register Custom Post Type: Services
 *
 * @package Garage_Custom_Theme
 */

function garage_register_cpt_services() {
	$labels = array(
		'name'                  => _x( 'Services', 'Post Type General Name', 'garage-theme' ),
		'singular_name'         => _x( 'Service', 'Post Type Singular Name', 'garage-theme' ),
		'menu_name'             => __( 'Services', 'garage-theme' ),
		'name_admin_bar'        => __( 'Service', 'garage-theme' ),
		'archives'              => __( 'Service Archives', 'garage-theme' ),
		'attributes'            => __( 'Service Attributes', 'garage-theme' ),
		'parent_item_colon'     => __( 'Parent Service:', 'garage-theme' ),
		'all_items'             => __( 'All Services', 'garage-theme' ),
		'add_new_item'          => __( 'Add New Service', 'garage-theme' ),
		'add_new'               => __( 'Add New', 'garage-theme' ),
		'new_item'              => __( 'New Service', 'garage-theme' ),
		'edit_item'             => __( 'Edit Service', 'garage-theme' ),
		'update_item'           => __( 'Update Service', 'garage-theme' ),
		'view_item'             => __( 'View Service', 'garage-theme' ),
		'view_items'            => __( 'View Services', 'garage-theme' ),
		'search_items'          => __( 'Search Service', 'garage-theme' ),
		'not_found'             => __( 'Not found', 'garage-theme' ),
		'not_found_in_trash'    => __( 'Not found in Trash', 'garage-theme' ),
	);
	$args = array(
		'label'                 => __( 'Service', 'garage-theme' ),
		'description'           => __( 'Services provided by the garage', 'garage-theme' ),
		'labels'                => $labels,
		'supports'              => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
		'hierarchical'          => false,
		'public'                => true,
		'show_ui'               => true,
		'show_in_menu'          => true,
		'menu_position'         => 20,
		'menu_icon'             => 'dashicons-admin-tools',
		'show_in_admin_bar'     => true,
		'show_in_nav_menus'     => true,
		'can_export'            => true,
		'has_archive'           => true,
		'exclude_from_search'   => false,
		'publicly_queryable'    => true,
		'capability_type'       => 'post',
		'show_in_rest'          => true, // Enable Gutenberg/REST API
	);
	register_post_type( 'services', $args );
}
add_action( 'init', 'garage_register_cpt_services', 0 );
