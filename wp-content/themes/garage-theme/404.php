<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @package Garage_Custom_Theme
 */

get_header();
?>

<main id="primary" class="site-main section-padding">
	<div class="container text-center">

		<section class="error-404 not-found">
			<header class="page-header mb-4">
				<h1 class="page-title display-1" style="font-size: 8rem; font-weight: bold; color: var(--primary-color);">404</h1>
				<h2 class="mb-4"><?php esc_html_e( 'Oops! That page can&rsquo;t be found.', 'garage-theme' ); ?></h2>
			</header>

			<div class="page-content mx-auto" style="max-width: 600px;">
				<p class="mb-4"><?php esc_html_e( 'It looks like nothing was found at this location. Maybe try a search?', 'garage-theme' ); ?></p>
				<?php get_search_form(); ?>
				
				<div class="mt-5">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn-primary"><i class="fas fa-home"></i> Back to Home</a>
				</div>
			</div>
		</section>

	</div>
</main>

<?php
get_footer();
