<?php
/**
 * The template for displaying single posts
 *
 * @package Garage_Custom_Theme
 */

get_header();
?>

<main id="primary" class="site-main section-padding">
	<div class="container">
		<div class="row">
			<div class="col-md-8">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<article id="post-<?php the_ID(); ?>" <?php post_class('single-post-view'); ?>>
						<?php if ( has_post_thumbnail() ) : ?>
							<div class="post-thumbnail mb-4">
								<?php the_post_thumbnail( 'full' ); ?>
							</div>
						<?php endif; ?>
						
						<header class="entry-header mb-4">
							<h1 class="entry-title"><?php the_title(); ?></h1>
							<div class="entry-meta">
								<span class="posted-on"><i class="far fa-calendar-alt"></i> <?php echo get_the_date(); ?></span>
								<span class="byline"><i class="far fa-user"></i> <?php the_author(); ?></span>
								<span class="cat-links"><i class="far fa-folder"></i> <?php the_category(', '); ?></span>
							</div>
						</header>
						
						<div class="entry-content mb-5">
							<?php
							the_content();
							wp_link_pages( array(
								'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'garage-theme' ),
								'after'  => '</div>',
							) );
							?>
						</div>
						
						<footer class="entry-footer mb-4">
							<?php
							$tags_list = get_the_tag_list( '', esc_html_x( ', ', 'list item separator', 'garage-theme' ) );
							if ( $tags_list ) {
								printf( '<span class="tags-links"><i class="fas fa-tags"></i> %1$s</span>', $tags_list ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
							}
							?>
						</footer>
					</article>
					
					<?php
					// Previous/next post navigation.
					the_post_navigation( array(
						'prev_text' => '<span class="nav-subtitle">' . esc_html__( 'Previous:', 'garage-theme' ) . '</span> <span class="nav-title">%title</span>',
						'next_text' => '<span class="nav-subtitle">' . esc_html__( 'Next:', 'garage-theme' ) . '</span> <span class="nav-title">%title</span>',
					) );

					// If comments are open or we have at least one comment, load up the comment template.
					if ( comments_open() || get_comments_number() ) :
						comments_template();
					endif;
				endwhile; // End of the loop.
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
