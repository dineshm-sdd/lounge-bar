<?php
/**
 * Register Custom Post Type: cocktails
 *
 * @package Garage_Custom_Theme
 */

function garage_register_cpt_cocktails()
{
	$labels = array(
		'name' => _x('cocktails', 'Post Type General Name', 'garage-theme'),
		'singular_name' => _x('cocktail', 'Post Type Singular Name', 'garage-theme'),
		'menu_name' => __('cocktails', 'garage-theme'),
		'all_items' => __('All cocktails', 'garage-theme'),
		'add_new_item' => __('Add New cocktail', 'garage-theme'),
		'add_new' => __('Add New', 'garage-theme'),
		'edit_item' => __('Edit cocktail', 'garage-theme'),
		'update_item' => __('Update cocktail', 'garage-theme'),
		'view_item' => __('View cocktail', 'garage-theme'),
		'search_items' => __('Search cocktail', 'garage-theme'),
	);
	$args = array(
		'label' => __('cocktail', 'garage-theme'),
		'labels' => $labels,
		'supports' => array('title', 'editor', 'thumbnail'),
		'hierarchical' => false,
		'public' => true,
		'show_ui' => true,
		'show_in_menu' => true,
		'menu_position' => 22,
		'menu_icon' => 'dashicons-car',
		'show_in_admin_bar' => true,
		'show_in_nav_menus' => true,
		'can_export' => true,
		'has_archive' => true,
		'exclude_from_search' => false,
		'publicly_queryable' => true,
		'capability_type' => 'post',
		'show_in_rest' => true,
	);
	register_post_type('cocktails', $args);
}
add_action('init', 'garage_register_cpt_cocktails', 0);
