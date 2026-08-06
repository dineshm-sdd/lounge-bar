<?php
/**
 * Testimonials Section Template Part
 */
?>
<section id="testimonials" class="testimonials-section section-padding bg-dark text-light">
	<div class="container">
		<div class="section-heading text-center">
			<h4 class="section-subtitle">Guest Experience</h4>
			<h2 class="section-title">What Our Guests Say</h2>
		</div>

		<div id="testimonialCarousel" class="carousel slide" data-bs-ride="carousel">
			<div class="carousel-inner">
				<?php
				$args = array(
					'post_type' => 'testimonials',
					'posts_per_page' => -1,
				);
				$testimonials_query = new WP_Query($args);

				if ($testimonials_query->have_posts()):
					while ($testimonials_query->have_posts()):
						$testimonials_query->the_post();
						$rating = get_post_meta(get_the_ID(), '_testimonial_rating', true) ?: 5;
					?>
						<div class="carousel-item <?php if ($testimonials_query->current_post == 0) echo 'active'; ?>">
							<div class="testimonial-avatar">
								<?php
							if (has_post_thumbnail()) {
								the_post_thumbnail('thumbnail', array('class' => 'avatar-img'));
							} else {
								echo '<img src="' . esc_url(GARAGE_THEME_URI . '/assets/images/avatar-placeholder.jpg') . '" alt="Avatar" class="avatar-img">';
							}
							?>
							</div>
							<div class="testimonial-content">
								<p class="testimonial-text">"<?php echo wp_strip_all_tags(get_the_content()); ?>"</p>
								<div class="testimonial-rating">
									<?php
								for ($i = 1; $i <= 5; $i++) {
									if ($i <= $rating) {
										echo '<i class="fas fa-star"></i>';
									} else {
										echo '<i class="far fa-star"></i>';
									}
								}
								?>
							</div>
								<h4 class="testimonial-author">- <?php the_title(); ?></h4>
						</div>
					</div>
				<?php
				endwhile;
				wp_reset_postdata();
			else:
				echo '<p class="text-center">No reviews found.</p>';
			endif;
			?>
			</div>
			<button class="carousel-control-prev" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="prev">
				<span class="carousel-control-prev-icon" aria-hidden="true"></span>
				<span class="visually-hidden">Previous</span>
			</button>
			<button class="carousel-control-next" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="next">
				<span class="carousel-control-next-icon" aria-hidden="true"></span>
				<span class="visually-hidden">Next</span>
			</button>
		</div>
	</div>
</section>