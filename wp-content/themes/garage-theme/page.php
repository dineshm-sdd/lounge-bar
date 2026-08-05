<?php
/**
 * The template for displaying all single pages
 *
 * @package Garage_Custom_Theme
 */

get_header();
?>

<main id="primary" class="site-main section-padding">
	<div class="container">
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
				<header class="entry-header text-center mb-5">
					<?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
				</header>
				
				<?php if ( has_post_thumbnail() ) : ?>
					<div class="post-thumbnail mb-4 text-center">
						<?php the_post_thumbnail( 'full' ); ?>
					</div>
				<?php endif; ?>

				<div class="entry-content">
					<?php
					the_content();
					wp_link_pages( array(
						'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'garage-theme' ),
						'after'  => '</div>',
					) );
					?>
				</div>
			</article>
			<?php
		endwhile; // End of the loop.
		?>
	</div>
</main>

<?php
get_footer();
