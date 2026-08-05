<?php
/**
 * The template for displaying archive pages
 *
 * @package Garage_Custom_Theme
 */

get_header();
?>

<main id="primary" class="site-main section-padding">
	<div class="container">
		
		<header class="page-header text-center mb-5">
			<?php
			the_archive_title( '<h1 class="page-title">', '</h1>' );
			the_archive_description( '<div class="archive-description">', '</div>' );
			?>
		</header>

		<div class="row">
			<div class="col-md-8">
				<?php if ( have_posts() ) : ?>
					<div class="archive-grid">
						<?php
						while ( have_posts() ) :
							the_post();
							
							// Check if it's a specific CPT to load a different template part
							$post_type = get_post_type();
							if ( in_array( $post_type, array('vehicles', 'services', 'gallery') ) ) {
								// We could load a specific template part for CPTs here, but for simplicity, we'll use a generic card format.
								?>
								<article id="post-<?php the_ID(); ?>" <?php post_class('archive-card mb-4'); ?>>
									<?php if ( has_post_thumbnail() ) : ?>
										<div class="post-thumbnail">
											<a href="<?php the_permalink(); ?>">
												<?php the_post_thumbnail( 'medium_large' ); ?>
											</a>
										</div>
									<?php endif; ?>
									
									<div class="post-content">
										<header class="entry-header">
											<h2 class="entry-title"><a href="<?php the_permalink(); ?>" rel="bookmark"><?php the_title(); ?></a></h2>
										</header>
										
										<div class="entry-summary">
											<?php the_excerpt(); ?>
										</div>
										
										<footer class="entry-footer">
											<a href="<?php the_permalink(); ?>" class="btn btn-secondary btn-sm">View Details</a>
										</footer>
									</div>
								</article>
								<?php
							} else {
								// Standard blog post format
								get_template_part( 'template-parts/content', get_post_type() );
							}
							
						endwhile;
						the_posts_navigation();
						?>
					</div>
				<?php else : ?>
					<p><?php esc_html_e( 'Nothing found.', 'garage-theme' ); ?></p>
				<?php endif; ?>
			</div>
			
			<div class="col-md-4">
				<?php get_sidebar(); ?>
			</div>
		</div>

	</div>
</main>

<?php
get_footer();
