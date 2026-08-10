<?php

namespace Dfr\Fields;

/**
 * Abstract base class for all field types.
 */
abstract class FieldBase {

	/** @var string Machine name (e.g. 'text') */
	public $name = '';

	/** @var string Human-readable label */
	public $label = '';

	/** @var string Category for grouping in the UI */
	public $category = 'basic';

	/** @var array Default settings for this field type */
	public $defaults = array();

	/**
	 * Constructor – calls initialize() so child classes set their own properties.
	 */
	public function __construct() {
		$this->initialize();
	}

	/**
	 * Set field properties (name, label, defaults, etc.).
	 * Must be implemented by every child class.
	 */
	abstract public function initialize();

	/**
	 * Render the HTML input for the post edit screen.
	 *
	 * @param array $field Merged field config + current value + id/name overrides.
	 */
	abstract public function render_field( array $field );

	/**
	 * Sanitize the raw POST value before saving to the database.
	 *
	 * @param mixed $value
	 * @param int   $post_id
	 * @param array $field
	 * @return mixed
	 */
	public function sanitize_value( $value, $post_id, array $field ) {
		return sanitize_text_field( $value );
	}

	/**
	 * Format a stored value for front-end output.
	 * Override in child classes where needed (e.g. textarea → wpautop).
	 *
	 * @param mixed $value
	 * @param int   $post_id
	 * @param array $field
	 * @return mixed
	 */
	public function format_value( $value, $post_id, array $field ) {
		return $value;
	}
}
