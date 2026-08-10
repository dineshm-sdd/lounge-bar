<?php

namespace Dfr\Fields;

class Number extends FieldBase {

	public function initialize() {
		$this->name     = 'number';
		$this->label    = 'Number';
		$this->category = 'basic';
		$this->defaults = array(
			'default_value' => '',
			'placeholder'   => '',
			'min'           => '',
			'max'           => '',
			'step'          => '',
		);
	}

	public function render_field( array $field ) {
		$field = wp_parse_args( $field, $this->defaults );
		$atts  = array(
			'type'  => 'number',
			'id'    => $field['id'],
			'name'  => $field['name'],
			'value' => $field['value'],
		);
		foreach ( array( 'placeholder', 'min', 'max', 'step' ) as $opt ) {
			if ( $field[ $opt ] !== '' ) {
				$atts[ $opt ] = $field[ $opt ];
			}
		}
		$atts_str = '';
		foreach ( $atts as $k => $v ) {
			$atts_str .= ' ' . esc_attr( $k ) . '="' . esc_attr( $v ) . '"';
		}
		echo '<input' . $atts_str . ' />';
	}

	public function sanitize_value( $value, $post_id, array $field ) {
		if ( '' === $value ) return '';
		return is_numeric( $value ) ? floatval( $value ) : '';
	}
}
