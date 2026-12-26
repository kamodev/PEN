<?php
/**
 * Home: private training & consulting band, with an image and a button.
 *
 * @package PEN
 */

if ( ! pen_show( 'private' ) ) {
	return;
}

$pen_url   = pen_link( pen_mod( 'pen_private_btn_url' ) );
$pen_image = pen_mod( 'pen_private_image' );
?>
<section class="pen-section pen-section--olive" id="private-training">
	<div class="pen-container <?php echo $pen_image ? 'pen-split' : 'pen-private--text'; ?>">
		<div>
			<span class="pen-eyebrow pen-eyebrow--light"><?php echo esc_html( pen_mod( 'pen_private_eyebrow' ) ); ?></span>
			<h2><?php echo esc_html( pen_mod( 'pen_private_title' ) ); ?></h2>
			<p><?php echo esc_html( pen_mod( 'pen_private_text' ) ); ?></p>
			<?php if ( $pen_url && pen_mod( 'pen_private_btn_text' ) ) : ?>
				<a class="pen-btn" href="<?php echo esc_url( $pen_url ); ?>"><?php echo esc_html( pen_mod( 'pen_private_btn_text' ) ); ?></a>
			<?php endif; ?>
		</div>
		<?php if ( $pen_image ) : ?>
			<div class="pen-split__media pen-split__media--plain">
				<img src="<?php echo esc_url( $pen_image ); ?>" alt="" loading="lazy">
			</div>
		<?php endif; ?>
	</div>
</section>
