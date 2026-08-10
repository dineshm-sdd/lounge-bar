<?php

namespace Dfr\Admin;

/**
 * Registers the Custom Post Types for the plugin.
 */
class PostType {

	/**
	 * Register the dfr_field_group custom post type.
	 */
	public function register_field_group_cpt() {
		$labels = array(
			'name'                  => _x( 'Field Groups', 'Post Type General Name', 'dfr-fields' ),
			'singular_name'         => _x( 'Field Group', 'Post Type Singular Name', 'dfr-fields' ),
			'menu_name'             => __( 'Field Groups', 'dfr-fields' ),
			'name_admin_bar'        => __( 'Field Group', 'dfr-fields' ),
			'archives'              => __( 'Field Group Archives', 'dfr-fields' ),
			'attributes'            => __( 'Field Group Attributes', 'dfr-fields' ),
			'parent_item_colon'     => __( 'Parent Field Group:', 'dfr-fields' ),
			'all_items'             => __( 'All Field Groups', 'dfr-fields' ),
			'add_new_item'          => __( 'Add New Field Group', 'dfr-fields' ),
			'add_new'               => __( 'Add New', 'dfr-fields' ),
			'new_item'              => __( 'New Field Group', 'dfr-fields' ),
			'edit_item'             => __( 'Edit Field Group', 'dfr-fields' ),
			'update_item'           => __( 'Update Field Group', 'dfr-fields' ),
			'view_item'             => __( 'View Field Group', 'dfr-fields' ),
			'view_items'            => __( 'View Field Groups', 'dfr-fields' ),
			'search_items'          => __( 'Search Field Group', 'dfr-fields' ),
			'not_found'             => __( 'Not found', 'dfr-fields' ),
			'not_found_in_trash'    => __( 'Not found in Trash', 'dfr-fields' ),
		);
		$args = array(
			'label'                 => __( 'Field Group', 'dfr-fields' ),
			'description'           => __( 'Custom fields and repeater groups.', 'dfr-fields' ),
			'labels'                => $labels,
			'supports'              => array( 'title' ),
			'hierarchical'          => false,
			'public'                => false,
			'show_ui'               => true,
			'show_in_menu'          => true,
			'menu_position'         => 80,
			'menu_icon'             => 'dashicons-menu-alt',
			'show_in_admin_bar'     => true,
			'show_in_nav_menus'     => false,
			'can_export'            => true,
			'has_archive'           => false,
			'exclude_from_search'   => true,
			'publicly_queryable'    => false,
			'capability_type'       => 'post',
			'show_in_rest'          => true,
		);
		register_post_type( 'dfr_field_group', $args );
	}
}
