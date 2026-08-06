/**
 * Main JavaScript File for Garage Theme
 */

(function($) {
	'use strict';

	// Mobile Menu Toggle
	$('.menu-toggle').on('click', function(e) {
		e.preventDefault();
		$('.main-navigation').toggleClass('toggled');
		$(this).attr('aria-expanded', $(this).attr('aria-expanded') === 'true' ? 'false' : 'true');
	});

	// Search Overlay
	$('.search-toggle').on('click', function(e) {
		e.preventDefault();
		$('.search-overlay').addClass('active');
		setTimeout(function() {
			$('.search-overlay .search-field').focus();
		}, 100);
	});

	$('.search-overlay-close').on('click', function() {
		$('.search-overlay').removeClass('active');
	});

	// Close search on escape key
	$(document).on('keyup', function(e) {
		if (e.key === "Escape" && $('.search-overlay').hasClass('active')) {
			$('.search-overlay').removeClass('active');
		}
	});

	// Sticky Header
	$(window).on('scroll', function() {
		if ($(window).scrollTop() > 40) {
			$('.site-header').addClass('header-scrolled');
		} else {
			$('.site-header').removeClass('header-scrolled');
		}
	});

	// Smooth scrolling for anchor links (exclude Bootstrap modal triggers)
	$('a[href^="#"]').not('[data-bs-toggle]').on('click', function(event) {
		var target = $(this.getAttribute('href'));
		if (target.length) {
			event.preventDefault();
			$('html, body').stop().animate({
				scrollTop: target.offset().top - 80 // Adjust for sticky header
			}, 1000);
			// Close mobile menu if open
			$('.main-navigation').removeClass('toggled');
		}
	});

	// Simple Filter for Gallery (Without Heavy Dependencies)
	$('.filter-btn').on('click', function() {
		var filterValue = $(this).attr('data-filter');
		
		// Update active class
		$('.filter-btn').removeClass('active');
		$(this).addClass('active');

		if(filterValue === '*') {
			$('.gallery-item').show(300);
		} else {
			$('.gallery-item').hide();
			$(filterValue).show(300);
		}
	});
	// Initialize GLightbox — use DOMContentLoaded to avoid timing issues
	document.addEventListener('DOMContentLoaded', function() {
		if (typeof GLightbox !== 'undefined') {
			const lightbox = GLightbox({
				selector: '.glightbox',
				touchNavigation: true,
				loop: true,
				autoplayVideos: true,
				openEffect: 'zoom',
				closeEffect: 'fade',
			});
		}
	});

})(jQuery);
