<?php

namespace Dfr\Fields;

/**
 * Registry for all registered field types.
 */
class FieldRegistry {

	/**
	 * Registered field instances keyed by type name.
	 *
	 * @var FieldBase[]
	 */
	private $fields = array();

	/**
	 * Constructor – register core fields.
	 */
	public function __construct() {
		$this->register_field( new Text() );
		$this->register_field( new Textarea() );
		$this->register_field( new Number() );
		$this->register_field( new Repeater() );

		/**
		 * Allow third-party plugins to register custom field types.
		 *
		 * @param FieldRegistry $this
		 */
		do_action( 'dfr_register_fields', $this );
	}

	/**
	 * Register a field type instance.
	 *
	 * @param FieldBase $instance
	 */
	public function register_field( FieldBase $instance ) {
		$this->fields[ $instance->name ] = $instance;
	}

	/**
	 * Retrieve a field instance by type name.
	 *
	 * @param string $name
	 * @return FieldBase|false
	 */
	public function get_field( $name ) {
		return isset( $this->fields[ $name ] ) ? $this->fields[ $name ] : false;
	}

	/**
	 * Get all registered field instances.
	 *
	 * @return FieldBase[]
	 */
	public function get_all() {
		return $this->fields;
	}
}
