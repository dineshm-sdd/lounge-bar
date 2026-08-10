<?php

namespace Dfr\Fields;

class Repeater extends FieldBase {

	public function initialize() {
		$this->name     = 'repeater';
		$this->label    = 'Repeater';
		$this->category = 'layout';
		$this->defaults = array(
			'sub_fields'   => array(),
			'min'          => 0,
			'max'          => 0,
			'button_label' => 'Add Row',
		);
	}

	/**
	 * Render the repeater table + controls on the post edit screen.
	 *
	 * @param array $field
	 */
	public function render_field( array $field ) {
		$field      = wp_parse_args( $field, $this->defaults );
		$sub_fields = is_array( $field['sub_fields'] ) ? $field['sub_fields'] : array();
		$rows       = is_array( $field['value'] )     ? $field['value']     : array();
		$registry   = new FieldRegistry();

		echo '<div class="acf-repeater" data-name="' . esc_attr( $field['name'] ) . '">';

		/* ── Main table ──────────────────────────────────────── */
		echo '<table class="acf-table">';
		echo '<thead><tr>';
		echo '<th class="acf-row-handle order"></th>';
		foreach ( $sub_fields as $sf ) {
			echo '<th>' . esc_html( $sf['label'] ) . '</th>';
		}
		echo '<th class="acf-row-handle remove"></th>';
		echo '</tr></thead>';

		echo '<tbody>';
		if ( ! empty( $rows ) ) {
			foreach ( $rows as $i => $row ) {
				$this->render_row( $field, $sub_fields, $row, $i, $registry );
			}
		} else {
			$cols = count( $sub_fields ) + 2;
			echo '<tr class="acf-empty-row"><td colspan="' . absint( $cols ) . '">No rows found. Click &ldquo;' . esc_html( $field['button_label'] ) . '&rdquo; to add one.</td></tr>';
		}
		echo '</tbody>';
		echo '</table>';

		/* ── Hidden template row ─────────────────────────────── */
		echo '<div class="acf-repeater-template" style="display:none"><table><tbody>';
		$this->render_row( $field, $sub_fields, array(), 'acfcloneindex', $registry );
		echo '</tbody></table></div>';

		/* ── Footer ──────────────────────────────────────────── */
		echo '<div class="acf-actions">';
		echo '<a href="#" class="button button-primary" data-event="add-row">' . esc_html( $field['button_label'] ) . '</a>';
		echo '</div>';

		echo '</div>'; // .acf-repeater
	}

	/**
	 * Render a single row.
	 */
	private function render_row( array $field, array $sub_fields, array $row, $index, FieldRegistry $registry ) {
		echo '<tr class="acf-row" data-id="' . esc_attr( $index ) . '">';

		// Order / drag handle
		echo '<td class="acf-row-handle order" title="Drag to reorder">';
		echo '<span>' . ( is_numeric( $index ) ? intval( $index ) + 1 : '' ) . '</span>';
		echo '</td>';

		// Sub-field cells
		foreach ( $sub_fields as $sf ) {
			$sf_type  = isset( $sf['type'] ) ? $sf['type'] : 'text';
			$sf_name  = isset( $sf['name'] ) ? $sf['name'] : '';
			$instance = $registry->get_field( $sf_type );
			$val      = isset( $row[ $sf_name ] ) ? $row[ $sf_name ] : '';

			echo '<td class="acf-field">';
			if ( $instance ) {
				$instance->render_field( array(
					'id'    => 'dfr_' . $field['name'] . '_' . $index . '_' . $sf_name,
					'name'  => $field['name'] . '[' . $index . '][' . $sf_name . ']',
					'value' => $val,
				) );
			}
			echo '</td>';
		}

		// Remove button
		echo '<td class="acf-row-handle remove">';
		echo '<a href="#" class="acf-icon -minus" data-event="remove-row" title="Remove row"></a>';
		echo '</td>';

		echo '</tr>';
	}

	/**
	 * Sanitize the repeater array before saving.
	 */
	public function sanitize_value( $value, $post_id, array $field ) {
		if ( empty( $value ) || ! is_array( $value ) ) {
			return array();
		}

		$sub_fields = isset( $field['sub_fields'] ) ? $field['sub_fields'] : array();
		$registry   = new FieldRegistry();
		$clean_rows = array();

		foreach ( $value as $row_index => $row_data ) {
			if ( 'acfcloneindex' === $row_index ) {
				continue;
			}
			if ( ! is_array( $row_data ) ) {
				continue;
			}

			$clean_row = array();
			foreach ( $sub_fields as $sf ) {
				$sf_name  = $sf['name'];
				$sf_type  = isset( $sf['type'] ) ? $sf['type'] : 'text';
				$instance = $registry->get_field( $sf_type );
				if ( $instance && isset( $row_data[ $sf_name ] ) ) {
					$clean_row[ $sf_name ] = $instance->sanitize_value( $row_data[ $sf_name ], $post_id, $sf );
				}
			}

			if ( ! empty( $clean_row ) ) {
				$clean_rows[] = $clean_row;
			}
		}

		return $clean_rows;
	}
}
