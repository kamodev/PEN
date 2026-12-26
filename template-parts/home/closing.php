<?php
/**
 * Home: closing call to action ("Ready to train?") with two buttons.
 *
 * @package PEN
 */

if ( ! pen_show( 'closing' ) ) {
	return;
}

$pen_btn1 = pen_link( pen_mod( 'pen_closing_btn1_url' ) );
$pen_btn2 = pen_link( pen_mod( 'pen_closing_btn2_url' ) );
?>
<section class="pen-section pen-closing" id="ready">
	<div class="pen-container">
		<h2><?php echo esc_html( pen_mod( 'pen_closing_title' ) ); ?></h2>
		<p><?php echo esc_html( pen_mod( 'pen_closing_text' ) ); ?></p>
		<div class="pen-closing__ctas">
			<?php if ( $pen_btn1 && pen_mod( 'pen_closing_btn1_text' ) ) : ?>
				<a class="pen-btn" href="<?php echo esc_url( $pen_btn1 ); ?>"><?php echo esc_html( pen_mod( 'pen_closing_btn1_text' ) ); ?></a>
			<?php endif; ?>
			<?php if ( $pen_btn2 && pen_mod( 'pen_closing_btn2_text' ) ) : ?>
				<a class="pen-btn pen-btn--dark" href="<?php echo esc_url( $pen_btn2 ); ?>"><?php echo esc_html( pen_mod( 'pen_closing_btn2_text' ) ); ?></a>
			<?php endif; ?>
		</div>
	</div>
</section>
