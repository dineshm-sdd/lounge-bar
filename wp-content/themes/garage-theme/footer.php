<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @package Garage_Custom_Theme
 */

?>

	</div><!-- #content -->

	<footer id="colophon" class="site-footer">
		
		<div class="footer-widgets">
			<div class="container">
				<div class="footer-grid">
					
					<div class="footer-widget-column">
						<?php if ( is_active_sidebar( 'footer-1' ) ) : ?>
							<?php dynamic_sidebar( 'footer-1' ); ?>
						<?php else : ?>
							<!-- Default fallback -->
							<div class="site-info-branding">
								<?php if ( has_custom_logo() ) { the_custom_logo(); } else { echo '<h3>' . get_bloginfo('name') . '</h3>'; } ?>
								<p><?php bloginfo('description'); ?></p>
							</div>
						<?php endif; ?>
					</div>

					<div class="footer-widget-column">
						<?php if ( is_active_sidebar( 'footer-2' ) ) : ?>
							<?php dynamic_sidebar( 'footer-2' ); ?>
						<?php else: ?>
							<h3 class="footer-widget-title"><?php esc_html_e( 'Quick Links', 'garage-theme' ); ?></h3>
							<?php
							wp_nav_menu(
								array(
									'theme_location' => 'menu-footer',
									'fallback_cb'    => false,
								)
							);
							?>
						<?php endif; ?>
					</div>

					<div class="footer-widget-column">
						<?php if ( is_active_sidebar( 'footer-3' ) ) : ?>
							<?php dynamic_sidebar( 'footer-3' ); ?>
						<?php else: ?>
							<h3 class="footer-widget-title"><?php esc_html_e( 'Contact Us', 'garage-theme' ); ?></h3>
							<ul class="footer-contact-list">
								<?php 
								$address = get_theme_mod('contact_address');
								$phone = get_theme_mod('contact_phone');
								$email = get_theme_mod('contact_email');
								if($address) echo '<li><i class="fas fa-map-marker-alt"></i> ' . esc_html($address) . '</li>';
								if($phone) echo '<li><i class="fas fa-phone-alt"></i> ' . esc_html($phone) . '</li>';
								if($email) echo '<li><i class="fas fa-envelope"></i> ' . esc_html($email) . '</li>';
								?>
							</ul>
						<?php endif; ?>
					</div>

					<div class="footer-widget-column">
						<?php if ( is_active_sidebar( 'footer-4' ) ) : ?>
							<?php dynamic_sidebar( 'footer-4' ); ?>
						<?php else: ?>
							<h3 class="footer-widget-title"><?php esc_html_e( 'Opening Hours', 'garage-theme' ); ?></h3>
							<p><?php echo nl2br(esc_html(get_theme_mod('contact_hours'))); ?></p>
						<?php endif; ?>
					</div>

					</div>
			</div>
		</div>

		<div class="site-info">
			<div class="container">
				<div class="site-info-flex">
					<div class="copyright">
						&copy; <?php echo date_i18n( _x( 'Y', 'copyright date format', 'garage-theme' ) ); ?> 
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a>. 
						<?php esc_html_e( 'All Rights Reserved.', 'garage-theme' ); ?>
					</div>
					<div class="footer-socials">
						<?php
						$socials = array('facebook', 'twitter', 'instagram', 'linkedin');
						foreach ($socials as $network) {
							$url = get_theme_mod('social_' . $network);
							if ($url) {
								echo '<a href="' . esc_url($url) . '" target="_blank"><i class="fab fa-' . esc_attr($network) . '"></i></a>';
							}
						}
						?>
					</div>
				</div>
			</div>
		</div><!-- .site-info -->
	</footer><!-- #colophon -->
</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
