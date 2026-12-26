<?php
/**
 * Home: testimonials.
 *
 * @package PEN
 */

if ( ! pen_show( 'testimonials' ) ) {
	return;
}

$pen_quotes = new WP_Query(
	array(
		'post_type'      => 'pen_testimonial',
		'posts_per_page' => 3,
		'orderby'        => array(
			'menu_order' => 'ASC',
			'date'       => 'DESC',
		),
		'no_found_rows'  => true,
	)
);

if ( ! $pen_quotes->have_posts() ) {
	return;
}
?>
<section class="pen-section pen-section--dark" id="testimonials">
	<div class="pen-container">
		<div class="pen-section-head pen-section-head--center">
			<span class="pen-eyebrow"><?php esc_html_e( 'After Action Reports', 'pen' ); ?></span>
			<h2><?php esc_html_e( 'What Students Say', 'pen' ); ?></h2>
		</div>
		<div class="pen-grid pen-grid--3">
			<?php
			while ( $pen_quotes->have_posts() ) :
				$pen_quotes->the_post();
				$pen_rating   = (int) get_post_meta( get_the_ID(), '_pen_rating', true );
				$pen_rating   = $pen_rating ? max( 1, min( 5, $pen_rating ) ) : 5; // No rating saved: show five stars.
				$pen_course   = get_post_meta( get_the_ID(), '_pen_course', true );
				$pen_hometown = get_post_meta( get_the_ID(), '_pen_hometown', true );
				?>
				<figure class="pen-quote">
					<div class="pen-quote__stars" role="img" aria-label="<?php echo esc_attr( sprintf( /* translators: %d: rating */ __( '%d out of 5 stars', 'pen' ), $pen_rating ) ); ?>"><?php echo esc_html( str_repeat( '★', $pen_rating ) . str_repeat( '☆', 5 - $pen_rating ) ); ?></div>
					<blockquote><?php echo wp_kses_post( wpautop( get_the_content() ) ); ?></blockquote>
					<figcaption>
						<?php if ( has_post_thumbnail() ) : ?>
							<?php the_post_thumbnail( 'thumbnail', array( 'alt' => '' ) ); ?>
						<?php endif; ?>
						<span>
							<span class="pen-quote__name"><?php the_title(); ?></span>
							<span class="pen-quote__course"><?php echo esc_html( implode( ' · ', array_filter( array( $pen_course, $pen_hometown ) ) ) ); ?></span>
						</span>
					</figcaption>
				</figure>
			<?php endwhile; ?>
			<?php wp_reset_postdata(); ?>
		</div>
		<?php $pen_review_url = pen_link( pen_mod( 'pen_review_url' ) ); ?>
		<?php if ( $pen_review_url && pen_mod( 'pen_review_text' ) ) : ?>
			<div class="pen-section-foot">
				<a class="pen-track__more" href="<?php echo esc_url( $pen_review_url ); ?>"><?php echo esc_html( pen_mod( 'pen_review_text' ) ); ?> &rarr;</a>
			</div>
		<?php endif; ?>
	</div>
</section>
