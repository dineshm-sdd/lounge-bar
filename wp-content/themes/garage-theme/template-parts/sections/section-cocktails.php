<?php
/**
 * Cocktails Section Template Part
 */
?>
<section id="cocktails" class="cocktails-section section-padding bg-light">
	<div class="container">
		<div class="section-heading text-center">
			<h4 class="section-subtitle">Crafted Spirits</h4>
			<h2 class="section-title">Signature Cocktails</h2>
		</div>

		<div class="cocktails-grid">
			<?php
			$args = array(
				'post_type' => 'cocktails', // keeping existing CPT slug compatibility
				'posts_per_page' => 4,
			);
			$cocktails_query = new WP_Query($args);

			if ($cocktails_query->have_posts()):
				while ($cocktails_query->have_posts()):
					$cocktails_query->the_post();
					$price = get_post_meta(get_the_ID(), '_cocktail_price', true);
					$base_spirit = get_post_meta(get_the_ID(), '_cocktail_base_spirit', true);
					$style = get_post_meta(get_the_ID(), '_cocktail_style', true);
					$glass = get_post_meta(get_the_ID(), '_cocktail_glass', true);
					?>
					<div class="cocktail-card">
						<div class="cocktail-image">
							<a href="<?php the_permalink(); ?>">
								<?php
								if (has_post_thumbnail()) {
									the_post_thumbnail('garage-cocktail-thumb');
								} else {
									echo '<img src="' . esc_url(GARAGE_THEME_URI . '/assets/images/cocktail-placeholder.jpg') . '" alt="Placeholder">';
								}
								?>
							</a>
							<?php if ($price): ?>
								<div class="cocktail-price">$<?php echo esc_html($price); ?></div>
							<?php endif; ?>
						</div>
						<div class="cocktail-content">
							<h3 class="cocktail-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
							<div class="cocktail-meta">
								<?php if ($base_spirit)
									echo '<span><i class="fas fa-wine-glass-alt"></i> ' . esc_html($base_spirit) . '</span>'; ?>
								<?php if ($style)
									echo '<span><i class="fas fa-cocktail"></i> ' . esc_html($style) . '</span>'; ?>
								<?php if ($glass)
									echo '<span><i class="fas fa-glass-whiskey"></i> ' . esc_html($glass) . '</span>'; ?>
							</div>
						</div>
					</div>
					<?php
				endwhile;
				wp_reset_postdata();
			else:
				echo '<p class="text-center w-100">No cocktails currently featured.</p>';
			endif;
			?>
		</div>
		<div class="text-center mt-5">
			<a href="<?php echo esc_url(get_post_type_archive_link('cocktails')); ?>" class="btn btn-primary">View Full
				Menu</a>
		</div>
	</div>
</section>