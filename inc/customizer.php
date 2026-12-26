<?php
/**
 * Customizer settings: content for the announcement bar, spotlight strip,
 * hero, homepage sections, newsletter, social links and footer. Show/hide
 * switches, menus and the header button are in Theme Settings. Colors live in Theme Settings
 * (inc/settings.php) and are also editable here with live preview.
 *
 * @package PEN
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Default values for every theme mod.
 *
 * @return array
 */
function pen_defaults() {
	$defaults = array(
		'pen_announce_text'       => __( 'New Stop the Bleed & Family Preparedness classes added — seats are limited.', 'pen' ),
		'pen_announce_link'       => 'find-a-class',
		'pen_announce_link_text'  => __( 'View schedule', 'pen' ),

		'pen_brand_tagline'       => __( 'Train · Prepare · Lead', 'pen' ),
		'pen_spotlight_title'     => __( 'Private training for your group', 'pen' ),
		'pen_spotlight_text'      => __( 'Churches, schools, businesses and neighborhood groups — we bring the class to you.', 'pen' ),
		'pen_spotlight_link_text' => __( 'Request private training', 'pen' ),
		'pen_spotlight_url'       => '#private-training',

		'pen_hero_eyebrow'        => __( 'Preparedness Education Network', 'pen' ),
		'pen_hero_title'          => __( 'Be the one who is <em>ready</em>.', 'pen' ),
		'pen_hero_text'           => __( 'Hands-on training in emergency medicine, personal protection, and family preparedness — taught by experienced instructors, built for everyday people.', 'pen' ),
		'pen_hero_image'          => '',
		'pen_hero_btn1_text'      => __( 'Find a Class', 'pen' ),
		'pen_hero_btn1_url'       => 'find-a-class',
		'pen_hero_btn2_text'      => __( 'Free Preparedness Guide', 'pen' ),
		'pen_hero_btn2_url'       => '#newsletter',
		'pen_hero_btn3_text'      => __( 'Give a Gift Card', 'pen' ),
		'pen_hero_btn3_url'       => '#gift-cards',
		'pen_hero_proof'          => __( 'Small classes. Hands-on practice. Beginner-friendly instructors.', 'pen' ),
		'pen_hero_card_image'     => '',
		'pen_hero_card_alt'       => '',
		'pen_hero_card_title'     => __( 'Learn by doing', 'pen' ),
		'pen_hero_card_text'      => __( 'Every class is hands-on: you practice each skill until you can do it yourself, not just watch slides.', 'pen' ),

		'pen_tracks_title'        => __( 'Training Tracks', 'pen' ),
		'pen_tracks_text'         => __( 'Build real capability one skill at a time. Every track starts at the fundamentals and progresses to scenario-based training.', 'pen' ),

		'pen_classes_title'       => __( 'Upcoming Classes', 'pen' ),
		'pen_classes_text'        => __( 'Small class sizes, real-world scenarios, and instructors who have done it for a living.', 'pen' ),
		'pen_classes_count'       => 5,

		'pen_mission_eyebrow'     => __( 'Our Mission', 'pen' ),
		'pen_mission_title'       => __( 'Preparedness is a skill. Skills can be taught.', 'pen' ),
		'pen_mission_text'        => __( 'We believe capable citizens make resilient families and communities. Our network brings together instructors, curriculum and resources so anyone can go from uncertain to ready.', 'pen' ),
		'pen_mission_points'      => "Instructor-led, hands-on classes\nCurriculum that builds from fundamentals\nFree guides, checklists and articles\nA community that trains together",
		'pen_mission_image'       => '',
		'pen_mission_btn_text'    => __( 'About the Network', 'pen' ),
		'pen_mission_btn_url'     => '/about/',

		'pen_gift_eyebrow'        => __( 'Gift cards', 'pen' ),
		'pen_gift_title'          => __( 'Give someone the skills to be ready.', 'pen' ),
		'pen_gift_text'           => __( 'A gift card covers any class, in any amount — a practical present for birthdays, holidays, graduations or a new homeowner.', 'pen' ),
		'pen_gift_points'         => "Choose any amount\nSent by email right away\nGood for any scheduled class\nOne simple code to redeem",
		'pen_gift_btn_text'       => __( 'Buy a Gift Card', 'pen' ),
		'pen_gift_btn_url'        => 'shop',
		'pen_gift_card_note'      => __( 'Good toward any class or private training session.', 'pen' ),

		'pen_why_eyebrow'         => __( 'Why train with us', 'pen' ),
		'pen_why_title'           => __( 'Steady, practical training for everyday people.', 'pen' ),
		'pen_why_points'          => "Hands-on practice instead of lectures and slides.\nMedical, safety and home-readiness skills organized around real life.\nWelcoming to beginners, families and experienced students alike.\nA clear next class to take when you finish each one.",
		'pen_why_callout_title'   => __( 'Prepared, not scared.', 'pen' ),
		'pen_why_callout_text'    => __( 'We teach confidence and readiness — never fear, hype or gimmicks.', 'pen' ),

		'pen_featured_eyebrow'    => __( 'Meet your instructor', 'pen' ),
		'pen_featured_instructor' => 0,

		'pen_podcast_eyebrow'     => __( 'Podcast', 'pen' ),
		'pen_podcast_title'       => __( 'Listen and learn on the go', 'pen' ),
		'pen_podcast_text'        => __( 'Conversations with our instructors and guests on preparedness, safety and self-reliance.', 'pen' ),

		'pen_private_eyebrow'     => __( 'Private training & consulting', 'pen' ),
		'pen_private_title'       => __( 'Training built around your home, group or organization.', 'pen' ),
		'pen_private_text'        => __( 'One-on-one lessons, private group classes, home-readiness planning and preparedness consulting for businesses, churches and community groups. Tell us what you need and we will plan it with you.', 'pen' ),
		'pen_private_btn_text'    => __( 'Request Information', 'pen' ),
		'pen_private_btn_url'     => '/contact/',
		'pen_private_image'       => '',

		'pen_review_text'         => __( 'Leave a review', 'pen' ),
		'pen_review_url'          => '',

		'pen_closing_title'       => __( 'Ready to train?', 'pen' ),
		'pen_closing_text'        => __( 'Browse upcoming class dates, or ask us about private training and group sessions.', 'pen' ),
		'pen_closing_btn1_text'   => __( 'Find a Class', 'pen' ),
		'pen_closing_btn1_url'    => 'find-a-class',
		'pen_closing_btn2_text'   => __( 'Contact Us', 'pen' ),
		'pen_closing_btn2_url'    => '/contact/',

		'pen_news_title'          => __( 'Get the Free Family Preparedness Checklist', 'pen' ),
		'pen_news_text'           => __( 'Join the network for new class dates, training tips and our 72-hour kit checklist. No spam — unsubscribe anytime.', 'pen' ),
		'pen_news_action'         => '',
		'pen_news_field'          => 'email',
		'pen_news_button'         => __( 'Send My Checklist', 'pen' ),
		'pen_news_image'          => '',

		'pen_footer_about'        => __( 'The Preparedness Education Network connects everyday people with practical, instructor-led training in emergency medicine, safety and self-reliance.', 'pen' ),
		'pen_footer_disclaimer'   => __( 'Training content is for educational purposes only. Always follow applicable laws and seek professional medical care in an emergency.', 'pen' ),
		'pen_footer_copyright'    => '',
		'pen_contact_email'       => '',
		'pen_contact_phone'       => '',
		'pen_contact_address'     => '',
	);

	$stats = array(
		1 => array( '2,500+', __( 'Students Trained', 'pen' ) ),
		2 => array( '40+', __( 'Classes per Year', 'pen' ) ),
		3 => array( '12', __( 'Certified Instructors', 'pen' ) ),
		4 => array( '4.9★', __( 'Average Rating', 'pen' ) ),
	);
	foreach ( $stats as $i => $stat ) {
		$defaults[ "pen_stat{$i}_num" ]   = $stat[0];
		$defaults[ "pen_stat{$i}_label" ] = $stat[1];
	}

	$tracks = array(
		1 => array( 'medical', __( 'Emergency Medical', 'pen' ), __( 'Stop the Bleed, trauma first aid, CPR and austere medicine.', 'pen' ) ),
		2 => array( 'shield', __( 'Personal Protection', 'pen' ), __( 'Situational awareness, de-escalation and defensive skills.', 'pen' ) ),
		3 => array( 'home', __( 'Family Preparedness', 'pen' ), __( 'Go-bags, home plans, water, food storage and power.', 'pen' ) ),
		4 => array( 'radio', __( 'Comms & Navigation', 'pen' ), __( 'Ham radio basics, land navigation and grid-down planning.', 'pen' ) ),
	);
	foreach ( $tracks as $i => $track ) {
		$defaults[ "pen_track{$i}_icon" ]  = $track[0];
		$defaults[ "pen_track{$i}_title" ] = $track[1];
		$defaults[ "pen_track{$i}_text" ]  = $track[2];
		$defaults[ "pen_track{$i}_url" ]   = 'find-a-class';
		$defaults[ "pen_track{$i}_image" ] = '';
	}

	for ( $i = 1; $i <= 3; $i++ ) {
		$defaults[ "pen_podcast_link{$i}_label" ] = '';
		$defaults[ "pen_podcast_link{$i}_note" ]  = '';
		$defaults[ "pen_podcast_link{$i}_url" ]   = '';
	}

	$social = array( 'facebook', 'instagram', 'youtube', 'x', 'rumble', 'podcast' );
	foreach ( $social as $network ) {
		$defaults[ "pen_social_{$network}" ] = '';
	}

	return apply_filters( 'pen_defaults', $defaults );
}

