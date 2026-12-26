<?php
/**
 * Link keywords and the "Find a Class" page.
 *
 * Any link field in the theme (menus, buttons, the announcement bar) accepts
 * a keyword instead of a URL, for example "find-a-class" or "shop". A keyword
 * follows the site: "find-a-class" always points at the page chosen under
 * Appearance → Theme Settings → Menus, so every Find a Class button moves
 * together when that page changes.
 *
 * @package PEN
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Link keywords: keyword => label shown in the admin.
 *
 * @return array
 */
function pen_link_keywords() {
	return apply_filters(
		'pen_link_keywords',
		array(
			'find-a-class' => __( 'Find a Class page', 'pen' ),
			'home'         => __( 'Home page', 'pen' ),
			'classes'      => __( 'Class schedule (theme list)', 'pen' ),
			'past-classes' => __( 'Past classes', 'pen' ),
			'instructors'  => __( 'Instructors', 'pen' ),
			'blog'         => __( 'Blog / resources', 'pen' ),
			'shop'         => __( 'Shop (WooCommerce)', 'pen' ),
			'cart'         => __( 'Cart (WooCommerce)', 'pen' ),
			'account'      => __( 'My account (WooCommerce)', 'pen' ),
			'privacy'      => __( 'Privacy policy page', 'pen' ),
			'terms'        => __( 'Terms page (WooCommerce)', 'pen' ),
			'refunds'      => __( 'Refund & returns page', 'pen' ),
		)
	);
}

/**
 * URL for a link keyword ('' when it doesn't apply on this site, e.g. "shop"
 * without WooCommerce).
 *
 * @param string $keyword Keyword.
 * @return string
 */
function pen_keyword_url( $keyword ) {
	$woo = function_exists( 'wc_get_page_permalink' );
	switch ( $keyword ) {
		case 'find-a-class':
			$url = pen_find_class_url();
			break;
		case 'home':
			$url = home_url( '/' );
			break;
		case 'classes':
			$url = (string) get_post_type_archive_link( 'pen_course' );
			break;
		case 'past-classes':
			$url = add_query_arg( 'when', 'past', (string) get_post_type_archive_link( 'pen_course' ) );
			break;
		case 'instructors':
			$url = (string) get_post_type_archive_link( 'pen_instructor' );
			break;
		case 'blog':
			$blog = (int) get_option( 'page_for_posts' );
			$url  = $blog ? get_permalink( $blog ) : home_url( '/?post_type=post' );
			break;
		case 'shop':
			$url = $woo ? wc_get_page_permalink( 'shop' ) : '';
			break;
		case 'cart':
			$url = $woo ? wc_get_page_permalink( 'cart' ) : '';
			break;
		case 'account':
			$url = $woo ? wc_get_page_permalink( 'myaccount' ) : '';
			break;
		case 'privacy':
			$url = get_privacy_policy_url();
			break;
		case 'terms':
			$terms = $woo ? (int) wc_terms_and_conditions_page_id() : 0;
			$url   = $terms ? get_permalink( $terms ) : '';
			break;
		case 'refunds':
			$page = get_page_by_path( 'refund_returns' );
			$url  = ( $page && 'publish' === $page->post_status ) ? get_permalink( $page ) : '';
			break;
		default:
			$url = '';
	}
	return (string) apply_filters( 'pen_keyword_url', $url, $keyword );
}

/**
 * Shortcodes that show Amelia's class or event schedule.
 *
 * @return string[]
 */
function pen_schedule_shortcodes() {
	return apply_filters( 'pen_schedule_shortcodes', array( 'ameliaeventslistbooking', 'ameliaevents', 'ameliaeventscalendarbooking', 'ameliacatalogbooking', 'ameliacatalog', 'ameliastepbooking', 'ameliabooking' ) );
}

/**
 * The published page whose content shows an Amelia schedule, if any.
 *
 * Event lists are preferred over booking forms; the newest page wins a tie.
 *
 * @return int Page ID or 0.
 */
function pen_detect_schedule_page() {
	static $found = null;
	if ( null !== $found ) {
		return $found;
	}
	$found = 0;
	global $wpdb;
	foreach ( pen_schedule_shortcodes() as $tag ) {
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery -- a one-row lookup, cached for the request.
		$id = (int) $wpdb->get_var(
			$wpdb->prepare(
				"SELECT ID FROM {$wpdb->posts} WHERE post_type = 'page' AND post_status = 'publish' AND post_content LIKE %s ORDER BY post_date DESC LIMIT 1",
				'%' . $wpdb->esc_like( '[' . $tag ) . '%'
			)
		);
		if ( $id ) {
			$found = $id;
			break;
		}
	}
	return $found;
}

/**
 * Page that "Find a Class" links go to.
 *
 * The page chosen in Theme Settings → Menus; otherwise a page that shows an
 * Amelia schedule; otherwise none (the theme's class list is used).
 *
 * @return int Page ID or 0.
 */
function pen_find_class_page_id() {
	$menus  = pen_menus_option();
	$chosen = isset( $menus['find_class_page'] ) ? (int) $menus['find_class_page'] : 0;
	if ( $chosen && 'publish' === get_post_status( $chosen ) ) {
		return $chosen;
	}
	return pen_detect_schedule_page();
}

/**
 * URL every "Find a Class" link goes to.
 *
 * @return string
 */
function pen_find_class_url() {
	$page = pen_find_class_page_id();
	$url  = $page ? get_permalink( $page ) : get_post_type_archive_link( 'pen_course' );
	return (string) apply_filters( 'pen_find_class_url', $url );
}
