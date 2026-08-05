<?php
/**
 * Vehicles Section Template Part
 */
?>
<section id="vehicles" class="vehicles-section section-padding bg-light">
	<div class="container">
		<div class="section-heading text-center">
			<h4 class="section-subtitle">Showroom</h4>
			<h2 class="section-title">Vehicles for Sale</h2>
		</div>

		<div class="vehicles-grid">
			<?php
			$args = array(
				'post_type' => 'vehicles',
				'posts_per_page' => 4,
			);
			$vehicles_query = new WP_Query($args);

			if ($vehicles_query->have_posts()):
				while ($vehicles_query->have_posts()):
					$vehicles_query->the_post();
					$price = get_post_meta(get_the_ID(), '_vehicle_price', true);
					$year = get_post_meta(get_the_ID(), '_vehicle_year', true);
					$transmission = get_post_meta(get_the_ID(), '_vehicle_transmission', true);
					$fuel = get_post_meta(get_the_ID(), '_vehicle_fuel_type', true);
					?>
					<div class="vehicle-card">
						<div class="vehicle-image">
							<a href="<?php the_permalink(); ?>">
								<?php
								if (has_post_thumbnail()) {
									the_post_thumbnail('garage-vehicle-thumb');
								} else {
									echo '<img src="' . esc_url(GARAGE_THEME_URI . '/assets/images/vehicle-placeholder.jpg') . '" alt="Placeholder">';
								}
								?>
							</a>
							<?php if ($price): ?>
								<div class="vehicle-price">$<?php echo esc_html($price); ?></div>
							<?php endif; ?>
						</div>
						<div class="vehicle-content">
							<h3 class="vehicle-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
							<div class="vehicle-meta">
								<?php if ($year)
									echo '<span><i class="far fa-calendar-alt"></i> ' . esc_html($year) . '</span>'; ?>
								<?php if ($transmission)
									echo '<span><i class="fas fa-cogs"></i> ' . esc_html($transmission) . '</span>'; ?>
								<?php if ($fuel)
									echo '<span><i class="fas fa-gas-pump"></i> ' . esc_html($fuel) . '</span>'; ?>
							</div>
						</div>
					</div>
					<?php
				endwhile;
				wp_reset_postdata();
			else:
				echo '<p>No vehicles available.</p>';
			endif;
			?>
		</div>
		<div class="text-center mt-4">
			<a href="<?php echo esc_url(get_post_type_archive_link('vehicles')); ?>" class="btn btn-primary">View
				All Vehicles</a>
		</div>
	</div>
</section>