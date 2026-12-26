<?php
/**
 * Single class.
 *
 * @package PEN
 */

get_header();

while ( have_posts() ) :
	the_post();
	$pen_c      = pen_course();
	$pen_tracks = get_the_terms( get_the_ID(), 'pen_track' );
	$pen_bring  = array_filter( array_map( 'trim', explode( "\n", (string) $pen_c['bring'] ) ) );
	?>
	<header class="pen-page-hero">
		<div class="pen-container">
			<?php pen_breadcrumbs(); ?>
			<?php if ( $pen_tracks && ! is_wp_error( $pen_tracks ) ) : ?>
				<span class="pen-eyebrow"><?php echo esc_html( $pen_tracks[0]->name ); ?></span>
			<?php endif; ?>
			<h1><?php the_title(); ?></h1>
			<p class="entry-meta">
				<?php echo esc_html( pen_course_dates( $pen_c ) ); ?>
				<?php echo $pen_c['location'] ? ' &middot; ' . esc_html( $pen_c['location'] ) : ''; ?>
			</p>
		</div>
	</header>

	<div class="pen-section">
		<div class="pen-container pen-layout">
			<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
				<?php if ( has_post_thumbnail() ) : ?>
					<figure class="pen-featured"><?php the_post_thumbnail( 'large' ); ?></figure>
				<?php endif; ?>

				<div class="entry-content">
					<?php the_content(); ?>

					<?php if ( $pen_c['prereqs'] ) : ?>
						<div class="pen-callout">
							<h3><?php esc_html_e( 'Prerequisites', 'pen' ); ?></h3>
							<?php echo wp_kses_post( wpautop( esc_html( $pen_c['prereqs'] ) ) ); ?>
						</div>
					<?php endif; ?>

					<?php if ( $pen_bring ) : ?>
						<h2><?php esc_html_e( 'What to Bring', 'pen' ); ?></h2>
						<ul class="pen-checklist">
							<?php foreach ( $pen_bring as $pen_item ) : ?>
								<li><?php echo esc_html( $pen_item ); ?></li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				</div>

				<?php
				/**
				 * After the class description (the Amelia integration adds its booking form here).
				 *
				 * @param array $pen_c Class details.
				 */
				do_action( 'pen_course_after_content', $pen_c );
				?>

				<?php if ( $pen_c['instructors'] ) : ?>
					<h2 style="margin-top:2.5rem"><?php esc_html_e( 'Your Instructors', 'pen' ); ?></h2>
					<div class="pen-grid pen-grid--3">
						<?php
						$pen_instructors = new WP_Query(
							array(
								'post_type'      => 'pen_instructor',
								'post__in'       => $pen_c['instructors'],
								'orderby'        => 'post__in',
								'posts_per_page' => count( $pen_c['instructors'] ),
								'no_found_rows'  => true,
							)
						);
						while ( $pen_instructors->have_posts() ) :
							$pen_instructors->the_post();
							get_template_part( 'template-parts/instructor-card' );
						endwhile;
						wp_reset_postdata();
						?>
					</div>
				<?php endif; ?>
			</article>

			<aside>
				<div class="pen-course-box">
					<?php if ( $pen_c['price'] ) : ?>
						<div class="pen-course-box__price"><?php echo esc_html( $pen_c['price'] ); ?></div>
					<?php endif; ?>
					<dl>
						<dt><?php esc_html_e( 'Date', 'pen' ); ?></dt>
						<dd><?php echo esc_html( pen_course_dates( $pen_c ) ); ?></dd>
						<?php if ( $pen_c['time'] ) : ?>
							<dt><?php esc_html_e( 'Time', 'pen' ); ?></dt>
							<dd><?php echo esc_html( $pen_c['time'] ); ?></dd>
						<?php endif; ?>
						<?php if ( $pen_c['duration'] ) : ?>
							<dt><?php esc_html_e( 'Length', 'pen' ); ?></dt>
							<dd><?php echo esc_html( $pen_c['duration'] ); ?></dd>
						<?php endif; ?>
						<?php if ( $pen_c['location'] ) : ?>
							<dt><?php esc_html_e( 'Where', 'pen' ); ?></dt>
							<dd><?php echo esc_html( $pen_c['location'] ); ?></dd>
						<?php endif; ?>
						<dt><?php esc_html_e( 'Level', 'pen' ); ?></dt>
						<dd><?php pen_level_badge( $pen_c ); ?></dd>
						<?php if ( null !== $pen_c['seats'] ) : ?>
							<dt><?php esc_html_e( 'Seats', 'pen' ); ?></dt>
							<dd><?php pen_seats_badge( $pen_c ); ?></dd>
						<?php endif; ?>
						<?php $pen_names = pen_course_instructor_names( $pen_c ); ?>
						<?php if ( $pen_names ) : ?>
							<dt><?php esc_html_e( 'Instructor', 'pen' ); ?></dt>
							<dd><?php echo esc_html( $pen_names ); ?></dd>
						<?php endif; ?>
					</dl>
					<?php pen_register_button( $pen_c ); ?>
				</div>
			</aside>
		</div>
	</div>
	<?php
endwhile;

get_footer();
