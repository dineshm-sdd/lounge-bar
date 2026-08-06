<?php
/**
 * The template for displaying single cocktails
 *
 * @package Garage_Custom_Theme
 */

get_header();

while ( have_posts() ) :
	the_post();

	// Store title for use outside the loop context
	$cocktail_title = get_the_title();

	// Fetch custom fields
	$price = get_post_meta(get_the_ID(), '_cocktail_price', true);
	$base_spirit = get_post_meta(get_the_ID(), '_cocktail_base_spirit', true);
	$style = get_post_meta(get_the_ID(), '_cocktail_style', true);
	$glass = get_post_meta(get_the_ID(), '_cocktail_glass', true);
	$flavor_profile = get_post_meta(get_the_ID(), '_cocktail_flavor_profile', true);
	$garnish = get_post_meta(get_the_ID(), '_cocktail_garnish', true);
	$mixologist = get_post_meta(get_the_ID(), '_cocktail_mixologist', true);
	$status = get_post_meta(get_the_ID(), '_cocktail_status', true);

	// Fetch ACF gallery (return_format=url so each item is a URL string)
	$gallery_images = function_exists('get_field') ? get_field('cocktail_gallery') : false;
?>

<main id="primary" class="site-main cocktail-single-main">
	
	<!-- Hero Section -->
	<section class="cocktail-hero position-relative d-flex align-items-center justify-content-center" style="min-height: 70vh; overflow: hidden;">
		<?php if (has_post_thumbnail()): ?>
			<div class="cocktail-hero-bg w-100 h-100 position-absolute top-0 start-0" style="background-image: url('<?php echo esc_url(get_the_post_thumbnail_url(get_the_ID(), 'full')); ?>'); background-size: cover; background-position: center; filter: brightness(0.6);"></div>
		<?php else: ?>
			<div class="cocktail-hero-bg w-100 h-100 position-absolute top-0 start-0" style="background-color: var(--secondary-color);"></div>
		<?php endif; ?>
		<div class="cocktail-hero-overlay w-100 h-100 position-absolute top-0 start-0" style="background: linear-gradient(to bottom, rgba(0,0,0,0.3) 0%, rgba(0,0,0,0.8) 100%);"></div>
		
		<div class="container cocktail-hero-content text-center position-relative z-1 pt-5 pb-5">
			<h1 class="cocktail-title display-2 fw-bold text-white mb-3 wow fadeInUp" style="font-family: 'Playfair Display', serif;"><?php the_title(); ?></h1>
			<?php if ($price): ?>
				<div class="cocktail-price-badge d-inline-block px-4 py-2 bg-primary text-dark rounded-pill fw-bold fs-4 wow fadeInUp" data-wow-delay="0.1s">$<?php echo esc_html($price); ?></div>
			<?php endif; ?>
			<div class="mt-5 wow fadeInUp" data-wow-delay="0.2s">
				<button class="btn btn-primary btn-lg reserve-btn rounded-pill px-5 py-3 text-uppercase fw-bold shadow-lg transition-transform" data-bs-toggle="modal" data-bs-target="#bookingModal" style="letter-spacing: 1px;">
					<i class="fas fa-calendar-check me-2"></i> Reserve a Table
				</button>
			</div>
		</div>
	</section>

	<section class="cocktail-details section-padding bg-dark text-light py-5">
		<div class="container py-4">
			<div class="row align-items-center g-5">
				<div class="col-lg-6 mb-5 mb-lg-0 wow fadeInLeft">
					<h2 class="mb-4 text-primary" style="font-family: 'Playfair Display', serif; font-size: 2.5rem;">The Experience</h2>
					<div class="cocktail-description lead mb-4" style="line-height: 1.8; color: #d1d1d1;">
						<?php the_content(); ?>
					</div>
				</div>
				<div class="col-lg-5 offset-lg-1 wow fadeInRight">
					<div class="cocktail-specs-card p-4 rounded-4 shadow-lg" style="background: rgba(255,255,255,0.05); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.1);">
						<h3 class="mb-4 border-bottom border-secondary pb-3" style="font-family: 'Playfair Display', serif;">Crafting Notes</h3>
						<ul class="list-unstyled cocktail-specs-list m-0 fs-5">
							<?php if ($base_spirit): ?>
								<li class="mb-3 d-flex justify-content-between border-bottom border-dark pb-2"><strong><i class="fas fa-wine-bottle me-2 text-primary"></i> Base Spirit</strong> <span class="text-white-50 text-end"><?php echo esc_html($base_spirit); ?></span></li>
							<?php endif; ?>
							<?php if ($glass): ?>
								<li class="mb-3 d-flex justify-content-between border-bottom border-dark pb-2"><strong><i class="fas fa-glass-whiskey me-2 text-primary"></i> Glassware</strong> <span class="text-white-50 text-end"><?php echo esc_html($glass); ?></span></li>
							<?php endif; ?>
							<?php if ($style): ?>
								<li class="mb-3 d-flex justify-content-between border-bottom border-dark pb-2"><strong><i class="fas fa-cocktail me-2 text-primary"></i> Style</strong> <span class="text-white-50 text-end"><?php echo esc_html($style); ?></span></li>
							<?php endif; ?>
							<?php if ($flavor_profile): ?>
								<li class="mb-3 d-flex justify-content-between border-bottom border-dark pb-2"><strong><i class="fas fa-leaf me-2 text-primary"></i> Flavor</strong> <span class="text-white-50 text-end"><?php echo esc_html($flavor_profile); ?></span></li>
							<?php endif; ?>
							<?php if ($garnish): ?>
								<li class="mb-3 d-flex justify-content-between border-bottom border-dark pb-2"><strong><i class="fas fa-lemon me-2 text-primary"></i> Garnish</strong> <span class="text-white-50 text-end"><?php echo esc_html($garnish); ?></span></li>
							<?php endif; ?>
							<?php if ($mixologist): ?>
								<li class="mb-3 d-flex justify-content-between border-bottom border-dark pb-2"><strong><i class="fas fa-user-tie me-2 text-primary"></i> Mixologist</strong> <span class="text-white-50 text-end"><?php echo esc_html($mixologist); ?></span></li>
							<?php endif; ?>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</section>

	<?php if ($gallery_images): ?>
	<section class="cocktail-gallery-section py-5" style="background-color: #111;">
		<div class="container py-4">
			<div class="section-heading text-center mb-5 wow fadeInUp">
				<h2 class="text-primary" style="font-family: 'Playfair Display', serif; font-size: 2.5rem;">Gallery</h2>
				<p class="text-muted fs-5">A closer look at this masterpiece.</p>
			</div>
			<div class="row g-4">
				<?php foreach ($gallery_images as $image): ?>
					<div class="col-md-4 col-sm-6 wow zoomIn">
						<a href="<?php echo esc_url($image); ?>" class="glightbox gallery-item d-block position-relative overflow-hidden rounded shadow-lg group" data-gallery="cocktail-gallery" style="aspect-ratio: 1/1;">
							<img src="<?php echo esc_url($image); ?>" alt="Gallery Image" class="img-fluid w-100 h-100 object-fit-cover transition-all duration-300" style="transition: transform 0.5s ease;">
							<div class="gallery-overlay position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center opacity-0 transition-all duration-300" style="background: rgba(0,0,0,0.5); transition: opacity 0.3s ease;">
								<i class="fas fa-search-plus fa-3x text-white"></i>
							</div>
						</a>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php endif; ?>

