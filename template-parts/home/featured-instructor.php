<?php
/**
 * Home: meet your instructor — one instructor with photo, bio and a link.
 *
 * Uses the instructor chosen in the Customizer, or the first one by order.
 *
 * @package PEN
 */

if ( ! pen_show( 'featured_instructor' ) ) {
	return;
}

$pen_id = absint( pen_mod( 'pen_featured_instructor' ) );
if ( ! $pen_id || 'publish' !== get_post_status( $pen_id ) || 'pen_instructor' !== get_post_type( $pen_id ) ) {
	$pen_first = get_posts(
		array(
			'post_type'      => 'pen_instructor',
			'posts_per_page' => 1,
			'orderby'        => array(
				'menu_order' => 'ASC',
				'title'      => 'ASC',
			),
			'fields'         => 'ids',
		)
	);
	$pen_id    = $pen_first ? (int) $pen_first[0] : 0;
}
if ( ! $pen_id ) {
	return;
}

$pen_bio = has_excerpt( $pen_id ) ? get_the_excerpt( $pen_id ) : wp_trim_words( wp_strip_all_tags( get_post_field( 'post_content', $pen_id ) ), 70 );
?>
<section class="pen-section" id="meet-your-instructor">
	<div class="pen-container pen-split pen-split--instructor">
		<div class="pen-split__media">
			<?php
			if ( has_post_thumbnail( $pen_id ) ) {
				echo get_the_post_thumbnail( $pen_id, 'large', array( 'alt' => get_the_title( $pen_id ) ) );
			} else {
				echo '<div class="pen-placeholder" aria-hidden="true">' . pen_get_icon( 'user' ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}
			?>
		</div>
		<div>
			<span class="pen-eyebrow"><?php echo esc_html( pen_mod( 'pen_featured_eyebrow' ) ); ?></span>
			<h2><?php echo esc_html( get_the_title( $pen_id ) ); ?></h2>
			<?php $pen_role = get_post_meta( $pen_id, '_pen_role', true ); ?>
			<?php if ( $pen_role ) : ?>
				<p class="pen-instructor__role"><?php echo esc_html( $pen_role ); ?></p>
			<?php endif; ?>
			<p><?php echo esc_html( $pen_bio ); ?></p>
			<a class="pen-btn pen-btn--dark" href="<?php echo esc_url( get_permalink( $pen_id ) ); ?>">
				<?php
				/* translators: %s: instructor's first name. */
				echo esc_html( sprintf( __( 'Learn About %s', 'pen' ), strtok( get_the_title( $pen_id ), ' ' ) ) );
				?>
			</a>
		</div>
	</div>
</section>
