<?php
/**
 * Full site header: announcement bar, logo, navigation, search, actions and
 * the spotlight strip. Each element has a show/hide switch in Theme Settings → Display.
 *
 * @package PEN
 */

?>
<?php
list( $pen_btn_label, $pen_btn_url ) = pen_show( 'header_cta' ) ? pen_header_button() : array( '', '' );
?>
<?php
if ( pen_show( 'announcement' ) && pen_mod( 'pen_announce_text' ) ) :
	// Changes with the message, so a new announcement shows again after an old one was dismissed.
	$pen_announce_key = md5( pen_mod( 'pen_announce_text' ) );
	?>
	<div class="pen-announcement" id="pen-announcement" data-key="<?php echo esc_attr( $pen_announce_key ); ?>">
		<div class="pen-container">
			<span>
				<?php echo esc_html( pen_mod( 'pen_announce_text' ) ); ?>
				<?php if ( pen_mod( 'pen_announce_link' ) ) : ?>
					&nbsp;<a href="<?php echo esc_url( pen_link( pen_mod( 'pen_announce_link' ) ) ); ?>"><?php echo esc_html( pen_mod( 'pen_announce_link_text' ) ); ?> &rarr;</a>
				<?php endif; ?>
			</span>
			<button type="button" class="pen-announcement__close" aria-label="<?php esc_attr_e( 'Dismiss announcement', 'pen' ); ?>">&times;</button>
		</div>
	</div>
	<?php
	// Hide a dismissed bar before it is painted (main.js handles the close button).
	wp_print_inline_script_tag( "try{if(localStorage.getItem('pen-announce-" . $pen_announce_key . "')){document.getElementById('pen-announcement').classList.add('is-hidden');}}catch(e){}" );
endif;
?>

<header class="pen-header" id="masthead">
	<div class="pen-container pen-header__inner">
		<a class="pen-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
			<?php
			if ( has_custom_logo() ) {
				$pen_logo_id = get_theme_mod( 'custom_logo' );
				echo wp_get_attachment_image(
					$pen_logo_id,
					'full',
					false,
					array(
						'class' => 'custom-logo',
						'alt'   => get_bloginfo( 'name' ),
					)
				);
			} else {
				?>
				<span class="pen-brand__mark" aria-hidden="true">PEN</span>
				<span class="pen-brand__text">
					<span class="pen-brand__name"><?php bloginfo( 'name' ); ?></span>
					<?php if ( pen_mod( 'pen_brand_tagline' ) ) : ?>
						<span class="pen-brand__tag"><?php echo esc_html( pen_mod( 'pen_brand_tagline' ) ); ?></span>
					<?php endif; ?>
				</span>
			<?php } ?>
		</a>

		<nav class="pen-nav" id="pen-nav" aria-label="<?php esc_attr_e( 'Primary', 'pen' ); ?>">
			<?php
			if ( pen_show( 'nav' ) ) {
				pen_render_menu( 'primary' );
			}
			?>
			<?php if ( $pen_btn_label ) : ?>
				<div class="pen-nav__cta">
					<a class="pen-btn" href="<?php echo esc_url( $pen_btn_url ); ?>"><?php echo esc_html( $pen_btn_label ); ?></a>
				</div>
			<?php endif; ?>
		</nav>

		<div class="pen-header__actions">
			<?php if ( pen_show( 'search' ) ) : ?>
				<button type="button" class="pen-icon-link pen-search-toggle" aria-controls="pen-search-panel" aria-expanded="false">
					<span class="screen-reader-text"><?php esc_html_e( 'Search', 'pen' ); ?></span>
					<?php pen_icon( 'search' ); ?>
				</button>
			<?php endif; ?>
			<?php
			/**
			 * Extra header icons (the WooCommerce integration adds account and cart).
			 */
			do_action( 'pen_header_actions' );
			?>
			<?php if ( $pen_btn_label ) : ?>
				<a class="pen-btn pen-btn--sm pen-header__cta" href="<?php echo esc_url( $pen_btn_url ); ?>"><?php echo esc_html( $pen_btn_label ); ?></a>
			<?php endif; ?>
			<button type="button" class="pen-icon-link pen-menu-toggle" aria-controls="pen-nav" aria-expanded="false">
				<span class="screen-reader-text"><?php esc_html_e( 'Menu', 'pen' ); ?></span>
				<?php pen_icon( 'menu' ); ?>
			</button>
		</div>
	</div>

	<?php if ( pen_show( 'search' ) ) : ?>
		<div class="pen-search-panel" id="pen-search-panel" hidden>
			<div class="pen-container"><?php get_search_form(); ?></div>
		</div>
	<?php endif; ?>
</header>

<?php
if ( pen_show( 'spotlight' ) && pen_mod( 'pen_spotlight_title' ) ) {
	get_template_part( 'template-parts/header/spotlight' );
}
?>
