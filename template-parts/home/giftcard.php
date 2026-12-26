<?php
/**
 * Home: gift cards, with a checklist and a gift card illustration.
 *
 * @package PEN
 */

if ( ! pen_show( 'giftcard' ) ) {
	return;
}

$pen_points = array_filter( array_map( 'trim', explode( "\n", (string) pen_mod( 'pen_gift_points' ) ) ) );
$pen_url    = pen_link( pen_mod( 'pen_gift_btn_url' ) );
?>
<section class="pen-section pen-section--field" id="gift-cards">
	<div class="pen-container pen-split pen-split--gift">
		<div>
			<span class="pen-eyebrow"><?php echo esc_html( pen_mod( 'pen_gift_eyebrow' ) ); ?></span>
			<h2><?php echo esc_html( pen_mod( 'pen_gift_title' ) ); ?></h2>
			<p><?php echo esc_html( pen_mod( 'pen_gift_text' ) ); ?></p>
			<?php if ( $pen_points ) : ?>
				<ul class="pen-checklist">
					<?php foreach ( $pen_points as $pen_point ) : ?>
						<li><?php echo esc_html( $pen_point ); ?></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
			<?php if ( $pen_url && pen_mod( 'pen_gift_btn_text' ) ) : ?>
				<a class="pen-btn" href="<?php echo esc_url( $pen_url ); ?>"><?php echo esc_html( pen_mod( 'pen_gift_btn_text' ) ); ?></a>
			<?php endif; ?>
		</div>
		<div class="pen-giftcard" aria-hidden="true">
			<div class="pen-giftcard__top">
				<span class="pen-brand__mark">PEN</span>
				<span class="pen-giftcard__name"><?php bloginfo( 'name' ); ?></span>
			</div>
			<div class="pen-giftcard__label"><?php esc_html_e( 'Gift Card', 'pen' ); ?></div>
			<p class="pen-giftcard__note"><?php echo esc_html( pen_mod( 'pen_gift_card_note' ) ); ?></p>
		</div>
	</div>
</section>
