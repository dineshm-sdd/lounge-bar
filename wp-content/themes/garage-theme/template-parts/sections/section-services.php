<?php
/**
 * Services Section Template Part — Pricing Card Layout
 */
?>
<section id="services" class="services-section section-padding bg-dark text-light">
	<div class="container">
		<div class="section-heading text-center mb-5">
			<h4 class="section-subtitle">Exclusive Experiences</h4>
			<h2 class="section-title">Lounge Packages</h2>
		</div>

		<div class="row row-cols-1 row-cols-md-3 g-4 align-items-stretch justify-content-center">
			<?php
			$args = array(
				'post_type' => 'services',
				'posts_per_page' => 6,
				'orderby' => 'menu_order',
				'order' => 'ASC',
			);
			$services_query = new WP_Query($args);

			if ($services_query->have_posts()):
				while ($services_query->have_posts()):
					$services_query->the_post();

					// ACF fields
					$tier_label = function_exists('get_field') ? get_field('service_tier_label') : '';
					$price_range = function_exists('get_field') ? get_field('service_price_range') : '';
					$build_time = function_exists('get_field') ? get_field('service_build_time') : '';
					$features = function_exists('get_field') ? get_field('service_features') : array();
					$is_featured = function_exists('get_field') ? get_field('service_is_featured') : false;
					$featured_label = function_exists('get_field') ? get_field('service_featured_label') : 'MOST POPULAR';
					$btn_text = function_exists('get_field') ? get_field('service_btn_text') : 'Reserve Package';
					$btn_url = function_exists('get_field') ? get_field('service_btn_url') : '';

					// Fallbacks
					if (!$btn_url)
						$btn_url = get_permalink();
					if (!$btn_text)
						$btn_text = 'Reserve Package';
					?>
					<div class="col text-dark">
						<div
							class="service-pricing-card <?php echo $is_featured ? 'service-pricing-card--featured' : ''; ?> d-flex flex-column h-100">

							<?php if ($is_featured && $featured_label): ?>
								<div class="service-badge"><?php echo esc_html($featured_label); ?></div>
							<?php endif; ?>

							<?php if ($tier_label): ?>
								<div class="service-tier-label"><?php echo esc_html($tier_label); ?></div>
							<?php endif; ?>

							<h3 class="service-pricing-title"><?php the_title(); ?></h3>

							<?php if ($price_range): ?>
								<div class="service-price-range"><?php echo esc_html($price_range); ?></div>
							<?php endif; ?>

							<?php if ($build_time): ?>
								<div class="service-build-time"><?php echo esc_html($build_time); ?></div>
							<?php endif; ?>

							<?php if (!empty($features)): ?>
								<ul class="service-features-list flex-grow-1">
									<?php foreach ($features as $feature):
										$text = isset($feature['feature_text']) ? $feature['feature_text'] : '';
										$highlight = isset($feature['feature_highlight']) ? $feature['feature_highlight'] : false;
										?>
										<li
											class="service-feature-item <?php echo $highlight ? 'service-feature-item--highlight' : ''; ?>">
											<span class="service-feature-dash">—</span>
											<?php echo esc_html($text); ?>
										</li>
									<?php endforeach; ?>
								</ul>
							<?php endif; ?>

							<div class="service-cta mt-auto pt-4">
								<a href="<?php echo esc_url($btn_url); ?>"
									class="service-cta-btn <?php echo $is_featured ? 'service-cta-btn--featured' : ''; ?>">
									<?php echo esc_html(strtoupper($btn_text)); ?>
								</a>
							</div>

						</div>
					</div>
					<?php
				endwhile;
				wp_reset_postdata();
			else:
				echo '<p class="text-center col-12">No packages available.</p>';
			endif;
			?>
		</div>
	</div>
</section>