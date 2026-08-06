<?php
/**
 * About Section Template Part
 */
$about_image = function_exists('get_field') ? get_field('about_image') : GARAGE_THEME_URI . '/assets/images/about.jpg';
$exp_years = function_exists('get_field') ? get_field('about_exp_years') : 12;
$subtitle = function_exists('get_field') ? get_field('about_subtitle') : 'Our Story';
$title = function_exists('get_field') ? get_field('about_title') : 'Crafted with passion, served with elegance.';
$desc = function_exists('get_field') ? get_field('about_description') : 'The Velvet Pour was founded on a simple principle: to curate an unmatched lounge experience for cocktail enthusiasts and spirit connoisseurs alike. From bespoke house-made infusions and hand-carved ice to rare single malts and small-batch wines, every detail is designed for memorable evenings. Relax in our plush leather seating, enjoy live jazz sessions, and let our master mixologists take you on a sensory journey.';
$btn_text = function_exists('get_field') ? get_field('about_btn_text') : 'Reserve A Table';
$btn_url = function_exists('get_field') ? get_field('about_btn_url') : '#contact';
?>
<section id="about" class="about-section section-padding bg-smoke">
	<div class="container">
		<div class="about-grid">
			<div class="about-image">
				<?php if ($about_image): ?>
					<img src="<?php echo esc_url($about_image); ?>"
						alt="<?php esc_attr_e('About The Velvet Pour', 'garage-theme'); ?>" />
				<?php endif; ?>
				<div class="experience-badge">
					<span class="years"><?php echo esc_html($exp_years); ?>+</span>
					<span class="text">Years of Mixology</span>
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
							echo '<li><i class="fas fa-glass-martini-alt"></i> ' . esc_html(get_sub_field('feature_text')) . '</li>';
						endwhile;
					else:
						// Fallback if ACF is not setup
						echo '<li><i class="fas fa-glass-martini-alt"></i> Award-Winning Mixologists</li>';
						echo '<li><i class="fas fa-wine-bottle"></i> Rare & Small-Batch Spirits</li>';
						echo '<li><i class="fas fa-music"></i> Live Acoustic & Jazz Nights</li>';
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