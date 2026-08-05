<?php
/**
 * Register Custom Post Type: Team
 *
 * @package Garage_Custom_Theme
 */

function garage_register_cpt_team() {
	$labels = array(
		'name'                  => _x( 'Team', 'Post Type General Name', 'garage-theme' ),
		'singular_name'         => _x( 'Team Member', 'Post Type Singular Name', 'garage-theme' ),
		'menu_name'             => __( 'Team', 'garage-theme' ),
		'all_items'             => __( 'All Team Members', 'garage-theme' ),
		'add_new_item'          => __( 'Add New Team Member', 'garage-theme' ),
		'add_new'               => __( 'Add New', 'garage-theme' ),
		'edit_item'             => __( 'Edit Team Member', 'garage-theme' ),
		'update_item'           => __( 'Update Team Member', 'garage-theme' ),
		'view_item'             => __( 'View Team Member', 'garage-theme' ),
		'search_items'          => __( 'Search Team Member', 'garage-theme' ),
	);
	$args = array(
		'label'                 => __( 'Team Member', 'garage-theme' ),
		'labels'                => $labels,
		'supports'              => array( 'title', 'editor', 'thumbnail' ),
		'hierarchical'          => false,
		'public'                => true,
		'show_ui'               => true,
		'show_in_menu'          => true,
		'menu_position'         => 23,
		'menu_icon'             => 'dashicons-groups',
		'show_in_admin_bar'     => true,
		'show_in_nav_menus'     => true,
		'can_export'            => true,
		'has_archive'           => false,
		'exclude_from_search'   => true,
		'publicly_queryable'    => true,
		'capability_type'       => 'post',
		'show_in_rest'          => true,
	);
	register_post_type( 'team', $args );
}
add_action( 'init', 'garage_register_cpt_team', 0 );
