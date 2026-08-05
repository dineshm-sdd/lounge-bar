<?php
/**
 * The template for displaying search results pages
 *
 * @package Garage_Custom_Theme
 */

get_header();
?>

<main id="primary" class="site-main section-padding">
	<div class="container">

		<header class="page-header text-center mb-5">
			<h1 class="page-title">
				<?php
				/* translators: %s: search query. */
				printf( esc_html__( 'Search Results for: %s', 'garage-theme' ), '<span>' . get_search_query() . '</span>' );
				?>
			</h1>
		</header>

		<div class="row">
			<div class="col-md-8">
				<?php if ( have_posts() ) : ?>
					<div class="search-results-list">
						<?php
						while ( have_posts() ) :
							the_post();
							?>
							<article id="post-<?php the_ID(); ?>" <?php post_class('search-result-item mb-4'); ?>>
								<header class="entry-header">
									<h2 class="entry-title"><a href="<?php the_permalink(); ?>" rel="bookmark"><?php the_title(); ?></a></h2>
									<?php if ( 'post' === get_post_type() ) : ?>
										<div class="entry-meta">
											<span class="posted-on"><i class="far fa-calendar-alt"></i> <?php echo get_the_date(); ?></span>
										</div>
									<?php endif; ?>
								</header>
								<div class="entry-summary">
									<?php the_excerpt(); ?>
								</div>
								<footer class="entry-footer">
									<a href="<?php the_permalink(); ?>" class="read-more">Read More <i class="fas fa-angle-right"></i></a>
								</footer>
							</article>
							<?php
						endwhile;
						the_posts_navigation();
						?>
					</div>
				<?php else : ?>
					<div class="no-results not-found">
						<p><?php esc_html_e( 'Sorry, but nothing matched your search terms. Please try again with some different keywords.', 'garage-theme' ); ?></p>
						<?php get_search_form(); ?>
					</div>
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
