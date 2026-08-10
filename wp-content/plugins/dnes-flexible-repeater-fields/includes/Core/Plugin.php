<?php

namespace Dfr\Core;

/**
 * The core plugin class.
 */
class Plugin {

	/**
	 * The hook loader.
	 *
	 * @var Loader
	 */
	protected $loader;

	/**
	 * Plugin version.
	 *
	 * @var string
	 */
	protected $version;

	/**
	 * Constructor. Set up hooks.
	 */
	public function __construct() {
		$this->version     = defined( 'DFR_VERSION' ) ? DFR_VERSION : '1.0.0';
		$this->loader      = new Loader();

		$this->set_locale();
		$this->define_admin_hooks();
		$this->define_public_hooks();
	}

	/**
	 * Set up i18n on plugins_loaded (already on plugins_loaded, so safe).
	 */
	private function set_locale() {
		$plugin_i18n = new I18n();
		$this->loader->add_action( 'init', $plugin_i18n, 'load_plugin_textdomain' );
	}

	/**
	 * Register admin hooks.
	 */
	private function define_admin_hooks() {
		// Register CPT early on init
		$post_type = new \Dfr\Admin\PostType();
		$this->loader->add_action( 'init', $post_type, 'register_field_group_cpt' );

		// Field Group builder (metaboxes on dfr_field_group CPT screen)
		$field_builder = new \Dfr\Admin\FieldGroupBuilder();
		$this->loader->add_action( 'add_meta_boxes_dfr_field_group', $field_builder, 'add_meta_boxes' );
		$this->loader->add_action( 'admin_enqueue_scripts',          $field_builder, 'enqueue_scripts' );
		$this->loader->add_action( 'save_post_dfr_field_group',      $field_builder, 'save_meta_box_data' );

		// Post editor – renders fields on standard post types
		$post_editor = new \Dfr\Admin\PostEditor();
		$this->loader->add_action( 'add_meta_boxes',        $post_editor, 'add_meta_boxes', 10, 2 );
		$this->loader->add_action( 'admin_enqueue_scripts', $post_editor, 'enqueue_scripts' );
		$this->loader->add_action( 'save_post',             $post_editor, 'save_post_data' );
	}

	/**
	 * Register public hooks.
	 */
	private function define_public_hooks() {
		// Nothing needed on front-end for MVP
	}

	/**
	 * Run the loader.
	 */
	public function run() {
		$this->loader->run();
	}
}
