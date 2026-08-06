<?php
/**
 * Template Name: Contact Page
 *
 * @package Garage_Custom_Theme
 */

get_header();
?>

<main id="primary" class="site-main section-padding bg-dark text-light">
	<div class="container">
		<header class="entry-header text-center mb-5">
			<?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
		</header>

		<div class="row">
			<div class="col-md-6 mb-4">
				<div class="contact-info-box">
					<h3>Get In Touch</h3>
					<p>We'd love to hear from you. Send us a message or visit our lounge bar.</p>
					
					<ul class="contact-details-list">
						<?php 
						$address = get_theme_mod('contact_address');
						$phone = get_theme_mod('contact_phone');
						$email = get_theme_mod('contact_email');
						$hours = get_theme_mod('contact_hours');
						if($address) echo '<li><i class="fas fa-map-marker-alt"></i> <strong>Location:</strong><br>' . esc_html($address) . '</li>';
						if($phone) echo '<li><i class="fas fa-phone-alt"></i> <strong>Reservations:</strong><br>' . esc_html($phone) . '</li>';
						if($email) echo '<li><i class="fas fa-envelope"></i> <strong>Email:</strong><br>' . esc_html($email) . '</li>';
						if($hours) echo '<li><i class="far fa-clock"></i> <strong>Opening Hours:</strong><br>' . nl2br(esc_html($hours)) . '</li>';
						?>
					</ul>
				</div>
			</div>
			
			<div class="col-md-6 mb-4">
				<div class="contact-form-box">
					<h3>Reserve A Table / Send a Message</h3>
					<?php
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
