<?php
/**
 * The main template file
 *
 * @package Garage_Custom_Theme
 */

get_header();
?>

<main id="primary" class="site-main section-padding">
	<div class="container">
		
		<div class="page-header text-center">
			<h1 class="page-title">
				<?php 
				if ( is_home() && ! is_front_page() ) {
					single_post_title();
				} else {
					_e( 'Latest News', 'garage-theme' );
				}
				?>
			</h1>
		</div>

		<div class="row">
			<div class="col-md-8">
				<?php
				if ( have_posts() ) :
					while ( have_posts() ) :
						the_post();
						?>
						<article id="post-<?php the_ID(); ?>" <?php post_class('blog-post-card mb-4'); ?>>
							<?php if ( has_post_thumbnail() ) : ?>
								<div class="post-thumbnail">
									<a href="<?php the_permalink(); ?>">
										<?php the_post_thumbnail( 'large' ); ?>
									</a>
								</div>
							<?php endif; ?>
							
							<div class="post-content">
								<header class="entry-header">
									<h2 class="entry-title"><a href="<?php the_permalink(); ?>" rel="bookmark"><?php the_title(); ?></a></h2>
									<div class="entry-meta">
										<span class="posted-on"><i class="far fa-calendar-alt"></i> <?php echo get_the_date(); ?></span>
										<span class="byline"><i class="far fa-user"></i> <?php the_author(); ?></span>
										<span class="cat-links"><i class="far fa-folder"></i> <?php the_category(', '); ?></span>
									</div>
								</header>
								
								<div class="entry-summary">
									<?php the_excerpt(); ?>
								</div>
								
								<footer class="entry-footer">
									<a href="<?php the_permalink(); ?>" class="btn btn-secondary">Read More</a>
								</footer>
							</div>
						</article>
						<?php
					endwhile;
					the_posts_navigation();
				else :
					echo '<p>No posts found.</p>';
				endif;
				?>
			</div>
			
			<div class="col-md-4">
				<?php get_sidebar(); ?>
			</div>
		</div>

	</div>
</main>

<?php
get_footer();
