<?php
/**
 * Blog Section Template Part
 */
?>
<section id="blog" class="blog-section section-padding bg-dark text-light">
	<div class="container">
		<div class="section-heading text-center">
			<h4 class="section-subtitle">Articles & Recaps</h4>
			<h2 class="section-title">Bar Stories & Cocktail Guides</h2>
		</div>

		<div class="blog-grid row">
			<?php
			$args = array(
				'post_type' => 'post',
				'posts_per_page' => 3,
			);
			$blog_query = new WP_Query($args);

			if ($blog_query->have_posts()):
				while ($blog_query->have_posts()):
					$blog_query->the_post();
					?>
					<div class="col-md-4">
						<article id="post-<?php the_ID(); ?>" <?php post_class('blog-card'); ?>>
							<div class="blog-image">
								<a href="<?php the_permalink(); ?>">
									<?php
									if (has_post_thumbnail()) {
										the_post_thumbnail('medium_large');
									} else {
										echo '<img src="' . esc_url(GARAGE_THEME_URI . '/assets/images/blog-placeholder.jpg') . '" alt="Placeholder">';
									}
									?>
								</a>
								<div class="blog-date">
									<span class="day"><?php echo get_the_date('d'); ?></span>
									<span class="month"><?php echo get_the_date('M'); ?></span>
								</div>
							</div>
							<div class="blog-content">
								<div class="blog-meta">
									<span><i class="far fa-user"></i> <?php the_author(); ?></span>
									<span><i class="far fa-comments"></i> <?php comments_number('0', '1', '%'); ?></span>
								</div>
								<h3 class="blog-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
								<p class="blog-excerpt"><?php echo wp_trim_words(get_the_excerpt(), 15); ?></p>
								<a href="<?php the_permalink(); ?>" class="btn-readmore">Read Story <i
										class="fas fa-arrow-right"></i></a>
							</div>
						</article>
					</div>
					<?php
				endwhile;
				wp_reset_postdata();
			else:
				echo '<p class="text-center w-100">No stories found.</p>';
			endif;
			?>
		</div>
	</div>
</section>