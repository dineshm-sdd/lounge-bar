<?php

namespace Dfr\Fields;

class Textarea extends FieldBase {

	public function initialize() {
		$this->name     = 'textarea';
		$this->label    = 'Textarea';
		$this->category = 'basic';
		$this->defaults = array(
			'default_value' => '',
			'placeholder'   => '',
			'maxlength'     => '',
			'rows'          => 6,
			'new_lines'     => 'wpautop',
		);
	}

	public function render_field( array $field ) {
		$field = wp_parse_args( $field, $this->defaults );
		printf(
			'<textarea id="%s" name="%s" placeholder="%s" rows="%d"%s>%s</textarea>',
			esc_attr( $field['id'] ),
			esc_attr( $field['name'] ),
			esc_attr( $field['placeholder'] ),
			absint( $field['rows'] ),
			$field['maxlength'] !== '' ? ' maxlength="' . absint( $field['maxlength'] ) . '"' : '',
			esc_textarea( $field['value'] )
		);
	}

	public function sanitize_value( $value, $post_id, array $field ) {
		return sanitize_textarea_field( $value );
	}

	public function format_value( $value, $post_id, array $field ) {
		$field = wp_parse_args( $field, $this->defaults );
		if ( 'wpautop' === $field['new_lines'] ) {
			return wpautop( $value );
		}
		if ( 'br' === $field['new_lines'] ) {
			return nl2br( $value );
		}
		return $value;
	}
}
