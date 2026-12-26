<?php
/**
 * Menus managed in Appearance → Theme Settings → Menus.
 *
 * Three menus (header navigation, footer "Explore" column, footer legal links)
 * can each come from:
 *   - a list edited in Theme Settings (label, link, new tab, show/hide), or
 *   - a WordPress menu (Appearance → Menus).
 * "Automatic" uses the WordPress menu when one is assigned to that location,
 * otherwise the Theme Settings list.
 *
 * The header button ("Find a Class") and the Find a Class page live here too.
 * Stored in the pen_menus option (separate from pen_settings).
 *
 * @package PEN
 */

/**
 * Menu source value meaning "use the WordPress menu assigned in Appearance → Menus".
 */
const PEN_MENU_WORDPRESS = 'wordpress'; // phpcs:ignore WordPress.WP.CapitalPDangit.MisspelledInText -- stored option value.

/**
 * Most items one Theme Settings menu can hold.
 */
const PEN_MENU_MAX_ITEMS = 30;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Menu locations managed here: key => label.
 *
 * @return array
 */
function pen_menu_locations() {
	return array(
		'primary' => __( 'Header navigation', 'pen' ),
		'explore' => __( 'Footer "Explore" column', 'pen' ),
		'footer'  => __( 'Footer legal links', 'pen' ),
	);
}

/**
 * Default items per location.
 *
 * @return array location => list of items.
 */
function pen_menu_defaults() {
	$item = function ( $label, $url, $show = true ) {
		return array(
			'label'   => $label,
			'url'     => $url,
			'new_tab' => false,
			'show'    => $show,
		);
	};
	return array(
		'primary' => array(
			$item( __( 'Home', 'pen' ), 'home' ),
			$item( __( 'Upcoming Classes', 'pen' ), 'find-a-class' ),
			$item( __( 'Instructors', 'pen' ), 'instructors' ),
			$item( __( 'Resources', 'pen' ), 'blog' ),
			$item( __( 'Gear', 'pen' ), 'shop' ),
			$item( __( 'About', 'pen' ), '/about/' ),
			$item( __( 'Contact', 'pen' ), '/contact/' ),
		),
		'explore' => array(
			$item( __( 'Home', 'pen' ), 'home' ),
			$item( __( 'Upcoming Classes', 'pen' ), 'find-a-class' ),
			$item( __( 'Past Classes', 'pen' ), 'past-classes' ),
			$item( __( 'Instructors', 'pen' ), 'instructors' ),
			$item( __( 'Resources', 'pen' ), 'blog' ),
			$item( __( 'Gear', 'pen' ), 'shop' ),
			$item( __( 'About', 'pen' ), '/about/' ),
			$item( __( 'Contact', 'pen' ), '/contact/' ),
		),
		'footer'  => array(
			$item( __( 'Privacy', 'pen' ), 'privacy' ),
			$item( __( 'Terms', 'pen' ), 'terms' ),
			$item( __( 'Refund Policy', 'pen' ), 'refunds' ),
		),
	);
}

/**
 * The stored pen_menus option, with defaults filled in.
 *
 * @return array
 */
function pen_menus_option() {
	$stored = get_option( 'pen_menus', array() );
	$stored = is_array( $stored ) ? $stored : array();
	$menus  = array_merge(
		array(
			'find_class_page' => 0,
			// The header button falls back to the older Customizer fields.
			'button_label'    => (string) get_theme_mod( 'pen_header_cta_text', __( 'Find a Class', 'pen' ) ),
			'button_url'      => (string) get_theme_mod( 'pen_header_cta_url', 'find-a-class' ),
		),
		$stored
	);
	foreach ( pen_menu_locations() as $location => $label ) {
		if ( ! isset( $menus[ 'items_' . $location ] ) || ! is_array( $menus[ 'items_' . $location ] ) ) {
			$defaults                      = pen_menu_defaults();
			$menus[ 'items_' . $location ] = $defaults[ $location ];
		}
		if ( ! isset( $menus[ 'source_' . $location ] ) ) {
			$menus[ 'source_' . $location ] = '';
		}
	}
	// "/classes/" was the old default button link; follow the Find a Class page instead.
	if ( '/classes/' === $menus['button_url'] ) {
		$menus['button_url'] = 'find-a-class';
	}
	return $menus;
}

/**
 * Where a location's menu comes from.
 *
 * @param string $location Menu location.
 * @return string 'theme' or PEN_MENU_WORDPRESS.
 */
function pen_menu_source( $location ) {
	$menus  = pen_menus_option();
	$source = $menus[ 'source_' . $location ];
	if ( 'theme' === $source || PEN_MENU_WORDPRESS === $source ) {
		return $source;
	}
	return has_nav_menu( $location ) ? PEN_MENU_WORDPRESS : 'theme';
}

/**
 * Visible items of a Theme Settings menu, with links resolved.
 *
 * Items switched off, or whose link doesn't apply on this site (such as
 * "shop" without WooCommerce), are left out.
 *
 * @param string $location Menu location.
 * @return array List of [ label, url, new_tab ].
 */
