<?php
/**
 * Home: hero, with up to three buttons, a short proof line and an optional
 * photo card. Each extra element has a switch in Theme Settings → Display.
 *
 * @package PEN
 */

if ( ! pen_show( 'hero' ) ) {
	return;
}

$pen_image = pen_mod( 'pen_hero_image' );
$pen_style = $pen_image ? ' style="background-image:url(' . esc_url( $pen_image ) . ')"' : '';
// The photo card appears once a photo is set (Customize → Home: Hero).
$pen_show_card = pen_show( 'hero_card' ) && pen_mod( 'pen_hero_card_image' );
// The hero title may use <em> (accent color), <strong> and <br>.
$pen_title_tags = array(
	'em'     => array(),
	'br'     => array(),
	'strong' => array(),
);
$pen_buttons    = array(
	array( 'pen_hero_btn1', 'pen-btn', true, true ),
	array( 'pen_hero_btn2', 'pen-btn pen-btn--ghost', pen_show( 'hero_btn2' ), false ),
	array( 'pen_hero_btn3', 'pen-btn pen-btn--ghost', pen_show( 'hero_btn3' ), false ),
);
?>
<section class="pen-hero<?php echo $pen_show_card ? ' pen-hero--card' : ''; ?>"<?php echo $pen_style; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- URL escaped above. ?>>
	<div class="pen-container pen-hero__grid">
		<div class="pen-hero__content">
			<?php if ( pen_mod( 'pen_hero_eyebrow' ) ) : ?>
				<span class="pen-eyebrow"><?php echo esc_html( pen_mod( 'pen_hero_eyebrow' ) ); ?></span>
			<?php endif; ?>
			<h1><?php echo wp_kses( pen_mod( 'pen_hero_title' ), $pen_title_tags ); ?></h1>
			<p class="pen-hero__lead"><?php echo esc_html( pen_mod( 'pen_hero_text' ) ); ?></p>
			<div class="pen-hero__ctas">
				<?php
				foreach ( $pen_buttons as $pen_button ) :
					list( $pen_key, $pen_class, $pen_visible, $pen_arrow ) = $pen_button;

					$pen_label = pen_mod( $pen_key . '_text' );
					$pen_url   = pen_link( pen_mod( $pen_key . '_url' ) );
					if ( ! $pen_visible || ! $pen_label || ! $pen_url ) {
						continue;
					}
					?>
					<a class="<?php echo esc_attr( $pen_class ); ?>" href="<?php echo esc_url( $pen_url ); ?>"><?php echo esc_html( $pen_label ); ?><?php echo $pen_arrow ? ' ' . pen_get_icon( 'arrow' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- theme SVG. ?></a>
				<?php endforeach; ?>
			</div>
			<?php if ( pen_mod( 'pen_hero_proof' ) ) : ?>
				<p class="pen-hero__proof"><?php pen_icon( 'shield' ); ?><?php echo esc_html( pen_mod( 'pen_hero_proof' ) ); ?></p>
			<?php endif; ?>
		</div>

		<?php if ( $pen_show_card ) : ?>
			<figure class="pen-hero__card">
				<img src="<?php echo esc_url( pen_mod( 'pen_hero_card_image' ) ); ?>" alt="<?php echo esc_attr( pen_mod( 'pen_hero_card_alt' ) ); ?>">
				<?php if ( pen_mod( 'pen_hero_card_title' ) ) : ?>
					<figcaption class="pen-hero__card-caption">
						<strong><?php echo esc_html( pen_mod( 'pen_hero_card_title' ) ); ?></strong>
						<?php if ( pen_mod( 'pen_hero_card_text' ) ) : ?>
							<span><?php echo esc_html( pen_mod( 'pen_hero_card_text' ) ); ?></span>
						<?php endif; ?>
					</figcaption>
				<?php endif; ?>
			</figure>
		<?php endif; ?>
	</div>
</section>
