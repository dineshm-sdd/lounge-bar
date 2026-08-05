<?php
/**
 * The template for the homepage
 *
 * @package Garage_Custom_Theme
 */

get_header();
?>

<main id="primary" class="site-main">

	<?php
	// 1. Hero Section
	get_template_part( 'template-parts/sections/section', 'hero' );

	// 2. About Section
	get_template_part( 'template-parts/sections/section', 'about' );

	// 3. Services Section
	get_template_part( 'template-parts/sections/section', 'services' );

	// 4. Vehicles Section
	get_template_part( 'template-parts/sections/section', 'vehicles' );

	// 5. Gallery Section
	get_template_part( 'template-parts/sections/section', 'gallery' );

	// 6. Team Section
	get_template_part( 'template-parts/sections/section', 'team' );

	// 7. Testimonials Section
	get_template_part( 'template-parts/sections/section', 'testimonials' );

	// 8. Blog Section
	get_template_part( 'template-parts/sections/section', 'blog' );
	?>

</main><!-- #main -->

<?php
get_footer();
