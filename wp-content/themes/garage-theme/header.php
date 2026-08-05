<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @package Garage_Custom_Theme
 */
?>
<!doctype html>
<html <?php language_attributes(); ?>>

<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<!-- FontAwesome for Icons -->
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
		integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw=="
		crossorigin="anonymous" referrerpolicy="no-referrer" />

	<!-- Google Fonts -->
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link
		href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,100..900&family=IBM+Plex+Mono:wght@400;600;700&family=Inter:wght@300;400;600;700&display=swap"
		rel="stylesheet">

	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
		<?php wp_body_open(); ?>

	<div id="page" class="site">
		<a class="skip-link screen-reader-text"
			href="#primary"><?php esc_html_e('Skip to content', 'garage-theme'); ?></a>

		<header id="masthead" class="site-header sticky-header bg-dark text-light">

			<!-- Topbar: Contact info & Socials -->
			<div class="header-topbar">
				<div class="container">
					<div class="topbar-left">
							<?php
							$phone = get_theme_mod('contact_phone');
							$email = get_theme_mod('contact_email');
							if ($phone)
								echo '<span class="topbar-item"><i class="fas fa-phone-alt"></i> ' . esc_html($phone) . '</span>';
							if ($email)
								echo '<span class="topbar-item"><i class="fas fa-envelope"></i> ' . esc_html($email) . '</span>';
							?>
					</div>
					<div class="topbar-right">
							<?php
							$socials = array('facebook', 'twitter', 'instagram', 'linkedin');
							foreach ($socials as $network) {
								$url = get_theme_mod('social_' . $network);
								if ($url) {
									echo '<a href="' . esc_url($url) . '" target="_blank" class="social-icon"><i class="fab fa-' . esc_attr($network) . '"></i></a>';
								}
							}
							?>
					</div>
				</div>
			</div>

			<!-- Main Navbar -->
			<div class="header-main">
				<div class="container header-container">

					<div class="site-branding">
							<?php
							if (has_custom_logo()):
								the_custom_logo();
							else:
								?>
							<h1 class="site-title"><a href="<?php echo esc_url(home_url('/')); ?>"
									rel="home"><?php bloginfo('name'); ?></a></h1>
								<?php
								$garage_description = get_bloginfo('description', 'display');
								if ($garage_description || is_customize_preview()):
									?>
								<p class="site-description">
							
									<?php echo $garage_description; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
										</p>
								<?php endif;
							endif;
							?>
					</div><!-- .site-branding -->

					<nav id="site-navigation" class="main-navigation">
						<button class="menu-toggle" aria-controls="primary-menu" aria-expanded="false">
							<i class="fas fa-bars"></i>
							</button>
						<?php
						wp_nav_menu(
							array(
								'theme_location' => 'menu-1',
								'menu_id' => 'primary-menu',
								'container_class' => 'primary-menu-container',
							)
						);
						?>
					</nav><!-- #site-navigation -->

					<div class="header-actions">
						<button class="search-toggle" aria-label="Search">
							<i class="fas fa-search"></i>
						</button>
					</div>
				</div>
			</div>

			<!-- Search Overlay -->
			<div class="search-overlay">
				<div class="search-overlay-close"><i class="fas fa-times"></i></div>
					<div class="search-overlay-content">
					<?php get_search_form(); ?>
				</div>
			</div>

		</header><!-- #masthead -->

		<div id="content" class="site-content">