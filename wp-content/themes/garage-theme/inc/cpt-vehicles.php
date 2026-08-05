<?php
/**
 * Register Custom Post Type: Vehicles
 *
 * @package Garage_Custom_Theme
 */

function garage_register_cpt_vehicles() {
	$labels = array(
		'name'                  => _x( 'Vehicles', 'Post Type General Name', 'garage-theme' ),
		'singular_name'         => _x( 'Vehicle', 'Post Type Singular Name', 'garage-theme' ),
		'menu_name'             => __( 'Vehicles', 'garage-theme' ),
		'all_items'             => __( 'All Vehicles', 'garage-theme' ),
		'add_new_item'          => __( 'Add New Vehicle', 'garage-theme' ),
		'add_new'               => __( 'Add New', 'garage-theme' ),
		'edit_item'             => __( 'Edit Vehicle', 'garage-theme' ),
		'update_item'           => __( 'Update Vehicle', 'garage-theme' ),
		'view_item'             => __( 'View Vehicle', 'garage-theme' ),
		'search_items'          => __( 'Search Vehicle', 'garage-theme' ),
	);
	$args = array(
		'label'                 => __( 'Vehicle', 'garage-theme' ),
		'labels'                => $labels,
		'supports'              => array( 'title', 'editor', 'thumbnail' ),
		'hierarchical'          => false,
		'public'                => true,
		'show_ui'               => true,
		'show_in_menu'          => true,
		'menu_position'         => 22,
		'menu_icon'             => 'dashicons-car',
		'show_in_admin_bar'     => true,
		'show_in_nav_menus'     => true,
		'can_export'            => true,
		'has_archive'           => true,
		'exclude_from_search'   => false,
		'publicly_queryable'    => true,
		'capability_type'       => 'post',
		'show_in_rest'          => true,
	);
	register_post_type( 'vehicles', $args );
}
add_action( 'init', 'garage_register_cpt_vehicles', 0 );
