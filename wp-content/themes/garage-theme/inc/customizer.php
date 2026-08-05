<?php
/**
 * Garage Theme Customizer
 *
 * @package Garage_Custom_Theme
 */

function garage_theme_customize_register( $wp_customize ) {

	// 1. Theme Colors
	$wp_customize->add_section( 'garage_colors', array(
		'title'       => __( 'Theme Colors', 'garage-theme' ),
		'priority'    => 30,
	) );

	// Primary Color
	$wp_customize->add_setting( 'primary_color', array(
		'default'           => '#c9a227',
		'sanitize_callback' => 'sanitize_hex_color',
	) );
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'primary_color', array(
		'label'    => __( 'Primary Color', 'garage-theme' ),
		'section'  => 'garage_colors',
		'settings' => 'primary_color',
	) ) );

	// Secondary Color
	$wp_customize->add_setting( 'secondary_color', array(
		'default'           => '#000000',
		'sanitize_callback' => 'sanitize_hex_color',
	) );
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'secondary_color', array(
		'label'    => __( 'Secondary Color', 'garage-theme' ),
		'section'  => 'garage_colors',
		'settings' => 'secondary_color',
	) ) );

	// 2. Hero Section
	$wp_customize->add_section( 'garage_hero', array(
		'title'       => __( 'Hero Section (Homepage)', 'garage-theme' ),
		'priority'    => 40,
	) );

	// Hero Heading
	$wp_customize->add_setting( 'hero_heading', array(
		'default'           => 'Welcome to Mirage Garage',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'hero_heading', array(
		'label'    => __( 'Heading', 'garage-theme' ),
		'section'  => 'garage_hero',
		'type'     => 'text',
	) );

	// Hero Subheading
	$wp_customize->add_setting( 'hero_subheading', array(
		'default'           => 'Expert Vehicle Maintenance & Repair',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'hero_subheading', array(
		'label'    => __( 'Sub Heading', 'garage-theme' ),
		'section'  => 'garage_hero',
		'type'     => 'text',
	) );

	// Hero Description
	$wp_customize->add_setting( 'hero_description', array(
		'default'           => 'We provide top-notch mechanical services for all brands.',
		'sanitize_callback' => 'sanitize_textarea_field',
	) );
	$wp_customize->add_control( 'hero_description', array(
		'label'    => __( 'Description', 'garage-theme' ),
		'section'  => 'garage_hero',
		'type'     => 'textarea',
	) );

	// Hero Primary Button
	$wp_customize->add_setting( 'hero_btn_primary_text', array(
		'default'           => 'Our Services',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'hero_btn_primary_text', array(
		'label'    => __( 'Primary Button Text', 'garage-theme' ),
		'section'  => 'garage_hero',
		'type'     => 'text',
	) );

	$wp_customize->add_setting( 'hero_btn_primary_url', array(
		'default'           => '#services',
		'sanitize_callback' => 'esc_url_raw',
	) );
	$wp_customize->add_control( 'hero_btn_primary_url', array(
		'label'    => __( 'Primary Button URL', 'garage-theme' ),
		'section'  => 'garage_hero',
		'type'     => 'url',
	) );

	// Hero Background Image
	$wp_customize->add_setting( 'hero_bg_image', array(
		'default'           => '',
		'sanitize_callback' => 'esc_url_raw',
	) );
	$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'hero_bg_image', array(
		'label'    => __( 'Background Image', 'garage-theme' ),
		'section'  => 'garage_hero',
		'settings' => 'hero_bg_image',
	) ) );

	// 3. Contact Information
	$wp_customize->add_section( 'garage_contact_info', array(
		'title'       => __( 'Contact Information', 'garage-theme' ),
		'priority'    => 50,
	) );

	$contact_fields = array(
		'contact_address' => 'Address',
		'contact_phone'   => 'Phone',
		'contact_email'   => 'Email',
		'contact_hours'   => 'Business Hours',
	);

	foreach ( $contact_fields as $setting_id => $label ) {
		$wp_customize->add_setting( $setting_id, array(
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( $setting_id, array(
			'label'    => __( $label, 'garage-theme' ),
			'section'  => 'garage_contact_info',
			'type'     => 'text',
		) );
	}

	// 4. Social Links
	$wp_customize->add_section( 'garage_social_links', array(
		'title'       => __( 'Social Links', 'garage-theme' ),
		'priority'    => 60,
	) );

	$social_networks = array( 'facebook', 'twitter', 'instagram', 'linkedin' );
	foreach ( $social_networks as $network ) {
		$wp_customize->add_setting( 'social_' . $network, array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		) );
		$wp_customize->add_control( 'social_' . $network, array(
			'label'    => ucfirst( $network ) . ' URL',
			'section'  => 'garage_social_links',
			'type'     => 'url',
		) );
	}
}
add_action( 'customize_register', 'garage_theme_customize_register' );

/**
 * Output Customizer CSS
 */
function garage_theme_customizer_css() {
	$primary_color = get_theme_mod( 'primary_color', '#c9a227' );
	$secondary_color = get_theme_mod( 'secondary_color', '#000000' );
	?>
	<style type="text/css">
		:root {
			--primary-color: <?php echo esc_attr( $primary_color ); ?>;
			--secondary-color: <?php echo esc_attr( $secondary_color ); ?>;
		}
	</style>
	<?php
}
add_action( 'wp_head', 'garage_theme_customizer_css' );
