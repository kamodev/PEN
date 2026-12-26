<?php
/**
 * Full site footer: about, Explore / Contact / Stay Ready columns, disclaimer
 * and legal links. Each part has a show/hide switch in Theme Settings → Display;
 * a column with widgets shows its widgets instead.
 *
 * @package PEN
 */

$pen_columns = array(
	1 => 'footer_explore',
	2 => 'footer_contact',
	3 => 'footer_stay',
);
?>
<footer class="pen-footer">
	<div class="pen-footer__top">
		<div class="pen-container pen-footer__grid">
			<?php if ( pen_show( 'footer_about' ) || pen_show( 'social' ) ) : ?>
				<div class="pen-footer__about">
					<?php if ( pen_show( 'footer_about' ) ) : ?>
						<h2 class="pen-footer__heading"><?php bloginfo( 'name' ); ?></h2>
						<p><?php echo esc_html( pen_mod( 'pen_footer_about' ) ); ?></p>
					<?php endif; ?>
					<?php
					if ( pen_show( 'social' ) ) {
						pen_social_links();
					}
					?>
				</div>
			<?php endif; ?>

			<?php foreach ( $pen_columns as $pen_i => $pen_switch ) : ?>
				<?php
				if ( ! pen_show( $pen_switch ) ) {
					continue;
				}
				?>
				<div class="pen-footer__col">
					<?php if ( is_active_sidebar( 'footer-' . $pen_i ) ) : ?>
						<?php dynamic_sidebar( 'footer-' . $pen_i ); ?>
					<?php else : ?>
						<?php pen_footer_default_column( $pen_i ); ?>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		</div>
	</div>

	<?php if ( pen_show( 'footer_disclaimer' ) && pen_mod( 'pen_footer_disclaimer' ) ) : ?>
		<div class="pen-footer__disclaimer">
			<div class="pen-container"><?php echo esc_html( pen_mod( 'pen_footer_disclaimer' ) ); ?></div>
		</div>
	<?php endif; ?>

	<div class="pen-footer__bottom">
		<div class="pen-container">
			<span>
				<?php
				$pen_copyright = pen_mod( 'pen_footer_copyright' );
				if ( $pen_copyright ) {
					echo esc_html( $pen_copyright );
				} else {
					echo '&copy; ' . esc_html( gmdate( 'Y' ) ) . ' ' . esc_html( get_bloginfo( 'name' ) ) . '. ' . esc_html__( 'All rights reserved.', 'pen' );
				}
				?>
			</span>
			<?php
			if ( pen_show( 'footer_legal' ) ) {
				ob_start();
				pen_render_menu( 'footer', array( 'depth' => 1 ) );
				$pen_legal = ob_get_clean();
				if ( '' !== trim( $pen_legal ) ) {
					echo '<nav aria-label="' . esc_attr__( 'Legal', 'pen' ) . '">' . $pen_legal . '</nav>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped by pen_render_menu().
				}
			}
			?>
		</div>
	</div>
</footer>
