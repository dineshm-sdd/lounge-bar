<?php
/**
 * About Section Template Part
 */
$about_image = function_exists('get_field') ? get_field('about_image') : GARAGE_THEME_URI . '/assets/images/about.jpg';
$exp_years = function_exists('get_field') ? get_field('about_exp_years') : 15;
$subtitle = function_exists('get_field') ? get_field('about_subtitle') : 'About Us';
$title = function_exists('get_field') ? get_field('about_title') : 'We didn\'t build this space to sell it. We built it because we wanted somewhere to actually be.';
$desc = function_exists('get_field') ? get_field('about_description') : 'After Hours started in one garage — ours. What used to hold a car and a season\'s worth of storage bins is now a fireplace lounge with a backlit bar wall, a marble-topped media wall, and enough seating for a full night of company. Every photo you see on this site is that same room. We started building it for ourselves. Then people started asking who did it. Now we design and build the same kind of space for homeowners who want their garage to earn its square footage — as a lounge, a media room, a bar, or all three at once. We handle the accent walls, the electrical for fireplaces and lighting, the custom bar shelving, and the styling that makes a finished space actually feel finished — down to the glassware. What we don\'t do is hand you a generic shelving catalog and call it a transformation.';
$btn_text = function_exists('get_field') ? get_field('about_btn_text') : 'Read More';
$btn_url = function_exists('get_field') ? get_field('about_btn_url') : '#';
?>
<section id="about" class="about-section section-padding bg-smoke">
	<div class="container">
		<div class="about-grid">
			<div class="about-image">
				<?php if ($about_image): ?>
					<img src="<?php echo esc_url($about_image); ?>"
						alt="<?php esc_attr_e('About Mirage Garage', 'garage-theme'); ?>" />
				<?php endif; ?>
				<div class="experience-badge">
					<span class="years"><?php echo esc_html($exp_years); ?>+</span>
					<span class="text">Years of Experience</span>
				</div>
			</div>
			<div class="about-content">
				<?php if ($subtitle): ?>
					<h4 class="section-subtitle"><?php echo esc_html($subtitle); ?></h4><?php endif; ?>
				<?php if ($title): ?>
					<h2 class="section-title"><?php echo esc_html($title); ?></h2><?php endif; ?>
				<?php if ($desc): ?>
					<p><?php echo wp_kses_post($desc); ?></p><?php endif; ?>

				<ul class="feature-list">
					<?php
					if (function_exists('have_rows') && have_rows('about_features')):
						while (have_rows('about_features')):
							the_row();
							echo '<li><i class="fas fa-check-circle"></i> ' . esc_html(get_sub_field('feature_text')) . '</li>';
						endwhile;
					else:
						// Fallback if ACF is not setup
						echo '<li><i class="fas fa-check-circle"></i> Certified Mechanics</li>';
						echo '<li><i class="fas fa-check-circle"></i> Fast & Reliable Service</li>';
						echo '<li><i class="fas fa-check-circle"></i> Transparent Pricing</li>';
					endif;
					?>
				</ul>
				<?php if ($btn_text && $btn_url): ?>
					<a href="<?php echo esc_url($btn_url); ?>"
						class="btn btn-secondary"><?php echo esc_html($btn_text); ?></a>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>