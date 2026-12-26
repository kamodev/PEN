<?php
/**
 * Show / hide switches for the theme's elements, grouped by area
 * (Appearance → Theme Settings → Display).
 *
 * Each switch is stored in the pen_settings option as show_<item> = on|off.
 * Switches that replace an older Customizer checkbox still honour that
 * checkbox until the switch is saved.
 *
 * @package PEN
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Switch groups: area => [ label, items => [ item => [ label, legacy theme mod ] ] ].
 *
 * @return array
 */
function pen_display_groups() {
	return apply_filters(
		'pen_display_groups',
		array(
			'header' => array(
				__( 'Header', 'pen' ),
				array(
					'announcement' => array( __( 'Announcement bar', 'pen' ), 'pen_announce_enable' ),
					'spotlight'    => array( __( 'Spotlight strip below the header', 'pen' ), '' ),
					'nav'          => array( __( 'Navigation menu', 'pen' ), '' ),
					'search'       => array( __( 'Search icon', 'pen' ), '' ),
					'account'      => array( __( 'Account icon (WooCommerce)', 'pen' ), '' ),
					'cart'         => array( __( 'Cart icon (WooCommerce)', 'pen' ), '' ),
					'header_cta'   => array( __( 'Header button ("Find a Class")', 'pen' ), '' ),
				),
			),
			'home'   => array(
				__( 'Homepage', 'pen' ),
				array(
					'hero'                => array( __( 'Hero banner', 'pen' ), '' ),
					'hero_btn2'           => array( __( 'Hero: second button', 'pen' ), '' ),
					'hero_btn3'           => array( __( 'Hero: gift card button', 'pen' ), '' ),
					'hero_card'           => array( __( 'Hero: photo card', 'pen' ), '' ),
					'stats'               => array( __( 'Stats strip', 'pen' ), 'pen_stats_enable' ),
					'tracks'              => array( __( 'Training tracks', 'pen' ), '' ),
					'classes'             => array( __( 'Upcoming classes', 'pen' ), '' ),
					'giftcard'            => array( __( 'Gift cards', 'pen' ), '' ),
					'why'                 => array( __( 'Why train with us', 'pen' ), '' ),
					'mission'             => array( __( 'Mission', 'pen' ), '' ),
					'featured_instructor' => array( __( 'Meet your instructor', 'pen' ), '' ),
					'instructors'         => array( __( 'Instructor grid', 'pen' ), 'pen_instructors_enable' ),
					'podcast'             => array( __( 'Podcast', 'pen' ), '' ),
					'private'             => array( __( 'Private training & consulting', 'pen' ), '' ),
					'testimonials'        => array( __( 'Testimonials', 'pen' ), 'pen_testimonials_enable' ),
					'shop'                => array( __( 'Featured gear (WooCommerce)', 'pen' ), 'pen_shop_enable' ),
					'resources'           => array( __( 'Latest resources', 'pen' ), 'pen_resources_enable' ),
					'newsletter'          => array( __( 'Newsletter sign-up', 'pen' ), '' ),
					'closing'             => array( __( 'Closing call to action', 'pen' ), '' ),
				),
			),
			'footer' => array(
				__( 'Footer', 'pen' ),
				array(
					'footer_about'      => array( __( 'About text', 'pen' ), '' ),
					'social'            => array( __( 'Social icons', 'pen' ), '' ),
					'footer_explore'    => array( __( 'Explore links column', 'pen' ), '' ),
					'footer_contact'    => array( __( 'Contact column', 'pen' ), '' ),
					'footer_stay'       => array( __( '"Stay Ready" column', 'pen' ), '' ),
					'footer_disclaimer' => array( __( 'Disclaimer', 'pen' ), '' ),
					'footer_legal'      => array( __( 'Legal links', 'pen' ), '' ),
					'back_to_top'       => array( __( 'Back-to-top button', 'pen' ), '' ),
				),
			),
		)
	);
}

/**
 * Settings fields for the switches, in the format of pen_choice_fields().
 *
 * @return array
 */
function pen_display_fields() {
	$fields = array();
	foreach ( pen_display_groups() as $group ) {
		foreach ( $group[1] as $item => $def ) {
			$fields[ 'show_' . $item ] = array(
				array(
					'on'  => __( 'Show', 'pen' ),
					'off' => __( 'Hide', 'pen' ),
				),
				'on',
			);
		}
	}
	return $fields;
}

/**
 * Whether an element is switched on.
 *
 * @param string $item Item key, e.g. 'stats'.
 * @return bool
 */
function pen_show( $item ) {
	$key  = 'show_' . $item;
	$site = pen_site_settings();

	// An older Customizer checkbox applies until this switch has been saved.
	if ( ! isset( $site[ $key ] ) ) {
		foreach ( pen_display_groups() as $group ) {
			if ( ! empty( $group[1][ $item ][1] ) ) {
				$legacy = get_theme_mod( $group[1][ $item ][1], null );
				if ( null !== $legacy ) {
					return (bool) $legacy;
				}
			}
		}
	}

	return 'off' !== pen_setting( $key );
}
