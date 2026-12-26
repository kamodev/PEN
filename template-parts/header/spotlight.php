<?php
/**
 * Spotlight strip below the header: one featured offer with a link,
 * such as private training or a new course.
 *
 * @package PEN
 */

$pen_link_url = pen_link( pen_mod( 'pen_spotlight_url' ) );
?>
<aside class="pen-spotlight" aria-label="<?php esc_attr_e( 'Featured', 'pen' ); ?>">
	<div class="pen-container pen-spotlight__inner">
		<div class="pen-spotlight__text">
			<strong><?php echo esc_html( pen_mod( 'pen_spotlight_title' ) ); ?></strong>
			<?php if ( pen_mod( 'pen_spotlight_text' ) ) : ?>
				<span><?php echo esc_html( pen_mod( 'pen_spotlight_text' ) ); ?></span>
			<?php endif; ?>
		</div>
		<?php if ( $pen_link_url && pen_mod( 'pen_spotlight_link_text' ) ) : ?>
			<a class="pen-spotlight__link" href="<?php echo esc_url( $pen_link_url ); ?>"><?php echo esc_html( pen_mod( 'pen_spotlight_link_text' ) ); ?> <?php pen_icon( 'arrow' ); ?></a>
		<?php endif; ?>
	</div>
</aside>
