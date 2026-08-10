<?php

/**
 * Public API Helper Functions
 * 
 * These functions are meant to be used by theme developers to retrieve
 * and display data saved by the DNes Flexible Repeater Fields plugin.
 */

if ( ! function_exists( 'dfr_get_field' ) ) {
	/**
	 * Retrieves the value of a specific field.
	 *
	 * @param string $field_name The name of the field to retrieve.
	 * @param int|string $post_id Optional. The post ID. Defaults to current post.
	 * @param bool $format_value Optional. Whether to apply formatting logic. Defaults to true.
	 * @return mixed The field value.
	 */
	function dfr_get_field( $field_name, $post_id = false, $format_value = true ) {
		if ( ! $post_id ) {
			$post_id = get_the_ID();
		}
        
        // This is a stub. Real implementation will follow in later phases.
		return get_post_meta( $post_id, $field_name, true );
	}
}

if ( ! function_exists( 'dfr_the_field' ) ) {
	/**
	 * Displays the value of a specific field.
	 *
	 * @param string $field_name The name of the field to display.
	 * @param int|string $post_id Optional. The post ID. Defaults to current post.
	 */
	function dfr_the_field( $field_name, $post_id = false ) {
		$value = dfr_get_field( $field_name, $post_id );
		
		if ( is_array( $value ) ) {
			$value = implode( ', ', $value );
		}
		
		echo wp_kses_post( $value );
	}
}

if ( ! function_exists( 'dfr_have_rows' ) ) {
	/**
	 * Checks if a repeater field has rows.
	 *
	 * @param string $field_name The name of the repeater field.
	 * @param int|string $post_id Optional. The post ID. Defaults to current post.
	 * @return bool True if rows exist, false otherwise.
	 */
	function dfr_have_rows( $field_name, $post_id = false ) {
        // Stub implementation
		return false;
	}
}

if ( ! function_exists( 'dfr_the_row' ) ) {
	/**
	 * Steps through the rows of a repeater field.
	 *
	 * @return array The current row data.
	 */
	function dfr_the_row() {
        // Stub implementation
		return array();
	}
}

if ( ! function_exists( 'dfr_get_sub_field' ) ) {
	/**
	 * Retrieves the value of a sub field within a repeater row.
	 *
	 * @param string $sub_field_name The name of the sub field.
	 * @return mixed The field value.
	 */
	function dfr_get_sub_field( $sub_field_name ) {
        // Stub implementation
		return false;
	}
}
