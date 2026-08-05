<?php
/**
 * Gallery Section Template Part
 */
?>
<section id="gallery" class="gallery-section section-padding bg-dark text-light">
	<div class="container">
		<div class="section-heading text-center">
			<h4 class="section-subtitle">Our Work</h4>
			<h2 class="section-title">Project Gallery</h2>
		</div>

		<!-- Gallery Filters (Requires Isotope/Masonry JS) -->
		<div class="gallery-filters text-center">
			<button class="filter-btn active" data-filter="*">All</button>
			<?php
			$terms = get_terms(array(
				'taxonomy' => 'gallery_category',
				'hide_empty' => true,
			));
			if (!empty($terms) && !is_wp_error($terms)) {
				foreach ($terms as $term) {
					echo '<button class="filter-btn" data-filter=".cat-' . esc_attr($term->slug) . '">' . esc_html($term->name) . '</button>';
				}
			}
			?>
		</div>

		<div class="gallery-grid row masonry-grid">
			<?php
			$args = array(
				'post_type' => 'gallery',
				'posts_per_page' => 8,
			);
			$gallery_query = new WP_Query($args);

			if ($gallery_query->have_posts()):
				while ($gallery_query->have_posts()):
					$gallery_query->the_post();

					$item_classes = array('gallery-item', 'col-md-4', 'col-sm-6');
					$item_terms = get_the_terms(get_the_ID(), 'gallery_category');
					if (!empty($item_terms) && !is_wp_error($item_terms)) {
						foreach ($item_terms as $term) {
							$item_classes[] = 'cat-' . $term->slug;
						}
					}

					$full_image_url = get_the_post_thumbnail_url(get_the_ID(), 'full');
					?>
					<div class="<?php echo esc_attr(implode(' ', $item_classes)); ?>">
						<div class="gallery-inner">
							<?php
							if (has_post_thumbnail()) {
								the_post_thumbnail('garage-gallery-thumb');
							} else {
								echo '<img src="' . esc_url(GARAGE_THEME_URI . '/assets/images/gallery-placeholder.jpg') . '" alt="Placeholder">';
							}
							?>
							<div class="gallery-overlay">
								<a href="<?php echo esc_url($full_image_url); ?>" class="lightbox-link"
									title="<?php the_title_attribute(); ?>">
									<i class="fas fa-search-plus"></i>
								</a>
							</div>
						</div>
					</div>
					<?php
				endwhile;
				wp_reset_postdata();
			else:
				echo '<p>No gallery items found.</p>';
			endif;
			?>
		</div>
	</div>
</section>