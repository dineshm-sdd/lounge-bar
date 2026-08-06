<?php
/**
 * Team Section Template Part
 */
?>
<section id="team" class="team-section section-padding text-light bg-dark">
	<div class="container">
		<div class="section-heading text-center">
			<h4 class="section-subtitle">Behind The Bar</h4>
			<h2 class="section-title">Our Master Mixologists</h2>
		</div>

		<div class="team-grid">
			<?php
			$args = array(
				'post_type' => 'team',
				'posts_per_page' => 4,
			);
			$team_query = new WP_Query($args);

			if ($team_query->have_posts()):
				while ($team_query->have_posts()):
					$team_query->the_post();
					$position = get_post_meta(get_the_ID(), '_team_position', true);
					$facebook = get_post_meta(get_the_ID(), '_team_facebook', true);
					$instagram = get_post_meta(get_the_ID(), '_team_instagram', true);
					$linkedin = get_post_meta(get_the_ID(), '_team_linkedin', true);
					?>
					<div class="team-member">
						<div class="team-image">
							<?php
							if (has_post_thumbnail()) {
								the_post_thumbnail('garage-team-thumb');
							} else {
								echo '<img src="' . esc_url(GARAGE_THEME_URI . '/assets/images/team-placeholder.jpg') . '" alt="Placeholder">';
							}
							?>
							<div class="team-social">
								<?php if ($facebook): ?><a href="<?php echo esc_url($facebook); ?>" target="_blank"><i
											class="fab fa-facebook-f"></i></a><?php endif; ?>
								<?php if ($instagram): ?><a href="<?php echo esc_url($instagram); ?>" target="_blank"><i
											class="fab fa-instagram"></i></a><?php endif; ?>
								<?php if ($linkedin): ?><a href="<?php echo esc_url($linkedin); ?>" target="_blank"><i
											class="fab fa-linkedin-in"></i></a><?php endif; ?>
							</div>
						</div>
						<div class="team-content text-center text-dark">
							<h3 class="team-name"><?php the_title(); ?></h3>
							<?php if ($position): ?>
								<span class="team-position"><?php echo esc_html($position); ?></span>
							<?php endif; ?>
						</div>
					</div>
					<?php
				endwhile;
				wp_reset_postdata();
			else:
				echo '<p class="text-center w-100">No mixologists listed.</p>';
			endif;
			?>
		</div>
	</div>
</section>