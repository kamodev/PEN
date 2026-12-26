<?php
/**
 * Minimal footer for checkout and funnel steps: copyright and legal links only.
 *
 * @package PEN
 */

?>
<footer class="pen-footer pen-footer--minimal">
	<div class="pen-footer__bottom">
		<div class="pen-container">
			<span>&copy; <?php echo esc_html( gmdate( 'Y' ) . ' ' . get_bloginfo( 'name' ) ); ?></span>
			<?php
			ob_start();
			pen_render_menu( 'footer', array( 'depth' => 1 ) );
			$pen_legal = ob_get_clean();
			if ( '' !== trim( $pen_legal ) ) {
				echo '<nav aria-label="' . esc_attr__( 'Legal', 'pen' ) . '">' . $pen_legal . '</nav>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped by pen_render_menu().
			}
			?>
		</div>
	</div>
</footer>
