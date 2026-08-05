<?php
/**
 * Custom Meta Boxes for all Custom Post Types
 *
 * @package Garage_Custom_Theme
 */

function garage_theme_add_meta_boxes() {
	// Vehicles
	add_meta_box( 'vehicle_details', 'Vehicle Details', 'garage_vehicle_details_callback', 'vehicles', 'normal', 'high' );
	
	// Team
	add_meta_box( 'team_details', 'Team Member Details', 'garage_team_details_callback', 'team', 'normal', 'high' );
	
	// Testimonials
	add_meta_box( 'testimonial_details', 'Testimonial Details', 'garage_testimonial_details_callback', 'testimonials', 'normal', 'high' );
	
	// Services
	add_meta_box( 'service_details', 'Service Details', 'garage_service_details_callback', 'services', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'garage_theme_add_meta_boxes' );

/**
 * Vehicle Details Callback
 */
function garage_vehicle_details_callback( $post ) {
	wp_nonce_field( 'garage_save_vehicle_details', 'garage_vehicle_nonce' );
	
	$fields = array( 'brand', 'model', 'year', 'price', 'engine', 'fuel_type', 'transmission', 'status' );
	echo '<table class="form-table"><tbody>';
	foreach ( $fields as $field ) {
		$value = get_post_meta( $post->ID, '_vehicle_' . $field, true );
		echo '<tr>';
		echo '<th scope="row"><label for="vehicle_' . esc_attr( $field ) . '">' . esc_html( ucfirst( str_replace('_', ' ', $field) ) ) . '</label></th>';
		echo '<td><input type="text" id="vehicle_' . esc_attr( $field ) . '" name="vehicle_' . esc_attr( $field ) . '" value="' . esc_attr( $value ) . '" class="regular-text" /></td>';
		echo '</tr>';
	}
	echo '</tbody></table>';
}

/**
 * Team Details Callback
 */
function garage_team_details_callback( $post ) {
	wp_nonce_field( 'garage_save_team_details', 'garage_team_nonce' );
	
	$position = get_post_meta( $post->ID, '_team_position', true );
	$facebook = get_post_meta( $post->ID, '_team_facebook', true );
	$instagram = get_post_meta( $post->ID, '_team_instagram', true );
	$linkedin = get_post_meta( $post->ID, '_team_linkedin', true );
	?>
	<p>
		<label for="team_position">Position:</label><br>
		<input type="text" id="team_position" name="team_position" value="<?php echo esc_attr( $position ); ?>" class="widefat" />
	</p>
	<p>
		<label for="team_facebook">Facebook URL:</label><br>
		<input type="url" id="team_facebook" name="team_facebook" value="<?php echo esc_attr( $facebook ); ?>" class="widefat" />
	</p>
	<p>
		<label for="team_instagram">Instagram URL:</label><br>
		<input type="url" id="team_instagram" name="team_instagram" value="<?php echo esc_attr( $instagram ); ?>" class="widefat" />
	</p>
	<p>
		<label for="team_linkedin">LinkedIn URL:</label><br>
		<input type="url" id="team_linkedin" name="team_linkedin" value="<?php echo esc_attr( $linkedin ); ?>" class="widefat" />
	</p>
	<?php
}

/**
 * Testimonial Details Callback
 */
function garage_testimonial_details_callback( $post ) {
	wp_nonce_field( 'garage_save_testimonial_details', 'garage_testimonial_nonce' );
	$rating = get_post_meta( $post->ID, '_testimonial_rating', true );
	?>
	<p>
		<label for="testimonial_rating">Rating (1-5):</label><br>
		<input type="number" id="testimonial_rating" name="testimonial_rating" min="1" max="5" value="<?php echo esc_attr( $rating ); ?>" class="widefat" />
	</p>
	<?php
}

/**
 * Service Details Callback
 */
function garage_service_details_callback( $post ) {
	wp_nonce_field( 'garage_save_service_details', 'garage_service_nonce' );
	$icon = get_post_meta( $post->ID, '_service_icon', true );
	$short_desc = get_post_meta( $post->ID, '_service_short_desc', true );
	?>
	<p>
		<label for="service_icon">Icon Class (e.g., fas fa-wrench):</label><br>
		<input type="text" id="service_icon" name="service_icon" value="<?php echo esc_attr( $icon ); ?>" class="widefat" />
	</p>
	<p>
		<label for="service_short_desc">Short Description:</label><br>
		<textarea id="service_short_desc" name="service_short_desc" class="widefat" rows="3"><?php echo esc_textarea( $short_desc ); ?></textarea>
	</p>
	<?php
}

/**
 * Save Meta Box Data
 */
function garage_theme_save_meta_boxes( $post_id ) {
	
	// Save Vehicles
	if ( isset( $_POST['garage_vehicle_nonce'] ) && wp_verify_nonce( $_POST['garage_vehicle_nonce'], 'garage_save_vehicle_details' ) ) {
		$fields = array( 'brand', 'model', 'year', 'price', 'engine', 'fuel_type', 'transmission', 'status' );
		foreach ( $fields as $field ) {
			if ( isset( $_POST['vehicle_' . $field] ) ) {
				update_post_meta( $post_id, '_vehicle_' . $field, sanitize_text_field( $_POST['vehicle_' . $field] ) );
			}
		}
	}
	
	// Save Team
	if ( isset( $_POST['garage_team_nonce'] ) && wp_verify_nonce( $_POST['garage_team_nonce'], 'garage_save_team_details' ) ) {
		if ( isset( $_POST['team_position'] ) ) update_post_meta( $post_id, '_team_position', sanitize_text_field( $_POST['team_position'] ) );
		if ( isset( $_POST['team_facebook'] ) ) update_post_meta( $post_id, '_team_facebook', esc_url_raw( $_POST['team_facebook'] ) );
		if ( isset( $_POST['team_instagram'] ) ) update_post_meta( $post_id, '_team_instagram', esc_url_raw( $_POST['team_instagram'] ) );
		if ( isset( $_POST['team_linkedin'] ) ) update_post_meta( $post_id, '_team_linkedin', esc_url_raw( $_POST['team_linkedin'] ) );
	}

	// Save Testimonials
	if ( isset( $_POST['garage_testimonial_nonce'] ) && wp_verify_nonce( $_POST['garage_testimonial_nonce'], 'garage_save_testimonial_details' ) ) {
		if ( isset( $_POST['testimonial_rating'] ) ) {
			$rating = absint( $_POST['testimonial_rating'] );
			if ( $rating > 5 ) $rating = 5;
			update_post_meta( $post_id, '_testimonial_rating', $rating );
		}
	}

	// Save Services
	if ( isset( $_POST['garage_service_nonce'] ) && wp_verify_nonce( $_POST['garage_service_nonce'], 'garage_save_service_details' ) ) {
		if ( isset( $_POST['service_icon'] ) ) update_post_meta( $post_id, '_service_icon', sanitize_text_field( $_POST['service_icon'] ) );
		if ( isset( $_POST['service_short_desc'] ) ) update_post_meta( $post_id, '_service_short_desc', sanitize_textarea_field( $_POST['service_short_desc'] ) );
	}
}
add_action( 'save_post', 'garage_theme_save_meta_boxes' );
