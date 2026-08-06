<?php
/**
 * Gallery Section Template Part
 */
?>
<section id="gallery" class="gallery-section section-padding bg-dark text-light">
	<div class="container">
		<div class="section-heading text-center">
			<h4 class="section-subtitle">The Ambiance</h4>
			<h2 class="section-title">Lounge &amp; Bar Gallery</h2>
		</div>

		<!-- Gallery Filters -->
		<div class="gallery-filters text-center">
			<button class="filter-btn active" data-filter="*">All Vibe</button>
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

		<div class="gallery-grid row g-3 masonry-grid">
			<?php
			$args = array(
				'post_type' => 'gallery',
				'posts_per_page' => 8,
			);
			$gallery_query = new WP_Query($args);

			if ($gallery_query->have_posts()):
				while ($gallery_query->have_posts()):
					$gallery_query->the_post();

					$item_classes = array('gallery-item', 'col-md-4', 'col-sm-6', 'mb-3');
					$item_terms = get_the_terms(get_the_ID(), 'gallery_category');
					if (!empty($item_terms) && !is_wp_error($item_terms)) {
						foreach ($item_terms as $term) {
							$item_classes[] = 'cat-' . $term->slug;
						}
					}

					$full_image_url = get_the_post_thumbnail_url(get_the_ID(), 'full');
					$thumb_url      = get_the_post_thumbnail_url(get_the_ID(), 'garage-gallery-thumb');
					if (!$full_image_url) {
						$full_image_url = GARAGE_THEME_URI . '/assets/images/gallery-placeholder.jpg';
					}
					if (!$thumb_url) {
						$thumb_url = GARAGE_THEME_URI . '/assets/images/gallery-placeholder.jpg';
					}
					?>
					<div class="<?php echo esc_attr(implode(' ', $item_classes)); ?>">
						<a href="<?php echo esc_url($full_image_url); ?>"
						   class="glightbox gallery-inner d-block position-relative overflow-hidden rounded"
						   data-gallery="lounge-gallery"
						   data-title="<?php the_title_attribute(); ?>"
						   style="aspect-ratio: 4/3; display: block;">
							<img src="<?php echo esc_url($thumb_url); ?>"
							     alt="<?php the_title_attribute(); ?>"
							     class="img-fluid w-100 h-100"
							     style="object-fit: cover; transition: transform 0.5s ease;">
							<div class="gallery-lb-overlay position-absolute top-0 start-0 w-100 h-100 d-flex flex-column align-items-center justify-content-center">
								<i class="fas fa-search-plus fa-2x text-white gallery-lb-icon"></i>
								<p class="text-white fw-semibold mt-2 mb-0 gallery-lb-caption"><?php the_title(); ?></p>
							</div>
						</a>
					</div>
					<?php
				endwhile;
				wp_reset_postdata();
			else:
				echo '<p class="text-center w-100">No gallery items found.</p>';
			endif;
			?>
		</div>
	</div>
</section>

<style>
/* ---- Lounge Gallery Lightbox Hover Effects ---- */
.gallery-lb-overlay {
	background: rgba(0, 0, 0, 0);
	transition: background 0.35s ease;
}
.gallery-lb-icon,
.gallery-lb-caption {
	opacity: 0;
	transform: translateY(8px);
	transition: opacity 0.35s ease, transform 0.35s ease;
}
.gallery-inner:hover img {
	transform: scale(1.08);
}
.gallery-inner:hover .gallery-lb-overlay {
	background: rgba(0, 0, 0, 0.55);
}
.gallery-inner:hover .gallery-lb-icon,
.gallery-inner:hover .gallery-lb-caption {
	opacity: 1;
	transform: translateY(0);
}
</style>