function pen_menu_items( $location ) {
	$menus = pen_menus_option();
	$items = array();
	foreach ( (array) $menus[ 'items_' . $location ] as $item ) {
		if ( empty( $item['show'] ) || '' === trim( (string) $item['label'] ) ) {
			continue;
		}
		$url = pen_link( (string) $item['url'] );
		if ( '' === $url ) {
			continue;
		}
		$items[] = array(
			'label'   => $item['label'],
			'url'     => $url,
			'new_tab' => ! empty( $item['new_tab'] ),
		);
	}
	return $items;
}

/**
 * Print a menu for a location.
 *
 * @param string $location Menu location.
 * @param array  $args     wp_nav_menu() arguments for WordPress menus; 'menu_class' is used for both.
 */
function pen_render_menu( $location, $args = array() ) {
	$args = array_merge(
		array(
			'theme_location' => $location,
			'container'      => false,
			'menu_class'     => 'menu',
			'depth'          => 2,
			'fallback_cb'    => false,
		),
		$args
	);

	if ( PEN_MENU_WORDPRESS === pen_menu_source( $location ) && has_nav_menu( $location ) ) {
		wp_nav_menu( $args );
		return;
	}

	$items = pen_menu_items( $location );
	if ( ! $items ) {
		return;
	}
	$current = untrailingslashit( set_url_scheme( home_url( add_query_arg( array() ) ) ) );
	echo '<ul class="' . esc_attr( $args['menu_class'] ) . '">';
	foreach ( $items as $item ) {
		$is_current = untrailingslashit( set_url_scheme( $item['url'] ) ) === $current;
		printf(
			'<li class="menu-item%1$s"><a href="%2$s"%3$s%4$s>%5$s</a></li>',
			$is_current ? ' current-menu-item' : '',
			esc_url( $item['url'] ),
			$item['new_tab'] ? ' target="_blank" rel="noopener"' : '',
			$is_current ? ' aria-current="page"' : '',
			esc_html( $item['label'] )
		);
	}
	echo '</ul>';
}

/**
 * Header button label and URL ([ '', '' ] when there is no button).
 *
 * @return array [ label, url ]
 */
function pen_header_button() {
	$menus = pen_menus_option();
	$label = trim( (string) $menus['button_label'] );
	$url   = pen_link( (string) $menus['button_url'] );
	return ( '' === $label || '' === $url ) ? array( '', '' ) : array( $label, $url );
}

/**
 * Sanitize the pen_menus option.
 *
 * @param mixed $input Raw input.
 * @return array
 */
function pen_sanitize_menus( $input ) {
	$input = is_array( $input ) ? $input : array();
	$out   = array(
		'find_class_page' => isset( $input['find_class_page'] ) ? absint( $input['find_class_page'] ) : 0,
		'button_label'    => isset( $input['button_label'] ) ? sanitize_text_field( $input['button_label'] ) : '',
		'button_url'      => isset( $input['button_url'] ) ? pen_sanitize_link( $input['button_url'] ) : '',
	);
	foreach ( pen_menu_locations() as $location => $label ) {
		$source                       = isset( $input[ 'source_' . $location ] ) ? (string) $input[ 'source_' . $location ] : '';
		$out[ 'source_' . $location ] = in_array( $source, array( 'theme', PEN_MENU_WORDPRESS ), true ) ? $source : '';

		$items = array();
		foreach ( (array) ( isset( $input[ 'items_' . $location ] ) ? $input[ 'items_' . $location ] : array() ) as $item ) {
			if ( ! is_array( $item ) ) {
				continue;
			}
			$label_text = isset( $item['label'] ) ? sanitize_text_field( $item['label'] ) : '';
			$url        = isset( $item['url'] ) ? pen_sanitize_link( $item['url'] ) : '';
			if ( '' === $label_text && '' === $url ) {
				continue; // Empty row.
			}
			$items[] = array(
				'label'   => $label_text,
				'url'     => $url,
				'new_tab' => ! empty( $item['new_tab'] ),
				'show'    => ! empty( $item['show'] ),
			);
		}
		$out[ 'items_' . $location ] = array_slice( $items, 0, PEN_MENU_MAX_ITEMS );
	}
	return $out;
}

/**
 * WordPress menus: class-list links follow the Find a Class page.
 *
 * A menu item that links to the theme's class list, or to "#find-a-class",
 * goes to the Find a Class page instead, so WordPress menus behave like the
 * theme's own menus.
 *
 * @param WP_Post[] $items Menu items.
 * @return WP_Post[]
 */
function pen_menu_find_class_links( $items ) {
	$archive = untrailingslashit( (string) get_post_type_archive_link( 'pen_course' ) );
	$target  = pen_find_class_url();
	foreach ( $items as $item ) {
		$url = (string) $item->url;
		if ( '#find-a-class' === substr( $url, -13 ) || ( $archive && untrailingslashit( strtok( $url, '#' ) ) === $archive && false === strpos( $url, '?' ) ) ) {
			$item->url = $target;
		}
	}
	return $items;
}
add_filter( 'wp_nav_menu_objects', 'pen_menu_find_class_links' );

/**
 * Register the option.
 */
function pen_register_menus_setting() {
	register_setting(
		'pen_menus',
		'pen_menus',
		array(
			'type'              => 'object',
			'sanitize_callback' => 'pen_sanitize_menus',
			'default'           => array(),
			'show_in_rest'      => false,
		)
	);
}
add_action( 'admin_init', 'pen_register_menus_setting' );
