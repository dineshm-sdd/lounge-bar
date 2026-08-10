<?php

namespace Dfr\Admin;

/**
 * Handles the Field Group Builder UI — ACF Pro style.
 */
class FieldGroupBuilder {

	/** @return array */
	private function get_field_types() {
		return array(
			'text'     => 'Text',
			'textarea' => 'Textarea',
			'number'   => 'Number',
			'email'    => 'Email',
			'url'      => 'URL',
			'password' => 'Password',
			'repeater' => 'Repeater',
		);
	}

	public function add_meta_boxes() {
		add_meta_box( 'dfr-fields',   'Fields',         array( $this, 'render_fields_box' ),   'dfr_field_group', 'normal', 'high' );
		add_meta_box( 'dfr-location', 'Location Rules', array( $this, 'render_location_box' ), 'dfr_field_group', 'normal', 'default' );
	}

	/* ── Fields Meta Box ────────────────────────────────────── */
	public function render_fields_box( $post ) {
		wp_nonce_field( 'dfr_save_fg_' . $post->ID, 'dfr_fg_nonce' );

		$fields      = get_post_meta( $post->ID, '_dfr_fields', true );
		$fields      = is_array( $fields ) ? $fields : array();
		$field_types = $this->get_field_types();
		?>
		<div class="dfr-wrap" id="dfr-wrap">

			<!-- ── Column headers ── -->
			<div class="dfr-header">
				<div class="dfr-th dfr-th-order">&nbsp;</div>
				<div class="dfr-th dfr-th-label">Field Label</div>
				<div class="dfr-th dfr-th-name">Field Name</div>
				<div class="dfr-th dfr-th-type">Field Type</div>
				<div class="dfr-th dfr-th-actions">&nbsp;</div>
			</div>

			<!-- ── Field list ── -->
			<div id="dfr-field-list">
				<?php foreach ( $fields as $fid => $field ) : ?>
					<?php $this->field_row( $fid, $field, $field_types ); ?>
				<?php endforeach; ?>
			</div>

			<?php if ( empty( $fields ) ) : ?>
			<div id="dfr-no-fields" class="dfr-no-fields">
				<p>No fields yet. Click <strong>+ Add Field</strong> to begin.</p>
			</div>
			<?php else : ?>
			<div id="dfr-no-fields" class="dfr-no-fields" style="display:none"></div>
			<?php endif; ?>

			<!-- ── Add Field button ── -->
			<div class="dfr-footer">
				<button type="button" id="dfr-add-field" class="button button-primary">+ Add Field</button>
			</div>

			<!-- ── JS template (hidden div – safe from browser DOM manipulation) ── -->
			<div id="dfr-tpl" style="display:none">
				<?php $this->field_row( 'DFRINDEX', array( 'label' => '', 'name' => '', 'type' => 'text' ), $field_types ); ?>
			</div>

		</div><!-- .dfr-wrap -->
		<?php
	}

	/* ── Single field row ───────────────────────────────────── */
	private function field_row( $fid, $field, $field_types ) {
		$label = isset( $field['label'] ) ? $field['label'] : '';
		$name  = isset( $field['name'] )  ? $field['name']  : '';
		$type  = isset( $field['type'] )  ? $field['type']  : 'text';
		?>
		<div class="dfr-row" data-id="<?php echo esc_attr( $fid ); ?>">

			<!-- Row header -->
			<div class="dfr-row-header">
				<div class="dfr-td dfr-td-order">
					<span class="dfr-handle dashicons dashicons-menu" title="Drag to reorder"></span>
					<span class="dfr-num"></span>
				</div>
				<div class="dfr-td dfr-td-label">
					<strong class="dfr-lbl-display"><?php echo $label ? esc_html( $label ) : '<em>(no label)</em>'; ?></strong>
					<div class="dfr-row-actions">
						<a href="#" class="dfr-btn-edit">Edit</a> |
						<a href="#" class="dfr-btn-delete dfr-danger">Delete</a>
					</div>
				</div>
				<div class="dfr-td dfr-td-name dfr-name-display"><?php echo esc_html( $name ); ?></div>
				<div class="dfr-td dfr-td-type dfr-type-display"><?php echo esc_html( isset( $field_types[ $type ] ) ? $field_types[ $type ] : $type ); ?></div>
				<div class="dfr-td dfr-td-actions">
					<button type="button" class="dfr-btn-toggle button-link" aria-label="Toggle settings">&#9660;</button>
				</div>
			</div><!-- .dfr-row-header -->

			<!-- Settings panel (collapsed by default) -->
			<div class="dfr-row-settings" style="display:none">
				<div class="dfr-settings-grid">

					<div class="dfr-setting">
						<div class="dfr-setting-label">
							<label>Field Label</label>
							<p class="description">Appears on the edit screen.</p>
						</div>
						<div class="dfr-setting-input">
							<input type="text" class="large-text dfr-input-label"
								name="dfr_fields[<?php echo esc_attr( $fid ); ?>][label]"
								value="<?php echo esc_attr( $label ); ?>"
								placeholder="e.g. Hero Title" />
						</div>
					</div>

					<div class="dfr-setting">
						<div class="dfr-setting-label">
							<label>Field Name</label>
							<p class="description">Unique key. No spaces.</p>
						</div>
						<div class="dfr-setting-input">
							<input type="text" class="large-text dfr-input-name"
								name="dfr_fields[<?php echo esc_attr( $fid ); ?>][name]"
								value="<?php echo esc_attr( $name ); ?>"
								placeholder="e.g. hero_title" />
						</div>
					</div>

					<div class="dfr-setting">
						<div class="dfr-setting-label">
							<label>Field Type</label>
						</div>
						<div class="dfr-setting-input">
							<select class="dfr-input-type" name="dfr_fields[<?php echo esc_attr( $fid ); ?>][type]">
								<?php foreach ( $field_types as $val => $lbl ) : ?>
									<option value="<?php echo esc_attr( $val ); ?>" <?php selected( $type, $val ); ?>>
										<?php echo esc_html( $lbl ); ?>
									</option>
								<?php endforeach; ?>
							</select>
						</div>
					</div>

				</div><!-- .dfr-settings-grid -->

				<div class="dfr-settings-bar">
					<button type="button" class="button dfr-btn-close">&#x2715; Close Field</button>
				</div>
			</div><!-- .dfr-row-settings -->

		</div><!-- .dfr-row -->
		<?php
	}

