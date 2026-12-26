<?php
/**
 * Home: stats / trust strip.
 *
 * @package PEN
 */

if ( ! pen_show( 'stats' ) ) {
	return;
}
?>
<section class="pen-stats" aria-label="<?php esc_attr_e( 'By the numbers', 'pen' ); ?>">
	<div class="pen-container pen-stats__grid">
		<?php for ( $pen_i = 1; $pen_i <= 4; $pen_i++ ) : ?>
			<?php if ( pen_mod( "pen_stat{$pen_i}_num" ) ) : ?>
				<div class="pen-stat">
					<span class="pen-stat__num"><?php echo esc_html( pen_mod( "pen_stat{$pen_i}_num" ) ); ?></span>
					<span class="pen-stat__label"><?php echo esc_html( pen_mod( "pen_stat{$pen_i}_label" ) ); ?></span>
				</div>
			<?php endif; ?>
		<?php endfor; ?>
	</div>
</section>