/**
 * Get a theme mod with the theme's default.
 *
 * @param string $key Setting key.
 * @return mixed
 */
function pen_mod( $key ) {
	$defaults = pen_defaults();
	return get_theme_mod( $key, isset( $defaults[ $key ] ) ? $defaults[ $key ] : '' );
}

/**
 * Sanitize a checkbox.
 *
 * @param mixed $value Value.
 * @return bool
 */
function pen_sanitize_checkbox( $value ) {
	return (bool) $value;
}

/**
 * Sanitize a link that may be a keyword ("find-a-class"), relative
 * ("/classes/", "#newsletter") or absolute.
 *
 * @param string $value Value.
 * @return string
 */
function pen_sanitize_link( $value ) {
	$value = trim( (string) $value );
	if ( '' === $value ) {
		return '';
	}
	if ( array_key_exists( $value, pen_link_keywords() ) ) {
		return $value;
	}
	if ( 0 === strpos( $value, '#' ) ) {
		return '#' . sanitize_html_class( substr( $value, 1 ) );
	}
	$url = esc_url_raw( $value, array( 'http', 'https', 'mailto', 'tel' ) );
	return '' !== $url ? $url : esc_url_raw( home_url( $value ) );
}

/**
 * Resolve a stored link to an absolute URL for output.
 *
 * @param string $value Stored link.
 * @return string
 */
