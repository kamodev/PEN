<?php
/**
 * Home: why train with us, with four reasons and a highlighted promise.
 *
 * @package PEN
 */

if ( ! pen_show( 'why' ) ) {
	return;
}

$pen_points = array_filter( array_map( 'trim', explode( "\n", (string) pen_mod( 'pen_why_points' ) ) ) );
?>
<section class="pen-section pen-section--alt" id="why">
	<div class="pen-container pen-why">
		<div class="pen-why__main">
			<span class="pen-eyebrow"><?php echo esc_html( pen_mod( 'pen_why_eyebrow' ) ); ?></span>
			<h2><?php echo esc_html( pen_mod( 'pen_why_title' ) ); ?></h2>
			<?php if ( $pen_points ) : ?>
				<ol class="pen-why__list">
					<?php foreach ( $pen_points as $pen_point ) : ?>
						<li><?php echo esc_html( $pen_point ); ?></li>
					<?php endforeach; ?>
				</ol>
			<?php endif; ?>
		</div>
		<?php if ( pen_mod( 'pen_why_callout_title' ) ) : ?>
			<aside class="pen-why__callout">
				<?php pen_icon( 'shield' ); ?>
				<h3><?php echo esc_html( pen_mod( 'pen_why_callout_title' ) ); ?></h3>
				<p><?php echo esc_html( pen_mod( 'pen_why_callout_text' ) ); ?></p>
			</aside>
		<?php endif; ?>
	</div>
</section>