	/* ── Location Rules Meta Box ────────────────────────────── */
	public function render_location_box( $post ) {
		$location   = get_post_meta( $post->ID, '_dfr_location', true );
		$location   = is_array( $location ) ? $location : array( 'post_type' => 'post' );
		$post_types = get_post_types( array( 'public' => true ), 'objects' );
		?>
		<div class="dfr-location-wrap">
			<p class="description">Determine which edit screens display these fields.</p>
			<div class="dfr-rule-row">
				<span class="dfr-rule-if">Show this field group if</span>
				<span class="dfr-rule-param">Post Type</span>
				<span class="dfr-rule-op">is equal to</span>
				<select name="dfr_location[post_type]" class="dfr-rule-value">
					<option value="">— Any —</option>
					<?php foreach ( $post_types as $pt ) : ?>
						<option value="<?php echo esc_attr( $pt->name ); ?>" <?php selected( $location['post_type'] ?? '', $pt->name ); ?>>
							<?php echo esc_html( $pt->labels->singular_name . ' (' . $pt->name . ')' ); ?>
						</option>
					<?php endforeach; ?>
				</select>
			</div>
		</div>
		<?php
	}

	/* ── Enqueue ────────────────────────────────────────────── */
	public function enqueue_scripts( $hook ) {
		$screen = get_current_screen();
		if ( ! $screen || $screen->post_type !== 'dfr_field_group' ) return;

		wp_enqueue_style( 'dashicons' );
		wp_enqueue_style(  'dfr-admin', DFR_PLUGIN_URL . 'assets/css/admin.css',          array(),                    DFR_VERSION );
		wp_enqueue_script( 'dfr-admin', DFR_PLUGIN_URL . 'assets/js/admin.js', array( 'jquery', 'jquery-ui-sortable' ), DFR_VERSION, true );
		wp_localize_script( 'dfr-admin', 'DFR', array(
			'confirmDelete' => __( 'Are you sure you want to delete this field? This cannot be undone.', 'dfr-fields' ),
		) );
	}

	/* ── Save ───────────────────────────────────────────────── */
	public function save_meta_box_data( $post_id ) {
		if ( ! isset( $_POST['dfr_fg_nonce'] ) ) return;
		if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['dfr_fg_nonce'] ) ), 'dfr_save_fg_' . $post_id ) ) return;
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
		if ( ! current_user_can( 'edit_post', $post_id ) ) return;

		// Fields
		if ( ! empty( $_POST['dfr_fields'] ) && is_array( $_POST['dfr_fields'] ) ) {
			$clean = array();
			foreach ( $_POST['dfr_fields'] as $fid => $data ) {
				$clean[ sanitize_key( $fid ) ] = array(
					'label' => sanitize_text_field( wp_unslash( $data['label'] ?? '' ) ),
					'name'  => sanitize_key( $data['name']  ?? '' ),
					'type'  => sanitize_key( $data['type']  ?? 'text' ),
				);
			}
			update_post_meta( $post_id, '_dfr_fields', $clean );
		} else {
			delete_post_meta( $post_id, '_dfr_fields' );
		}

		// Location
		if ( ! empty( $_POST['dfr_location'] ) && is_array( $_POST['dfr_location'] ) ) {
			update_post_meta( $post_id, '_dfr_location', array(
				'post_type' => sanitize_key( $_POST['dfr_location']['post_type'] ?? '' ),
			) );
		}
	}
}
