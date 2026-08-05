<?php
/**
 * Hero Section Template Part
 */
// Use ACF if available, fallback to customizer/defaults
$bg_image = function_exists('get_field') ? get_field( 'hero_bg_image' ) : get_theme_mod( 'hero_bg_image' );
$heading = function_exists('get_field') ? get_field( 'hero_heading' ) : get_theme_mod( 'hero_heading', 'Welcome to Mirage Garage' );
$subheading = function_exists('get_field') ? get_field( 'hero_subheading' ) : get_theme_mod( 'hero_subheading', 'Expert Vehicle Maintenance & Repair' );
$desc = function_exists('get_field') ? get_field( 'hero_description' ) : get_theme_mod( 'hero_description', 'We provide top-notch mechanical services for all brands.' );
$btn_text = function_exists('get_field') ? get_field( 'hero_btn_text' ) : get_theme_mod( 'hero_btn_primary_text', 'Our Services' );
$btn_url = function_exists('get_field') ? get_field( 'hero_btn_url' ) : get_theme_mod( 'hero_btn_primary_url', '#services' );

$bg_style = $bg_image ? 'background-image: url(' . esc_url($bg_image) . ');' : '';
?>
<section id="hero" class="hero-section" style="<?php echo $bg_style; ?>">
	<div class="hero-overlay"></div>
	<div class="container hero-container">
		<div class="hero-content">
			<?php if ( $subheading ) : ?>
				<h4 class="hero-subheading"><?php echo esc_html( $subheading ); ?></h4>
			<?php endif; ?>
			
			<?php if ( $heading ) : ?>
				<h1 class="hero-heading"><?php echo esc_html( $heading ); ?></h1>
			<?php endif; ?>
			
			<?php if ( $desc ) : ?>
				<p class="hero-description"><?php echo esc_html( $desc ); ?></p>
			<?php endif; ?>
			
			<?php if ( $btn_text && $btn_url ) : ?>
				<a href="<?php echo esc_url( $btn_url ); ?>" class="btn btn-primary"><?php echo esc_html( $btn_text ); ?></a>
			<?php endif; ?>
		</div>
	</div>
</section>
