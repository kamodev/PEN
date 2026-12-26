<?php
/**
 * Home: training tracks.
 *
 * @package PEN
 */

if ( ! pen_show( 'tracks' ) ) {
	return;
}

?>
<section class="pen-section" id="tracks">
	<div class="pen-container">
		<div class="pen-section-head">
			<span class="pen-eyebrow"><?php esc_html_e( 'What We Teach', 'pen' ); ?></span>
			<h2><?php echo esc_html( pen_mod( 'pen_tracks_title' ) ); ?></h2>
			<p><?php echo esc_html( pen_mod( 'pen_tracks_text' ) ); ?></p>
		</div>
		<div class="pen-grid pen-grid--4">
			<?php
			for ( $pen_i = 1; $pen_i <= 4; $pen_i++ ) :
				$pen_title = pen_mod( "pen_track{$pen_i}_title" );
				if ( ! $pen_title ) {
					continue;
				}
				$pen_image = pen_mod( "pen_track{$pen_i}_image" );
				?>
				<a class="pen-track" href="<?php echo esc_url( pen_link( pen_mod( "pen_track{$pen_i}_url" ) ) ); ?>"<?php echo $pen_image ? ' style="background-image:url(' . esc_url( $pen_image ) . ')"' : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
					<span class="pen-track__icon"><?php pen_icon( pen_mod( "pen_track{$pen_i}_icon" ) ); ?></span>
					<h3><?php echo esc_html( $pen_title ); ?></h3>
					<p><?php echo esc_html( pen_mod( "pen_track{$pen_i}_text" ) ); ?></p>
					<span class="pen-track__more"><?php esc_html_e( 'Explore classes', 'pen' ); ?> &rarr;</span>
				</a>
			<?php endfor; ?>
		</div>
	</div>
</section>
