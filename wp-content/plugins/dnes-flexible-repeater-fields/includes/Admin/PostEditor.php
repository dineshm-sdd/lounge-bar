<?php

namespace Dfr\Admin;

/**
 * Renders custom field groups on standard post edit screens.
 */
class PostEditor {

	/**
	 * Attach meta boxes to all public post types that have a matching field group.
	 *
	 * @param string    $post_type
	 * @param \WP_Post  $post
	 */
	public function add_meta_boxes( $post_type, $post ) {
		// Never add to our own CPT screen.
		if ( 'dfr_field_group' === $post_type ) {
			return;
		}

		$groups = $this->get_groups_for_post_type( $post_type );
		foreach ( $groups as $group ) {
			add_meta_box(
				'dfr-group-' . $group->ID,
				esc_html( $group->post_title ),
				array( $this, 'render_meta_box' ),
				$post_type,
				'normal',
				'default',
				array( 'group' => $group )
			);
		}
	}

	/**
	 * Find all published field groups whose location rule matches $post_type.
	 *
	 * @param string $post_type
	 * @return \WP_Post[]
	 */
	private function get_groups_for_post_type( $post_type ) {
		$all = get_posts( array(
			'post_type'      => 'dfr_field_group',
			'posts_per_page' => -1,
			'post_status'    => 'publish',
			'no_found_rows'  => true,
		) );

		return array_filter( $all, function ( $group ) use ( $post_type ) {
			$loc = get_post_meta( $group->ID, '_dfr_location', true );
			// Show everywhere if no rule set, or if post_type matches.
			if ( empty( $loc['post_type'] ) ) {
				return true;
			}
			return $loc['post_type'] === $post_type;
		} );
	}

	/**
	 * Render the meta box output for one field group.
	 *
	 * @param \WP_Post  $post
	 * @param array     $box
	 */
	public function render_meta_box( $post, $box ) {
		$group  = $box['args']['group'];
		$fields = get_post_meta( $group->ID, '_dfr_fields', true );

		if ( empty( $fields ) || ! is_array( $fields ) ) {
			echo '<p><em>No fields found in this field group.</em></p>';
			return;
		}

		wp_nonce_field( 'dfr_save_post_' . $group->ID, 'dfr_nonce_' . $group->ID );

		echo '<div class="dfr-post-fields">';
		foreach ( $fields as $field_id => $field_config ) {
			$this->render_single_field( $post->ID, $field_config );
		}
		echo '</div>';
	}

	/**
	 * Render one field.
	 *
	 * @param int   $post_id
	 * @param array $field_config
	 */
	private function render_single_field( $post_id, $field_config ) {
		$field_type = isset( $field_config['type'] ) ? $field_config['type'] : 'text';
		$field_name = isset( $field_config['name'] ) ? $field_config['name'] : '';
		$field_label = isset( $field_config['label'] ) ? $field_config['label'] : $field_name;

		// Load the field class instance
		$registry = new \Dfr\Fields\FieldRegistry();
		$instance = $registry->get_field( $field_type );
		if ( ! $instance ) {
			return;
		}

		$value = get_post_meta( $post_id, $field_name, true );
		$args  = array_merge( $field_config, array(
			'id'    => 'dfr_field_' . $field_name,
			'name'  => $field_name,
			'value' => $value,
		) );

		echo '<div class="dfr-field dfr-type-' . esc_attr( $field_type ) . '">';
		echo '<div class="dfr-field-label">';
		echo '<label for="' . esc_attr( $args['id'] ) . '">' . esc_html( $field_label ) . '</label>';
		echo '</div>';
		echo '<div class="dfr-field-input">';
		$instance->render_field( $args );
		echo '</div>';
		echo '</div>';
	}

	/**
	 * Enqueue post-editor assets (only on standard post type screens).
	 *
	 * @param string $hook
	 */
	public function enqueue_scripts( $hook ) {
		if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
			return;
		}
		$screen = get_current_screen();
		if ( ! $screen || 'dfr_field_group' === $screen->post_type ) {
			return;
		}

		wp_enqueue_style(
			'dfr-post-css',
			DFR_PLUGIN_URL . 'assets/css/admin-post.css',
			array(),
			DFR_VERSION
		);
		wp_enqueue_script(
			'dfr-post-js',
			DFR_PLUGIN_URL . 'assets/js/admin-post.js',
			array( 'jquery', 'jquery-ui-sortable' ),
			DFR_VERSION,
			true
		);
	}

	/**
	 * Save custom field data when a post is saved.
	 *
	 * @param int $post_id
	 */
	public function save_post_data( $post_id ) {
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}
		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		if ( 'dfr_field_group' === get_post_type( $post_id ) ) {
			return;
		}

		$post_type = get_post_type( $post_id );
		$groups    = $this->get_groups_for_post_type( $post_type );
		$registry  = new \Dfr\Fields\FieldRegistry();

		foreach ( $groups as $group ) {
			// Verify nonce
			$nonce_key = 'dfr_nonce_' . $group->ID;
			if ( ! isset( $_POST[ $nonce_key ] ) ) {
				continue;
			}
			if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST[ $nonce_key ] ) ), 'dfr_save_post_' . $group->ID ) ) {
				continue;
			}

			$fields = get_post_meta( $group->ID, '_dfr_fields', true );
			if ( ! is_array( $fields ) ) {
				continue;
			}

			foreach ( $fields as $field_config ) {
				$name     = $field_config['name'];
				$type     = isset( $field_config['type'] ) ? $field_config['type'] : 'text';
				$instance = $registry->get_field( $type );

				if ( ! $instance ) {
					continue;
				}

				if ( isset( $_POST[ $name ] ) ) {
					$raw_value       = wp_unslash( $_POST[ $name ] );
					$sanitized_value = $instance->sanitize_value( $raw_value, $post_id, $field_config );
					update_post_meta( $post_id, $name, $sanitized_value );
				} else {
					// Not in POST — e.g. empty checkbox or cleared field.
					if ( 'repeater' !== $type ) {
						update_post_meta( $post_id, $name, '' );
					}
				}
			}
		}
	}
}
