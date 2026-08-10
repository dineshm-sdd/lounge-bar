<?php

namespace Dfr\Fields;

class Text extends FieldBase {

	public function initialize() {
		$this->name     = 'text';
		$this->label    = 'Text';
		$this->category = 'basic';
		$this->defaults = array(
			'default_value' => '',
			'placeholder'   => '',
			'maxlength'     => '',
		);
	}

	public function render_field( array $field ) {
		$field = wp_parse_args( $field, $this->defaults );
		printf(
			'<input type="text" id="%s" name="%s" value="%s" placeholder="%s"%s />',
			esc_attr( $field['id'] ),
			esc_attr( $field['name'] ),
			esc_attr( $field['value'] ),
			esc_attr( $field['placeholder'] ),
			$field['maxlength'] !== '' ? ' maxlength="' . absint( $field['maxlength'] ) . '"' : ''
		);
	}
}
