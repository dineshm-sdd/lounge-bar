<?php
/**
 * Template Name: Contact Page
 *
 * @package Garage_Custom_Theme
 */

get_header();
?>

<main id="primary" class="site-main section-padding">
	<div class="container">
		<header class="entry-header text-center mb-5">
			<?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
		</header>

		<div class="row">
			<div class="col-md-6 mb-4">
				<div class="contact-info-box">
					<h3>Get In Touch</h3>
					<p>We'd love to hear from you. Send us a message or visit our garage.</p>
					
					<ul class="contact-details-list">
						<?php 
						$address = get_theme_mod('contact_address');
						$phone = get_theme_mod('contact_phone');
						$email = get_theme_mod('contact_email');
						$hours = get_theme_mod('contact_hours');
						if($address) echo '<li><i class="fas fa-map-marker-alt"></i> <strong>Address:</strong><br>' . esc_html($address) . '</li>';
						if($phone) echo '<li><i class="fas fa-phone-alt"></i> <strong>Phone:</strong><br>' . esc_html($phone) . '</li>';
						if($email) echo '<li><i class="fas fa-envelope"></i> <strong>Email:</strong><br>' . esc_html($email) . '</li>';
						if($hours) echo '<li><i class="far fa-clock"></i> <strong>Hours:</strong><br>' . nl2br(esc_html($hours)) . '</li>';
						?>
					</ul>
				</div>
			</div>
			
			<div class="col-md-6 mb-4">
				<div class="contact-form-box">
					<h3>Send a Message</h3>
					<?php
					// If using a form plugin like WPForms or Contact Form 7, we would output it here.
					// For a custom theme without plugins, we'll output the content area where the user can drop a shortcode.
					while ( have_posts() ) :
						the_post();
						the_content();
					endwhile;
					?>
				</div>
			</div>
		</div>

	</div>
</main>

<?php
get_footer();
