<?php
/**
 * Home: podcast, with up to three "listen on" links. Hidden until at least
 * one link is set in the Customizer.
 *
 * @package PEN
 */

if ( ! pen_show( 'podcast' ) ) {
	return;
}

$pen_links = array();
for ( $pen_i = 1; $pen_i <= 3; $pen_i++ ) {
	$pen_url = pen_link( pen_mod( "pen_podcast_link{$pen_i}_url" ) );
	if ( $pen_url && pen_mod( "pen_podcast_link{$pen_i}_label" ) ) {
		$pen_links[] = array( pen_mod( "pen_podcast_link{$pen_i}_label" ), pen_mod( "pen_podcast_link{$pen_i}_note" ), $pen_url );
	}
}
if ( ! $pen_links ) {
	return;
}
?>
<section class="pen-section pen-section--dark" id="podcast">
	<div class="pen-container pen-podcast">
		<div class="pen-section-head">
			<span class="pen-eyebrow"><?php echo esc_html( pen_mod( 'pen_podcast_eyebrow' ) ); ?></span>
			<h2><?php echo esc_html( pen_mod( 'pen_podcast_title' ) ); ?></h2>
			<p><?php echo esc_html( pen_mod( 'pen_podcast_text' ) ); ?></p>
		</div>
		<div class="pen-podcast__links">
			<?php foreach ( $pen_links as $pen_link ) : ?>
				<a class="pen-podcast__link" href="<?php echo esc_url( $pen_link[2] ); ?>" target="_blank" rel="noopener">
					<?php pen_icon( 'podcast' ); ?>
					<span><strong><?php echo esc_html( $pen_link[0] ); ?></strong><?php echo $pen_link[1] ? '<small>' . esc_html( $pen_link[1] ) . '</small>' : ''; ?></span>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>
