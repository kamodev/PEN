<?php
/**
 * External / affiliate products.
 *
 * Affiliate products have no product page of their own on this site:
 *   - In shop grids, related products and the front-page gear section, the
 *     product image and title link straight to the affiliate URL (new tab,
 *     rel="nofollow sponsored"), as does the "Buy product" button.
 *   - Visiting an affiliate product's page redirects to the affiliate URL,
 *     so the page never loads. Editors can still preview it while logged in.
 *
 * @package PEN
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Whether a product is an external (affiliate) product with a URL set.
 *
 * @param WC_Product|false|null $product Product.
 * @return bool
 */
function pen_wc_is_affiliate( $product ) {
	return $product && $product->is_type( 'external' ) && '' !== (string) $product->get_product_url();
}

/**
 * Before each loop item: swap the product link for the affiliate link.
 */
function pen_wc_external_loop_link_swap() {
	global $product;

	if ( pen_wc_is_affiliate( $product ) ) {
		remove_action( 'woocommerce_before_shop_loop_item', 'woocommerce_template_loop_product_link_open', 10 );
		add_action( 'woocommerce_before_shop_loop_item', 'pen_wc_external_loop_link_open', 10 );
	}
}
add_action( 'woocommerce_before_shop_loop_item', 'pen_wc_external_loop_link_swap', 1 );

/**
 * Open the loop link to the affiliate URL.
 */
function pen_wc_external_loop_link_open() {
	global $product;
	echo '<a href="' . esc_url( $product->get_product_url() ) . '" target="_blank" rel="nofollow sponsored noopener" class="woocommerce-LoopProduct-link woocommerce-loop-product__link">';
}

/**
 * After each loop item: restore the default link for the next product.
 */
function pen_wc_external_loop_link_restore() {
	global $product;

	if ( pen_wc_is_affiliate( $product ) ) {
		remove_action( 'woocommerce_before_shop_loop_item', 'pen_wc_external_loop_link_open', 10 );
		add_action( 'woocommerce_before_shop_loop_item', 'woocommerce_template_loop_product_link_open', 10 );
	}
}
add_action( 'woocommerce_after_shop_loop_item', 'pen_wc_external_loop_link_restore', 10 );

/**
 * Open the loop "Buy product" button in a new tab, marked as sponsored.
 *
 * @param array      $args    Button arguments.
 * @param WC_Product $product Product.
 * @return array
 */
function pen_wc_external_loop_button( $args, $product ) {
	if ( pen_wc_is_affiliate( $product ) ) {
		$args['attributes']['target'] = '_blank';
		$args['attributes']['rel']    = 'nofollow sponsored noopener';
	}
	return $args;
}
add_filter( 'woocommerce_loop_add_to_cart_args', 'pen_wc_external_loop_button', 10, 2 );

/**
 * Never load an affiliate product's page: send visitors to the affiliate URL.
 */
function pen_wc_external_redirect() {
	if ( ! is_singular( 'product' ) || is_preview() || is_customize_preview() ) {
		return;
	}
	$product = wc_get_product( get_queried_object_id() );
	if ( ! pen_wc_is_affiliate( $product ) ) {
		return;
	}
	// Let people who can edit the product see its page, e.g. to check it.
	if ( current_user_can( 'edit_post', $product->get_id() ) ) {
		return;
	}
	nocache_headers();
	// phpcs:ignore WordPress.Security.SafeRedirect.wp_redirect_wp_redirect -- the affiliate URL is off-site by design.
	wp_redirect( esc_url_raw( $product->get_product_url() ), 302, 'Preparedness Education Network' );
	exit;
}
add_action( 'template_redirect', 'pen_wc_external_redirect' );

/**
 * Keep affiliate product pages out of WordPress's XML sitemap.
 *
 * @param array  $args Sitemap query arguments.
 * @param string $post_type Post type.
 * @return array
 */
function pen_wc_external_sitemap( $args, $post_type ) {
	if ( 'product' === $post_type ) {
		$args['tax_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
			array(
				'taxonomy' => 'product_type',
				'field'    => 'slug',
				'terms'    => array( 'external' ),
				'operator' => 'NOT IN',
			),
		);
	}
	return $args;
}
add_filter( 'wp_sitemaps_posts_query_args', 'pen_wc_external_sitemap', 10, 2 );