function pen_link( $value ) {
	if ( '' === $value ) {
		return '';
	}
	if ( array_key_exists( $value, pen_link_keywords() ) ) {
		return pen_keyword_url( $value );
	}
	if ( 0 === strpos( $value, '#' ) || preg_match( '#^(https?:|mailto:|tel:)#i', $value ) ) {
		return $value;
	}
	return home_url( $value );
}

/**
 * Sanitize the track icon choice.
 *
 * @param string $value Value.
 * @return string
 */
function pen_sanitize_icon( $value ) {
	return array_key_exists( $value, pen_track_icon_choices() ) ? $value : 'shield';
}

/**
 * Register Customizer panels, sections and controls.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager.
 */
function pen_customize_register( $wp_customize ) {
	$d = pen_defaults();

	$add = function ( $id, $section, $label, $type = 'text', $extra = array() ) use ( $wp_customize, $d ) {
		$sanitize = array(
			'text'     => 'sanitize_text_field',
			'textarea' => 'sanitize_textarea_field',
			'html'     => 'wp_kses_post',
			'link'     => 'pen_sanitize_link',
			'url'      => 'esc_url_raw',
			'checkbox' => 'pen_sanitize_checkbox',
			'number'   => 'absint',
			'color'    => 'sanitize_hex_color',
			'image'    => 'esc_url_raw',
			'icon'     => 'pen_sanitize_icon',
			'email'    => 'sanitize_email',
		);

		$wp_customize->add_setting(
			$id,
			array(
				'default'           => isset( $d[ $id ] ) ? $d[ $id ] : '',
				'sanitize_callback' => $sanitize[ $type ],
			)
		);

		$args = array_merge(
			array(
				'label'   => $label,
				'section' => $section,
			),
			$extra
		);

		if ( 'color' === $type ) {
			$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, $id, $args ) );
		} elseif ( 'image' === $type ) {
			$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, $id, $args ) );
		} else {
			$control_type = array(
				'html' => 'textarea',
				'link' => 'text',
				'icon' => 'select',
			);
			if ( ! isset( $extra['type'] ) ) {
				$args['type'] = isset( $control_type[ $type ] ) ? $control_type[ $type ] : $type;
			}
			if ( 'icon' === $type ) {
				$args['choices'] = pen_track_icon_choices();
			}
			$wp_customize->add_control( $id, $args );
		}
	};

	$wp_customize->add_panel(
		'pen_theme',
		array(
			'title'    => __( 'PEN Theme Options', 'pen' ),
			'priority' => 30,
		)
	);

	$sections = array(
		'pen_brand'     => __( 'Colors', 'pen' ),
		'pen_announce'  => __( 'Announcement Bar', 'pen' ),
		'pen_header'    => __( 'Header', 'pen' ),
		'pen_spotlight' => __( 'Spotlight Strip', 'pen' ),
		'pen_hero'      => __( 'Home: Hero', 'pen' ),
		'pen_stats'     => __( 'Home: Stats Strip', 'pen' ),
		'pen_tracks'    => __( 'Home: Training Tracks', 'pen' ),
		'pen_classes'   => __( 'Home: Upcoming Classes', 'pen' ),
		'pen_gift'      => __( 'Home: Gift Cards', 'pen' ),
		'pen_why'       => __( 'Home: Why Train With Us', 'pen' ),
		'pen_mission'   => __( 'Home: Mission', 'pen' ),
		'pen_featured'  => __( 'Home: Meet Your Instructor', 'pen' ),
		'pen_podcast'   => __( 'Home: Podcast', 'pen' ),
		'pen_private'   => __( 'Home: Private Training', 'pen' ),
		'pen_sections'  => __( 'Home: Testimonials', 'pen' ),
		'pen_closing'   => __( 'Home: Closing Call to Action', 'pen' ),
		'pen_news'      => __( 'Newsletter', 'pen' ),
		'pen_social'    => __( 'Social Links', 'pen' ),
		'pen_footer'    => __( 'Footer', 'pen' ),
	);
	foreach ( $sections as $id => $title ) {
		$wp_customize->add_section(
			$id,
			array(
				'title' => $title,
				'panel' => 'pen_theme',
			)
		);
	}

	$link_help = array( 'description' => __( 'A keyword such as find-a-class, shop or blog (list in Theme Settings → Menus), a page path ("/about/"), a full URL, or an anchor ("#newsletter").', 'pen' ) );

	// Show/hide switches, the header button and menus moved to Theme Settings.
	$wp_customize->get_panel( 'pen_theme' )->description = sprintf(
		/* translators: %s: Theme Settings URL. */
		__( 'Show or hide any section, and edit the menus and the header button, in <a href="%s">Appearance → Theme Settings</a>.', 'pen' ),
		esc_url( admin_url( 'themes.php?page=pen-settings&tab=display' ) )
	);

	// Colors are stored in the pen_settings option shared with Appearance → Theme Settings.
	// When the network locks colors, the section has no controls, so it is hidden.
	if ( ! pen_is_locked( 'colors' ) ) {
		$wp_customize->get_section( 'pen_brand' )->description = sprintf(
			/* translators: %s: settings page URL. */
			__( 'Leave a color blank to use the default. Presets and readability checks are in <a href="%s">Appearance → Theme Settings</a>.', 'pen' ),
			esc_url( admin_url( 'themes.php?page=pen-settings&tab=colors' ) )
		);
		foreach ( pen_color_fields() as $key => $field ) {
			$id = 'pen_settings[' . $key . ']';
			$wp_customize->add_setting(
				$id,
				array(
					'type'              => 'option',
					'default'           => '',
					'sanitize_callback' => 'pen_sanitize_color_or_empty',
				)
			);
			$wp_customize->add_control(
				new WP_Customize_Color_Control(
					$wp_customize,
					'pen_color_' . $key,
					array(
						'label'       => $field[0],
						'section'     => 'pen_brand',
						'settings'    => $id,
						/* translators: %s: color hex. */
						'description' => sprintf( __( 'Default: %s', 'pen' ), pen_inherited_setting( $key ) ),
					)
				)
			);
		}
	}

	$add( 'pen_announce_text', 'pen_announce', __( 'Message', 'pen' ) );
	$add( 'pen_announce_link', 'pen_announce', __( 'Link', 'pen' ), 'link', $link_help );
	$add( 'pen_announce_link_text', 'pen_announce', __( 'Link text', 'pen' ) );

	$add( 'pen_brand_tagline', 'pen_header', __( 'Tagline under site name (when no logo)', 'pen' ) );

	$add( 'pen_spotlight_title', 'pen_spotlight', __( 'Title', 'pen' ) );
	$add( 'pen_spotlight_text', 'pen_spotlight', __( 'Text', 'pen' ) );
	$add( 'pen_spotlight_link_text', 'pen_spotlight', __( 'Link text', 'pen' ) );
	$add( 'pen_spotlight_url', 'pen_spotlight', __( 'Link', 'pen' ), 'link', $link_help );

	$add( 'pen_hero_eyebrow', 'pen_hero', __( 'Eyebrow', 'pen' ) );
	$add( 'pen_hero_title', 'pen_hero', __( 'Headline (wrap a word in <em> to highlight it)', 'pen' ), 'html' );
	$add( 'pen_hero_text', 'pen_hero', __( 'Lead text', 'pen' ), 'textarea' );
	$add( 'pen_hero_image', 'pen_hero', __( 'Background image', 'pen' ), 'image' );
	$add( 'pen_hero_btn1_text', 'pen_hero', __( 'Primary button text', 'pen' ) );
	$add( 'pen_hero_btn1_url', 'pen_hero', __( 'Primary button link', 'pen' ), 'link', $link_help );
	$add( 'pen_hero_btn2_text', 'pen_hero', __( 'Secondary button text', 'pen' ) );
	$add( 'pen_hero_btn2_url', 'pen_hero', __( 'Secondary button link', 'pen' ), 'link', $link_help );
	$add( 'pen_hero_btn3_text', 'pen_hero', __( 'Third button text (gift card)', 'pen' ) );
	$add( 'pen_hero_btn3_url', 'pen_hero', __( 'Third button link', 'pen' ), 'link', $link_help );
	$add( 'pen_hero_proof', 'pen_hero', __( 'Short line under the buttons', 'pen' ) );
	$add( 'pen_hero_card_image', 'pen_hero', __( 'Photo card image', 'pen' ), 'image' );
	$add( 'pen_hero_card_alt', 'pen_hero', __( 'Photo card image description (alt text)', 'pen' ) );
	$add( 'pen_hero_card_title', 'pen_hero', __( 'Photo card caption title', 'pen' ) );
	$add( 'pen_hero_card_text', 'pen_hero', __( 'Photo card caption text', 'pen' ), 'textarea' );
	for ( $i = 1; $i <= 4; $i++ ) {
		/* translators: %d: stat number. */
		$add( "pen_stat{$i}_num", 'pen_stats', sprintf( __( 'Stat %d value', 'pen' ), $i ) );
		/* translators: %d: stat number. */
		$add( "pen_stat{$i}_label", 'pen_stats', sprintf( __( 'Stat %d label', 'pen' ), $i ) );
	}

	$add( 'pen_tracks_title', 'pen_tracks', __( 'Section title', 'pen' ) );
	$add( 'pen_tracks_text', 'pen_tracks', __( 'Section intro', 'pen' ), 'textarea' );
	for ( $i = 1; $i <= 4; $i++ ) {
		/* translators: %d: track number. */
		$add( "pen_track{$i}_title", 'pen_tracks', sprintf( __( 'Track %d title', 'pen' ), $i ) );
		/* translators: %d: track number. */
		$add( "pen_track{$i}_text", 'pen_tracks', sprintf( __( 'Track %d text', 'pen' ), $i ), 'textarea' );
		/* translators: %d: track number. */
		$add( "pen_track{$i}_icon", 'pen_tracks', sprintf( __( 'Track %d icon', 'pen' ), $i ), 'icon' );
		/* translators: %d: track number. */
		$add( "pen_track{$i}_url", 'pen_tracks', sprintf( __( 'Track %d link', 'pen' ), $i ), 'link', $link_help );
		/* translators: %d: track number. */
		$add( "pen_track{$i}_image", 'pen_tracks', sprintf( __( 'Track %d image', 'pen' ), $i ), 'image' );
	}

	$add( 'pen_classes_title', 'pen_classes', __( 'Section title', 'pen' ) );
	$add( 'pen_classes_text', 'pen_classes', __( 'Section intro', 'pen' ), 'textarea' );
	$add(
		'pen_classes_count',
		'pen_classes',
		__( 'Number of classes to show', 'pen' ),
		'number',
		array(
			'input_attrs' => array(
				'min' => 1,
				'max' => 12,
			),
		)
	);

	$add( 'pen_mission_eyebrow', 'pen_mission', __( 'Eyebrow', 'pen' ) );
	$add( 'pen_mission_title', 'pen_mission', __( 'Title', 'pen' ) );
	$add( 'pen_mission_text', 'pen_mission', __( 'Text', 'pen' ), 'textarea' );
	$add( 'pen_mission_points', 'pen_mission', __( 'Checklist (one per line)', 'pen' ), 'textarea' );
	$add( 'pen_mission_image', 'pen_mission', __( 'Image', 'pen' ), 'image' );
	$add( 'pen_mission_btn_text', 'pen_mission', __( 'Button text', 'pen' ) );
	$add( 'pen_mission_btn_url', 'pen_mission', __( 'Button link', 'pen' ), 'link', $link_help );

	$add( 'pen_gift_eyebrow', 'pen_gift', __( 'Eyebrow', 'pen' ) );
	$add( 'pen_gift_title', 'pen_gift', __( 'Title', 'pen' ) );
	$add( 'pen_gift_text', 'pen_gift', __( 'Text', 'pen' ), 'textarea' );
	$add( 'pen_gift_points', 'pen_gift', __( 'Checklist (one per line)', 'pen' ), 'textarea' );
	$add( 'pen_gift_btn_text', 'pen_gift', __( 'Button text', 'pen' ) );
	$add( 'pen_gift_btn_url', 'pen_gift', __( 'Button link (your gift card product or page)', 'pen' ), 'link', $link_help );
	$add( 'pen_gift_card_note', 'pen_gift', __( 'Text on the gift card picture', 'pen' ) );

	$add( 'pen_why_eyebrow', 'pen_why', __( 'Eyebrow', 'pen' ) );
	$add( 'pen_why_title', 'pen_why', __( 'Title', 'pen' ) );
	$add( 'pen_why_points', 'pen_why', __( 'Reasons (one per line)', 'pen' ), 'textarea' );
	$add( 'pen_why_callout_title', 'pen_why', __( 'Highlight title', 'pen' ) );
	$add( 'pen_why_callout_text', 'pen_why', __( 'Highlight text', 'pen' ), 'textarea' );

	$add( 'pen_featured_eyebrow', 'pen_featured', __( 'Eyebrow', 'pen' ) );
	$instructor_choices = array( 0 => __( 'First instructor (by order)', 'pen' ) );
	foreach ( get_posts(
		array(
			'post_type'      => 'pen_instructor',
			'posts_per_page' => 100,
			'orderby'        => 'title',
			'order'          => 'ASC',
		)
	) as $instructor ) {
		$instructor_choices[ $instructor->ID ] = get_the_title( $instructor );
	}
	$add(
		'pen_featured_instructor',
		'pen_featured',
		__( 'Instructor', 'pen' ),
		'number',
		array(
			'type'        => 'select',
			'choices'     => $instructor_choices,
			'description' => __( 'Uses the instructor\'s photo, role and excerpt (or the start of their bio).', 'pen' ),
		)
	);

	$add( 'pen_podcast_eyebrow', 'pen_podcast', __( 'Eyebrow', 'pen' ) );
	$add( 'pen_podcast_title', 'pen_podcast', __( 'Title', 'pen' ) );
	$add( 'pen_podcast_text', 'pen_podcast', __( 'Text', 'pen' ), 'textarea' );
	for ( $i = 1; $i <= 3; $i++ ) {
		/* translators: %d: link number. */
		$add( "pen_podcast_link{$i}_label", 'pen_podcast', sprintf( __( 'Link %d name (e.g. Apple Podcasts)', 'pen' ), $i ), 'text', 1 === $i ? array( 'description' => __( 'The section shows once at least one link has a name and URL.', 'pen' ) ) : array() );
		/* translators: %d: link number. */
		$add( "pen_podcast_link{$i}_note", 'pen_podcast', sprintf( __( 'Link %d note (e.g. Listen now)', 'pen' ), $i ) );
		/* translators: %d: link number. */
		$add( "pen_podcast_link{$i}_url", 'pen_podcast', sprintf( __( 'Link %d URL', 'pen' ), $i ), 'link' );
	}

	$add( 'pen_private_eyebrow', 'pen_private', __( 'Eyebrow', 'pen' ) );
	$add( 'pen_private_title', 'pen_private', __( 'Title', 'pen' ) );
	$add( 'pen_private_text', 'pen_private', __( 'Text', 'pen' ), 'textarea' );
	$add( 'pen_private_btn_text', 'pen_private', __( 'Button text', 'pen' ) );
	$add( 'pen_private_btn_url', 'pen_private', __( 'Button link', 'pen' ), 'link', $link_help );
	$add( 'pen_private_image', 'pen_private', __( 'Image', 'pen' ), 'image' );

	$add( 'pen_review_text', 'pen_sections', __( '"Leave a review" link text', 'pen' ) );
	$add( 'pen_review_url', 'pen_sections', __( '"Leave a review" link (e.g. your Google review page)', 'pen' ), 'link', array( 'description' => __( 'Leave empty to hide the link.', 'pen' ) ) );

	$add( 'pen_closing_title', 'pen_closing', __( 'Title', 'pen' ) );
	$add( 'pen_closing_text', 'pen_closing', __( 'Text', 'pen' ), 'textarea' );
	$add( 'pen_closing_btn1_text', 'pen_closing', __( 'First button text', 'pen' ) );
	$add( 'pen_closing_btn1_url', 'pen_closing', __( 'First button link', 'pen' ), 'link', $link_help );
	$add( 'pen_closing_btn2_text', 'pen_closing', __( 'Second button text', 'pen' ) );
	$add( 'pen_closing_btn2_url', 'pen_closing', __( 'Second button link', 'pen' ), 'link', $link_help );

	$add( 'pen_news_title', 'pen_news', __( 'Title', 'pen' ) );
	$add( 'pen_news_text', 'pen_news', __( 'Text', 'pen' ), 'textarea' );
	$add( 'pen_news_action', 'pen_news', __( 'Form action URL (Mailchimp, ConvertKit, etc.)', 'pen' ), 'url', array( 'description' => __( 'For Mailchimp, ConvertKit and similar. Not needed with MailPoet: choose a MailPoet list or form under Appearance → Theme Settings → Integrations instead (that takes priority). Leave empty for no form.', 'pen' ) ) );
	$add( 'pen_news_field', 'pen_news', __( 'Email field name', 'pen' ), 'text', array( 'description' => __( 'Mailchimp uses EMAIL; ConvertKit uses email_address.', 'pen' ) ) );
	$add( 'pen_news_button', 'pen_news', __( 'Button text', 'pen' ) );
	$add( 'pen_news_image', 'pen_news', __( 'Background image', 'pen' ), 'image' );

	foreach ( array( 'facebook', 'instagram', 'youtube', 'x', 'rumble', 'podcast' ) as $network ) {
		$add( "pen_social_{$network}", 'pen_social', ucfirst( $network ), 'url' );
	}

	$add( 'pen_footer_about', 'pen_footer', __( 'About text', 'pen' ), 'textarea' );
	$add( 'pen_footer_disclaimer', 'pen_footer', __( 'Disclaimer', 'pen' ), 'textarea' );
	$add( 'pen_footer_copyright', 'pen_footer', __( 'Copyright line (leave empty for default)', 'pen' ) );
	$add( 'pen_contact_email', 'pen_footer', __( 'Contact email', 'pen' ), 'email', array( 'description' => __( 'Email, phone and address fill the footer\'s Contact column. With none set, that column lists the latest resources.', 'pen' ) ) );
	$add( 'pen_contact_phone', 'pen_footer', __( 'Contact phone', 'pen' ) );
	$add( 'pen_contact_address', 'pen_footer', __( 'Contact address', 'pen' ), 'textarea' );
}
add_action( 'customize_register', 'pen_customize_register' );

/**
 * Sanitize a color that may be blank (blank = use default).
 *
 * @param string $value Value.
 * @return string
 */
function pen_sanitize_color_or_empty( $value ) {
	$value = sanitize_hex_color( trim( (string) $value ) );
	return $value ? strtolower( $value ) : '';
}
