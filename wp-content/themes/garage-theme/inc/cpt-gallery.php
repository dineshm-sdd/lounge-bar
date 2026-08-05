<?php
/**
 * Register Custom Post Type: Gallery and Taxonomy: Gallery Category
 *
 * @package Garage_Custom_Theme
 */

function garage_register_cpt_gallery() {
	$labels = array(
		'name'                  => _x( 'Gallery', 'Post Type General Name', 'garage-theme' ),
		'singular_name'         => _x( 'Gallery Item', 'Post Type Singular Name', 'garage-theme' ),
		'menu_name'             => __( 'Gallery', 'garage-theme' ),
		'all_items'             => __( 'All Gallery Items', 'garage-theme' ),
		'add_new_item'          => __( 'Add New Gallery Item', 'garage-theme' ),
		'add_new'               => __( 'Add New', 'garage-theme' ),
		'edit_item'             => __( 'Edit Gallery Item', 'garage-theme' ),
		'update_item'           => __( 'Update Gallery Item', 'garage-theme' ),
		'view_item'             => __( 'View Gallery Item', 'garage-theme' ),
		'search_items'          => __( 'Search Gallery', 'garage-theme' ),
	);
	$args = array(
		'label'                 => __( 'Gallery', 'garage-theme' ),
		'labels'                => $labels,
		'supports'              => array( 'title', 'thumbnail' ),
		'hierarchical'          => false,
		'public'                => true,
		'show_ui'               => true,
		'show_in_menu'          => true,
		'menu_position'         => 21,
		'menu_icon'             => 'dashicons-format-gallery',
		'show_in_admin_bar'     => true,
		'show_in_nav_menus'     => true,
		'can_export'            => true,
		'has_archive'           => true,
		'exclude_from_search'   => false,
		'publicly_queryable'    => true,
		'capability_type'       => 'post',
		'show_in_rest'          => true,
	);
	register_post_type( 'gallery', $args );

	// Register Taxonomy
	$tax_labels = array(
		'name'                       => _x( 'Gallery Categories', 'Taxonomy General Name', 'garage-theme' ),
		'singular_name'              => _x( 'Gallery Category', 'Taxonomy Singular Name', 'garage-theme' ),
		'menu_name'                  => __( 'Categories', 'garage-theme' ),
		'all_items'                  => __( 'All Categories', 'garage-theme' ),
		'parent_item'                => __( 'Parent Category', 'garage-theme' ),
		'parent_item_colon'          => __( 'Parent Category:', 'garage-theme' ),
		'new_item_name'              => __( 'New Category Name', 'garage-theme' ),
		'add_new_item'               => __( 'Add New Category', 'garage-theme' ),
		'edit_item'                  => __( 'Edit Category', 'garage-theme' ),
		'update_item'                => __( 'Update Category', 'garage-theme' ),
		'view_item'                  => __( 'View Category', 'garage-theme' ),
		'separate_items_with_commas' => __( 'Separate categories with commas', 'garage-theme' ),
		'add_or_remove_items'        => __( 'Add or remove categories', 'garage-theme' ),
		'choose_from_most_used'      => __( 'Choose from the most used', 'garage-theme' ),
		'popular_items'              => __( 'Popular Categories', 'garage-theme' ),
		'search_items'               => __( 'Search Categories', 'garage-theme' ),
		'not_found'                  => __( 'Not Found', 'garage-theme' ),
		'no_terms'                   => __( 'No categories', 'garage-theme' ),
		'items_list'                 => __( 'Categories list', 'garage-theme' ),
		'items_list_navigation'      => __( 'Categories list navigation', 'garage-theme' ),
	);
	$tax_args = array(
		'labels'                     => $tax_labels,
		'hierarchical'               => true,
		'public'                     => true,
		'show_ui'                    => true,
		'show_admin_column'          => true,
		'show_in_nav_menus'          => true,
		'show_tagcloud'              => true,
		'show_in_rest'               => true,
	);
	register_taxonomy( 'gallery_category', array( 'gallery' ), $tax_args );
}
add_action( 'init', 'garage_register_cpt_gallery', 0 );
