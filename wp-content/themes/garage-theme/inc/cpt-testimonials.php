<?php
/**
 * Register Custom Post Type: Testimonials
 *
 * @package Garage_Custom_Theme
 */

function garage_register_cpt_testimonials() {
	$labels = array(
		'name'                  => _x( 'Testimonials', 'Post Type General Name', 'garage-theme' ),
		'singular_name'         => _x( 'Testimonial', 'Post Type Singular Name', 'garage-theme' ),
		'menu_name'             => __( 'Testimonials', 'garage-theme' ),
		'all_items'             => __( 'All Testimonials', 'garage-theme' ),
		'add_new_item'          => __( 'Add New Testimonial', 'garage-theme' ),
		'add_new'               => __( 'Add New', 'garage-theme' ),
		'edit_item'             => __( 'Edit Testimonial', 'garage-theme' ),
		'update_item'           => __( 'Update Testimonial', 'garage-theme' ),
		'view_item'             => __( 'View Testimonial', 'garage-theme' ),
		'search_items'          => __( 'Search Testimonials', 'garage-theme' ),
	);
	$args = array(
		'label'                 => __( 'Testimonial', 'garage-theme' ),
		'labels'                => $labels,
		'supports'              => array( 'title', 'editor', 'thumbnail' ), // Editor for review text, title for name
		'hierarchical'          => false,
		'public'                => true,
		'show_ui'               => true,
		'show_in_menu'          => true,
		'menu_position'         => 24,
		'menu_icon'             => 'dashicons-testimonial',
		'show_in_admin_bar'     => true,
		'show_in_nav_menus'     => false,
		'can_export'            => true,
		'has_archive'           => false,
		'exclude_from_search'   => true,
		'publicly_queryable'    => false, // Mostly used just via shortcodes or page templates
		'capability_type'       => 'post',
		'show_in_rest'          => true,
	);
	register_post_type( 'testimonials', $args );
}
add_action( 'init', 'garage_register_cpt_testimonials', 0 );
