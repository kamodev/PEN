<?php
/**
 * Front page: hero, stats, training tracks, upcoming classes, gift cards,
 * why train with us, mission, meet your instructor, instructor grid, podcast,
 * private training, testimonials, resources, newsletter and a closing call to
 * action. The WooCommerce integration adds a gear section
 * (inc/woocommerce/template-functions.php). Every section has a show/hide
 * switch in Appearance → Theme Settings → Display.
 *
 * If a static front page is set and has content, that content is shown
 * after the mission section.
 *
 * @package PEN
 */

get_header();

$pen_sections = apply_filters(
	'pen_front_page_sections',
	array( 'hero', 'stats', 'tracks', 'classes', 'giftcard', 'why', 'mission', 'page-content', 'featured-instructor', 'instructors', 'podcast', 'private', 'testimonials', 'resources', 'newsletter', 'closing' )
);

foreach ( $pen_sections as $pen_section ) {
	// Integrations render their own sections (e.g. the WooCommerce gear grid).
	if ( has_action( 'pen_home_section_' . $pen_section ) ) {
		do_action( 'pen_home_section_' . $pen_section );
	} else {
		get_template_part( 'template-parts/home/' . $pen_section );
	}
}

get_footer();