</main>

<!-- Booking Modal -->
<div class="modal fade" id="bookingModal" tabindex="-1" aria-labelledby="bookingModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content text-light border-0" style="background: #1a1a1a; box-shadow: 0 20px 50px rgba(0,0,0,0.5);">
      <div class="modal-header border-bottom border-dark p-4">
        <h3 class="modal-title text-primary m-0" id="bookingModalLabel" style="font-family: 'Playfair Display', serif;">Reserve a Table</h3>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-5">
        <p class="mb-4 fs-5">Secure your spot to experience the <strong><?php echo esc_html( $cocktail_title ); ?></strong>. Please fill out the details below.</p>
        <form action="#" method="POST" id="bookingForm">
          <div class="row g-4">
          	<div class="col-md-6">
	            <label for="bookingName" class="form-label text-muted">Full Name</label>
	            <input type="text" class="form-control bg-dark text-light border-dark py-3 px-4 rounded-3" id="bookingName" placeholder="John Doe" required>
	          </div>
	          <div class="col-md-6">
	            <label for="bookingEmail" class="form-label text-muted">Email Address</label>
	            <input type="email" class="form-control bg-dark text-light border-dark py-3 px-4 rounded-3" id="bookingEmail" placeholder="john@example.com" required>
	          </div>
	          <div class="col-md-4">
	            <label for="bookingDate" class="form-label text-muted">Date</label>
	            <input type="date" class="form-control bg-dark text-light border-dark py-3 px-4 rounded-3" id="bookingDate" required>
	          </div>
	          <div class="col-md-4">
	            <label for="bookingTime" class="form-label text-muted">Time</label>
	            <input type="time" class="form-control bg-dark text-light border-dark py-3 px-4 rounded-3" id="bookingTime" required>
	          </div>
	          <div class="col-md-4">
	            <label for="bookingGuests" class="form-label text-muted">Guests</label>
	            <select class="form-select bg-dark text-light border-dark py-3 px-4 rounded-3" id="bookingGuests" required>
	              <option value="1">1 Person</option>
	              <option value="2" selected>2 People</option>
	              <option value="3">3 People</option>
	              <option value="4">4 People</option>
	              <option value="5">5+ People</option>
	            </select>
	          </div>
          </div>
          <div class="mt-5">
            <button type="submit" class="btn btn-primary w-100 py-3 rounded-pill text-uppercase fw-bold fs-5 shadow-sm" style="letter-spacing: 1px;">Confirm Reservation</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<style>
/* Scoped inline styles for wow effects and hover states */
.gallery-item:hover img {
	transform: scale(1.1) !important;
}
.gallery-item:hover .gallery-overlay {
	opacity: 1 !important;
}
.reserve-btn:hover {
	transform: translateY(-3px);
	box-shadow: 0 10px 20px rgba(var(--bs-primary-rgb), 0.4) !important;
}
.cocktail-specs-card li:last-child {
	border-bottom: none !important;
}
</style>

<?php
endwhile;
get_footer();
